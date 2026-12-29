<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewCustomer;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    public static function getNavigationLabel(): string
    {
        return __('filament.resources.customers');
    }

    public static function getModelLabel(): string
    {
        return __('filament.resources.customer');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.resources.customers');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('filament.groups.customers');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_admin', '0')->withCount('orders');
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

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            ImageEntry::make('image')
                ->disk('public')
                ->label(__('filament.fields.image'))
                ->defaultImageUrl('https://th.bing.com/th/id/OIP.sXLXpFjl-Ze_tONUp_hPPwHaHa'),
            TextEntry::make('first_name')->label(__('filament.fields.first_name')),
            TextEntry::make('last_name')->label(__('filament.fields.last_name')),
            TextEntry::make('email')->label(__('filament.fields.email')),
            TextEntry::make('phone_number')->label(__('filament.fields.phone_number')),
            TextEntry::make('address1')->label(__('filament.fields.address1')),
            TextEntry::make('address2')->label(__('filament.fields.address2')),
            TextEntry::make('pincode')->label(__('filament.fields.pincode')),
            TextEntry::make('country')->label(__('filament.fields.country')),
            TextEntry::make('city')->label(__('filament.fields.city')),
            TextEntry::make('orders_count')->label(__('filament.fields.orders_count'))->numeric(),
            TextEntry::make('created_at')->label(__('filament.fields.created_at'))->dateTime(),
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'view' => ViewCustomer::route('/{record}'),
        ];
    }
}
