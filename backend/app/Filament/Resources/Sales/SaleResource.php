<?php

namespace App\Filament\Resources\Sales;

use App\Enums\DocumentType;
use App\Enums\SaleStatus;
use App\Filament\Resources\Sales\Pages\CreateSale;
use App\Filament\Resources\Sales\Pages\EditSale;
use App\Filament\Resources\Sales\Pages\ListSales;
use App\Models\Accessory;
use App\Models\Phone;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleDocumentService;
use App\Support\DocumentNumber;
use App\Support\PaymentMethods;
use BackedEnum;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static string|\UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'number';

    public static function canEdit($record): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->isSalesperson()) {
            return (int) $record->user_id === (int) $user->id;
        }

        return true;
    }

    public static function canDelete($record): bool
    {
        return Auth::user() instanceof User && Auth::user()->canDeleteSales();
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user instanceof User && $user->isSalesperson()) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Sale')->columns(2)->schema([
                TextInput::make('number')
                    ->default(fn () => DocumentNumber::nextSale())
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('phone'),
                        TextInput::make('email')->email(),
                    ]),
                Select::make('user_id')
                    ->label('Salesperson')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn () => Auth::id())
                    ->visible(fn () => Auth::user() instanceof User && Auth::user()->isStaffAdmin())
                    ->dehydrated(fn () => Auth::user() instanceof User && Auth::user()->isStaffAdmin()),
                Select::make('status')
                    ->options(SaleStatus::options())
                    ->required()
                    ->native(false)
                    ->default(SaleStatus::Quotation->value),
                DatePicker::make('sale_date')->required()->default(now()),
                DatePicker::make('due_date'),
                Select::make('payment_method')
                    ->options(PaymentMethods::options())
                    ->searchable(),
                TextInput::make('tax_amount')->numeric()->prefix('$')->default(0),
                TextInput::make('discount_amount')->numeric()->prefix('$')->default(0),
                Textarea::make('notes')->columnSpanFull(),
            ]),
            Section::make('Line items')->schema([
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        Select::make('item_type')
                            ->options([
                                'phone' => 'Phone',
                                'accessory' => 'Accessory',
                                'custom' => 'Custom',
                            ])
                            ->required()
                            ->live()
                            ->native(false),
                        Select::make('item_id')
                            ->label('Product')
                            ->options(function (callable $get) {
                                return match ($get('item_type')) {
                                    'phone' => Phone::query()->orderBy('name')->pluck('name', 'id'),
                                    'accessory' => Accessory::query()->orderBy('name')->pluck('name', 'id'),
                                    default => [],
                                };
                            })
                            ->searchable()
                            ->visible(fn (callable $get) => in_array($get('item_type'), ['phone', 'accessory'], true))
                            ->live()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if ($get('item_type') === 'phone' && $state) {
                                    $phone = Phone::query()->find($state);
                                    if ($phone) {
                                        $set('description', $phone->name);
                                        $set('unit_price', $phone->price_usd);
                                    }
                                }
                                if ($get('item_type') === 'accessory' && $state) {
                                    $accessory = Accessory::query()->find($state);
                                    if ($accessory) {
                                        $set('description', $accessory->name);
                                        $set('unit_price', $accessory->price_usd);
                                    }
                                }
                            }),
                        TextInput::make('description')->required()->columnSpanFull(),
                        TextInput::make('quantity')->numeric()->default(1)->required()->minValue(1),
                        TextInput::make('unit_price')->numeric()->prefix('$')->required(),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sale_date', 'desc')
            ->columns([
                TextColumn::make('number')->searchable()->sortable()->weight('medium'),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('user.name')
                    ->label('Salesperson')
                    ->toggleable()
                    ->visible(fn () => Auth::user() instanceof User && Auth::user()->isStaffAdmin()),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (SaleStatus|string $state) => $state instanceof SaleStatus ? $state->label() : $state)
                    ->color(fn (SaleStatus|string $state) => match ($state instanceof SaleStatus ? $state->value : $state) {
                        'quotation' => 'gray',
                        'invoiced' => 'info',
                        'partial' => 'warning',
                        'paid', 'delivered', 'sold' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('sale_date')->date()->sortable(),
                TextColumn::make('total')->money('USD')->sortable(),
                TextColumn::make('amount_paid')->label('Paid')->money('USD'),
                TextColumn::make('balance_due')->label('Balance')->money('USD')->color(fn ($state) => (float) $state > 0 ? 'danger' : 'success'),
            ])
            ->filters([
                SelectFilter::make('status')->options(SaleStatus::options()),
                Filter::make('sale_date')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('sale_date', '>=', $date))
                            ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('sale_date', '<=', $date));
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('invoice')
                    ->label('Invoice')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->action(function (Sale $record) {
                        $doc = app(SaleDocumentService::class)->issue($record, DocumentType::Invoice);
                        Notification::make()->title('Invoice '.$doc->number.' created')->success()->send();
                    }),
                Action::make('quotation')
                    ->label('Quote')
                    ->icon(Heroicon::OutlinedDocument)
                    ->action(function (Sale $record) {
                        $doc = app(SaleDocumentService::class)->issue($record, DocumentType::Quotation);
                        Notification::make()->title('Quotation '.$doc->number.' created')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => Auth::user() instanceof User && Auth::user()->canDeleteSales()),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSales::route('/'),
            'create' => CreateSale::route('/create'),
            'edit' => EditSale::route('/{record}/edit'),
        ];
    }
}
