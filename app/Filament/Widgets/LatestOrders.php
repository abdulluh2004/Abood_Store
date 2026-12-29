<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('filament.dashboard.latest_orders'))
            ->query(Order::query()->with('user')->latest()->limit(5))
            ->columns([
                TextColumn::make('id')
                    ->label(__('filament.dashboard.columns.order')),
                TextColumn::make('user.first_name')
                    ->label(__('filament.dashboard.columns.customer'))
                    ->formatStateUsing(fn (?string $state, Order $record): string => $record->user?->getFilamentName() ?: '-'),
                TextColumn::make('total_amount')
                    ->label(__('filament.dashboard.columns.total'))
                    ->numeric(),
                TextColumn::make('status')
                    ->label(__('filament.dashboard.columns.status'))
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('filament.dashboard.columns.created_at'))
                    ->dateTime(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false)
            ->recordUrl(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record]));
    }
}
