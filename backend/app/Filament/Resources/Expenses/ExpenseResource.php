<?php

namespace App\Filament\Resources\Expenses;

use App\Filament\Resources\Expenses\Pages\CreateExpense;
use App\Filament\Resources\Expenses\Pages\EditExpense;
use App\Filament\Resources\Expenses\Pages\ListExpenses;
use App\Models\Expense;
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

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'number';

    public static function canViewAny(): bool
    {
        return Auth::user() instanceof User && Auth::user()->canManageFinanceBooks();
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete($record): bool
    {
        return static::canViewAny();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Expenditure')->columns(2)->schema([
                TextInput::make('number')
                    ->default(fn () => DocumentNumber::nextExpense())
                    ->required()
                    ->unique(ignoreRecord: true),
                DatePicker::make('spent_at')->required()->default(now()),
                Select::make('category')
                    ->options(Expense::categories())
                    ->required()
                    ->native(false),
                TextInput::make('vendor'),
                TextInput::make('description')->required()->columnSpanFull(),
                TextInput::make('amount')->numeric()->prefix('$')->required()->minValue(0.01),
                Select::make('method')
                    ->options(PaymentMethods::options())
                    ->searchable(),
                Textarea::make('notes')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('spent_at', 'desc')
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('spent_at')->date()->sortable(),
                TextColumn::make('category')
                    ->formatStateUsing(fn (?string $state) => Expense::categories()[$state] ?? $state)
                    ->badge(),
                TextColumn::make('description')->limit(40)->searchable(),
                TextColumn::make('vendor'),
                TextColumn::make('amount')->money('USD')->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')->options(Expense::categories()),
                Filter::make('spent_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('spent_at', '>=', $date))
                            ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('spent_at', '<=', $date));
                    }),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExpenses::route('/'),
            'create' => CreateExpense::route('/create'),
            'edit' => EditExpense::route('/{record}/edit'),
        ];
    }
}
