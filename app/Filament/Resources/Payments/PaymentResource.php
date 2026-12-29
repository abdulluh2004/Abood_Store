<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Filament\Resources\Payments\Pages\ViewPayment;
use App\Filament\Resources\Payments\Tables\PaymentsTable;
use App\Models\Payment;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    public static function getNavigationLabel(): string
    {
        return __('filament.resources.payments');
    }

    public static function getModelLabel(): string
    {
        return __('filament.resources.payment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.resources.payments');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('filament.groups.sales');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user.first_name')->label(__('filament.fields.customer')),
            TextEntry::make('order_id')->label(__('filament.fields.order_id')),
            TextEntry::make('amount')->label(__('filament.fields.amount'))->money('USD'),
            TextEntry::make('status')->label(__('filament.fields.status')),
            TextEntry::make('stripe_payment_intent')->label(__('filament.fields.stripe_payment_intent')),
            TextEntry::make('created_at')->label(__('filament.fields.created_at'))->dateTime(),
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
        return PaymentsTable::configure($table);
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
            'index' => ListPayments::route('/'),
            'view' => ViewPayment::route('/{record}'),
        ];
    }
}
