<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label(__('filament.fields.category')),
                TextColumn::make('name')
                    ->label(__('filament.fields.name'))
                    ->searchable(),
                TextColumn::make('slug')
                    ->label(__('filament.fields.slug'))
                    ->searchable(),
                TextColumn::make('price')
                    ->label(__('filament.fields.price'))
                    ->searchable(),
                TextColumn::make('selling_price')
                    ->label(__('filament.fields.selling_price'))
                    ->searchable(),
                ImageColumn::make('image')->label(__('filament.fields.image')),
                TextColumn::make('qty')
                    ->label(__('filament.fields.qty'))
                    ->searchable(),
                TextColumn::make('tax')
                    ->label(__('filament.fields.tax'))
                    ->searchable(),
                TextColumn::make('is_showing')->label(__('filament.fields.is_showing')),
                TextColumn::make('is_popular')->label(__('filament.fields.is_popular')),
                TextColumn::make('meta_title')
                    ->label(__('filament.fields.meta_title'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(__('filament.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('filament.fields.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
