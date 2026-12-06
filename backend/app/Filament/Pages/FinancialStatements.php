<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\FinanceReport;
use App\Support\PdfFonts;
use Barryvdh\DomPDF\Facade\Pdf;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class FinancialStatements extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Financial statements';

    protected static ?string $title = 'Financial statements';

    protected string $view = 'filament.pages.financial-statements';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Auth::user() instanceof User && Auth::user()->canViewFinancialStatements();
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->form->fill([
            'preset' => 'month',
            'from' => now()->startOfMonth()->toDateString(),
            'to' => now()->toDateString(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Period')->columns(3)->schema([
                    Select::make('preset')
                        ->label('Quick range')
                        ->options([
                            'today' => 'Today',
                            'month' => 'This month',
                            'year' => 'This year',
                            'custom' => 'Custom range',
                        ])
                        ->live()
                        ->afterStateUpdated(function ($state, callable $set) {
                            match ($state) {
                                'today' => [
                                    $set('from', now()->toDateString()),
                                    $set('to', now()->toDateString()),
                                ],
                                'month' => [
                                    $set('from', now()->startOfMonth()->toDateString()),
                                    $set('to', now()->toDateString()),
                                ],
                                'year' => [
                                    $set('from', now()->startOfYear()->toDateString()),
                                    $set('to', now()->toDateString()),
                                ],
                                default => null,
                            };
                        }),
                    DatePicker::make('from')->required(),
                    DatePicker::make('to')->required(),
                ]),
            ])
            ->statePath('data');
    }

    public function report(): FinanceReport
    {
        $state = $this->form->getState();

        return new FinanceReport(
            from: \Illuminate\Support\Carbon::parse($state['from'])->startOfDay(),
            to: \Illuminate\Support\Carbon::parse($state['to'])->endOfDay(),
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportIncome')
                ->label('Income statement PDF')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => $this->exportStatement(
                    title: 'Income statement',
                    slug: 'income-statement',
                    body: view('pdf.partials.income-statement', [
                        'income' => $this->report()->incomeStatement(),
                    ])->render(),
                )),
            Action::make('exportBalance')
                ->label('Balance sheet PDF')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => $this->exportStatement(
                    title: 'Balance sheet',
                    slug: 'balance-sheet',
                    body: view('pdf.partials.balance-sheet', [
                        'balance' => $this->report()->balanceSheet(),
                    ])->render(),
                )),
            Action::make('exportTrial')
                ->label('Trial balance PDF')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => $this->exportStatement(
                    title: 'Trial balance',
                    slug: 'trial-balance',
                    body: view('pdf.partials.trial-balance', [
                        'trial' => $this->report()->trialBalance(),
                    ])->render(),
                )),
            Action::make('exportAudit')
                ->label('Audit trail PDF')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => $this->exportStatement(
                    title: 'Audit trail — invoiced vs paid',
                    slug: 'audit-trail',
                    body: view('pdf.partials.audit-trail', [
                        'audit' => $this->report()->auditTrail(),
                    ])->render(),
                )),
        ];
    }

    private function exportStatement(string $title, string $slug, string $body): StreamedResponse
    {
        $from = $this->data['from'] ?? now()->toDateString();
        $to = $this->data['to'] ?? now()->toDateString();

        PdfFonts::ensureGillSans();

        $pdf = Pdf::loadView('pdf.report', [
            'title' => $title,
            'from' => $from,
            'to' => $to,
            'body' => $body,
        ]);

        Notification::make()
            ->title($title.' PDF ready')
            ->success()
            ->send();

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            "4onai-{$slug}-{$from}-to-{$to}.pdf",
        );
    }
}
