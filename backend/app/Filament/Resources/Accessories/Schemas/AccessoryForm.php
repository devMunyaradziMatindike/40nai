<?php

namespace App\Filament\Resources\Accessories\Schemas;

use App\Support\CatalogOptions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AccessoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product details')
                    ->description('Pick a category, then fill in the product info.')
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('Auto-filled from the name.'),
                        Select::make('brand')
                            ->options(fn () => CatalogOptions::accessoryBrands())
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Brand name')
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
                    ->description('Upload a product photo customers will see in the shop.')
                    ->schema([
                        FileUpload::make('image_url')
                            ->label('Accessory photo')
                            ->image()
                            ->disk('public')
                            ->directory('accessories')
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
                            ->label('Featured')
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
