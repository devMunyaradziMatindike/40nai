<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\CreatePayment;
use App\Filament\Resources\Payments\Pages\EditPayment;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Payment;
use App\Models\User;
use App\Support\DocumentNumber;
use App\Support\PaymentMethods;
use BackedEnum;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|\UnitEnum|null $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'number';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user instanceof User && $user->isSalesperson()) {
            $query->where(function (Builder $builder) use ($user) {
                $builder
                    ->where('user_id', $user->id)
                    ->orWhereHas('sale', fn (Builder $sale) => $sale->where('user_id', $user->id));
            });
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Income / payment')->columns(2)->schema([
                TextInput::make('number')
                    ->default(fn () => DocumentNumber::nextPayment())
                    ->required()
                    ->unique(ignoreRecord: true),
                DatePicker::make('paid_at')->required()->default(now()),
                Select::make('sale_id')
                    ->relationship(
                        'sale',
                        'number',
                        fn (Builder $query) => Auth::user() instanceof User && Auth::user()->isSalesperson()
                            ? $query->where('user_id', Auth::id())
                            : $query,
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $sale = \App\Models\Sale::query()->find($state);
                            if ($sale) {
                                $set('customer_id', $sale->customer_id);
                                $set('amount', $sale->balance_due);
                            }
                        }
                    }),
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('amount')->numeric()->prefix('$')->required()->minValue(0.01),
                Select::make('method')
                    ->options(PaymentMethods::options())
                    ->required()
                    ->searchable(),
                TextInput::make('reference'),
                Textarea::make('notes')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('paid_at', 'desc')
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('paid_at')->date()->sortable(),
                TextColumn::make('customer.name')->searchable(),
                TextColumn::make('sale.number')->label('Sale'),
                TextColumn::make('method')
                    ->formatStateUsing(fn (?string $state) => PaymentMethods::options()[$state] ?? $state)
                    ->badge(),
                TextColumn::make('amount')->money('USD')->sortable(),
                TextColumn::make('reference'),
            ])
            ->filters([
                SelectFilter::make('method')->options(PaymentMethods::options()),
                Filter::make('paid_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('paid_at', '>=', $date))
                            ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('paid_at', '<=', $date));
                    }),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
