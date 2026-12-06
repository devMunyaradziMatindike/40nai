<?php

namespace App\Filament\Resources\Phones\Schemas;

use App\Support\CatalogOptions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PhoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product details')
                    ->description('Name, brand and specs customers see in the shop.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('Auto-filled from the name. Change only if needed.'),
                        Select::make('brand')
                            ->options(fn () => CatalogOptions::phoneBrands())
                            ->searchable()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Brand name')
                                    ->required(),
                            ])
                            ->createOptionUsing(fn (array $data): string => trim($data['name'])),
                        Select::make('condition')
                            ->options([
                                'new' => 'Brand new',
                                'refurbished' => 'Like new',
                            ])
                            ->required()
                            ->native(false)
                            ->default('new'),
                        Select::make('storage_gb')
                            ->label('Storage')
                            ->options(CatalogOptions::storage())
                            ->required()
                            ->native(false)
                            ->searchable(),
                        Select::make('color')
                            ->options(fn () => CatalogOptions::colors())
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Colour')
                                    ->required(),
                            ])
                            ->createOptionUsing(fn (array $data): string => trim($data['name'])),
                        TextInput::make('price_usd')
                            ->label('Price (USD)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),
                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Photo')
                    ->description('Upload a clear product photo. PNG or JPG works best.')
                    ->schema([
                        FileUpload::make('image_url')
                            ->label('Phone photo')
                            ->image()
                            ->disk('public')
                            ->directory('phones')
                            ->visibility('public')
                            ->imageEditor()
                            ->imagePreviewHeight('280')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Drag and drop, or click to browse. Max 5 MB.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Listing status')
                    ->columns(2)
                    ->schema([
                        Toggle::make('featured')
                            ->label('Featured on homepage')
                            ->default(false)
                            ->inline(false),
                        Toggle::make('in_stock')
                            ->label('In stock')
                            ->default(true)
                            ->inline(false),
                    ]),
            ]);
    }
}
