<?php

namespace App\Filament\Resources\Phones\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class PhonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('image_url')
                    ->label('')
                    ->height(48)
                    ->width(48)
                    ->getStateUsing(function ($record) {
                        $path = $record->image_url;
                        if (! filled($path)) {
                            return null;
                        }
                        if (str_starts_with($path, 'http') || str_starts_with($path, '/phones/')) {
                            return $path;
                        }

                        return Storage::disk('public')->url($path);
                    }),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn ($record) => $record->brand),
                TextColumn::make('condition')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'refurbished' ? 'Like new' : 'New')
                    ->color(fn (string $state): string => $state === 'refurbished' ? 'warning' : 'success'),
                TextColumn::make('storage_gb')
                    ->label('Storage')
                    ->formatStateUsing(fn ($state) => $state.' GB')
                    ->sortable(),
                TextColumn::make('price_usd')
                    ->label('Price')
                    ->money('USD')
                    ->sortable(),
                IconColumn::make('featured')
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('in_stock')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('brand')
                    ->options(fn () => \App\Support\CatalogOptions::phoneBrands()),
                SelectFilter::make('condition')
                    ->options([
                        'new' => 'Brand new',
                        'refurbished' => 'Like new',
                    ]),
                TernaryFilter::make('in_stock')
                    ->label('In stock'),
                TernaryFilter::make('featured'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->successNotification(null)
                        ->after(fn ($livewire) => $livewire->dispatch(
                            'swal:success',
                            title: 'Deleted',
                            text: 'The selected phones were deleted.',
                        )),
                ]),
            ]);
    }
}
