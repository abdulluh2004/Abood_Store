<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.first_name')
                    ->label(__('filament.fields.customer'))
                    ->searchable(),
                TextColumn::make('order_id')
                    ->label(__('filament.fields.order_id'))
                    ->numeric()->sortable(),
                TextColumn::make('amount')
                    ->label(__('filament.fields.amount'))
                    ->numeric()->sortable(),
                TextColumn::make('status')
                    ->label(__('filament.fields.status'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(__('filament.fields.created_at'))
                    ->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
