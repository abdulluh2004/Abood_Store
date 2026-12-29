<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label(__('filament.fields.first_name'))
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label(__('filament.fields.last_name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('filament.fields.email'))
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->label(__('filament.fields.phone_number'))
                    ->searchable(),
                TextColumn::make('orders_count')
                    ->label(__('filament.fields.orders_count'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('filament.fields.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
