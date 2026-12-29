<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    public static function getNavigationLabel(): string
    {
        return __('filament.resources.orders');
    }

    public static function getModelLabel(): string
    {
        return __('filament.resources.order');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.resources.orders');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('filament.groups.sales');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user.first_name')->label(__('filament.fields.customer')),
            TextEntry::make('total_amount')->label(__('filament.fields.total_amount'))->money('USD'),
            TextEntry::make('status')->label(__('filament.fields.status')),
            TextEntry::make('created_at')->label(__('filament.fields.created_at'))->dateTime(),
            TextEntry::make('updated_at')->label(__('filament.fields.updated_at'))->dateTime(),
            RepeatableEntry::make('order_items')
                ->label(__('filament.fields.order_items'))
                ->visible(fn (Order $record): bool => $record->status === 'paid')
                ->schema([
                    TextEntry::make('product.name')->label(__('filament.resources.product')),
                    TextEntry::make('price')->label(__('filament.fields.price')),
                    TextEntry::make('quantity')->label(__('filament.fields.quantity')),
                ]),
        ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}
