<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreOverview extends StatsOverviewWidget
{
    protected ?string $heading = null;

    protected function getHeading(): ?string
    {
        return __('filament.dashboard.overview');
    }

    protected function getStats(): array
    {
        return [
            Stat::make(__('filament.dashboard.stats.products'), Product::query()->count())
                ->icon('heroicon-o-cube')
                ->color('primary')
                ->url(ProductResource::getUrl()),
            Stat::make(__('filament.dashboard.stats.categories'), Category::query()->count())
                ->icon('heroicon-o-rectangle-stack')
                ->color('info')
                ->url(CategoryResource::getUrl()),
            Stat::make(
                __('filament.dashboard.stats.customers'),
                User::query()->where('is_admin', false)->count(),
            )
                ->icon('heroicon-o-users')
                ->color('success')
                ->url(UserResource::getUrl()),
            Stat::make(__('filament.dashboard.stats.orders'), Order::query()->count())
                ->icon('heroicon-o-shopping-bag')
                ->color('warning')
                ->url(OrderResource::getUrl()),
            Stat::make(
                __('filament.dashboard.stats.pending_orders'),
                Order::query()->where('status', 'pending')->count(),
            )
                ->icon('heroicon-o-clock')
                ->color('danger')
                ->url(OrderResource::getUrl()),
            Stat::make(__('filament.dashboard.stats.payments'), Payment::query()->count())
                ->icon('heroicon-o-credit-card')
                ->color('gray')
                ->url(PaymentResource::getUrl()),
        ];
    }
}
