<?php

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\StoreOverview;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('filament panel authorization follows is_admin', function () {
    $admin = User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'admin@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);
    $customer = User::forceCreate([
        'first_name' => 'Regular',
        'last_name' => 'User',
        'email' => 'customer@example.test',
        'password' => 'password',
        'is_admin' => 0,
    ]);

    $panel = Filament::getPanel('admin');

    expect($admin->canAccessPanel($panel))->toBeTrue()
        ->and($customer->canAccessPanel($panel))->toBeFalse()
        ->and(Route::has('admin.dashboard'))->toBeFalse()
        ->and(Route::has('filament.admin.auth.login'))->toBeTrue();

    $this->actingAs($admin)
        ->get('/admin-panel')
        ->assertOk();

    $this->actingAs($customer)
        ->get('/admin-panel')
        ->assertForbidden();
});

test('administrator login and public navigation lead to the Filament panel', function () {
    $admin = User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'panel-login@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);

    $this->post(route('login'), [
        'email' => 'panel-login@example.test',
        'password' => 'password',
    ])->assertRedirect('/admin-panel');

    $this->actingAs($admin);

    expect(view('website.layout.nav')->render())
        ->toContain('href="'.url('/admin-panel').'"');
});

test('Filament login authenticates admins and rejects non-admins', function () {
    User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'filament-login@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'filament-login@example.test',
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertRedirect(Filament::getUrl());

    expect(auth()->user()?->email)->toBe('filament-login@example.test');

    auth()->logout();

    User::forceCreate([
        'first_name' => 'Regular',
        'last_name' => 'User',
        'email' => 'filament-customer@example.test',
        'password' => 'password',
        'is_admin' => 0,
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'filament-customer@example.test',
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasErrors(['data.email']);

    expect(auth()->check())->toBeFalse();
});

test('settings page requires an authorized administrator', function () {
    $this->get('/admin-panel/manage-settings')
        ->assertRedirect(route('filament.admin.auth.login'));

    $customer = User::forceCreate([
        'first_name' => 'Regular',
        'last_name' => 'User',
        'email' => 'settings-customer@example.test',
        'password' => 'password',
        'is_admin' => 0,
    ]);

    $this->actingAs($customer)
        ->get('/admin-panel/manage-settings')
        ->assertForbidden();

    $admin = User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'settings-admin@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);

    $this->actingAs($admin)
        ->get('/admin-panel/manage-settings')
        ->assertOk();
});

test('customer resource only exposes non-admin users', function () {
    User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'admin-resource@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);
    User::forceCreate([
        'first_name' => 'Customer',
        'last_name' => 'User',
        'email' => 'customer-resource@example.test',
        'password' => 'password',
        'is_admin' => 0,
    ]);

    expect(UserResource::getEloquentQuery()->pluck('email')->all())
        ->toBe(['customer-resource@example.test']);

    $customer = new User;

    expect(UserResource::canCreate())->toBeFalse()
        ->and(UserResource::canEdit($customer))->toBeFalse()
        ->and(UserResource::canDelete($customer))->toBeFalse()
        ->and(array_keys(UserResource::getPages()))->toBe(['index', 'view']);
});

test('filament labels follow the active locale', function () {
    $originalLocale = app()->getLocale();

    app()->setLocale('ar');

    expect(CategoryResource::getNavigationLabel())->toBe('الأقسام')
        ->and(CategoryResource::getNavigationGroup())->toBe('الكتالوج')
        ->and(__('filament.fields.name_ar'))->toBe('الاسم بالعربية')
        ->and(__('filament.dashboard.latest_orders'))->toBe('أحدث الطلبات');

    app()->setLocale('en');

    expect(CategoryResource::getNavigationLabel())->toBe('Categories')
        ->and(CategoryResource::getNavigationGroup())->toBe('Catalog')
        ->and(__('filament.fields.name_ar'))->toBe('Name (Arabic)')
        ->and(__('filament.dashboard.latest_orders'))->toBe('Latest orders');

    app()->setLocale($originalLocale);
});

test('Filament panel brand uses the configured site name', function () {
    Setting::updateOrCreate(
        ['key' => 'site_name'],
        ['value' => 'Abood Store'],
    );

    expect(Filament::getPanel('admin')->getBrandName())->toBe('Abood Store');
});

test('dashboard shows store totals and the five most recent orders', function () {
    $admin = User::forceCreate([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'dashboard-admin@example.test',
        'password' => 'password',
        'is_admin' => 1,
    ]);

    $orders = [];

    foreach (range(0, 5) as $index) {
        $customer = User::forceCreate([
            'first_name' => 'Customer',
            'last_name' => (string) $index,
            'email' => "dashboard-customer-{$index}@example.test",
            'password' => 'password',
            'is_admin' => 0,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_amount' => 100 + $index,
            'status' => $index % 2 === 0 ? 'pending' : 'paid',
        ]);
        $order->forceFill([
            'created_at' => now()->subMinutes(6 - $index),
            'updated_at' => now()->subMinutes(6 - $index),
        ])->save();

        $orders[] = $order;
    }

    foreach (range(0, 1) as $index) {
        $olderOrder = Order::create([
            'user_id' => $orders[0]->user_id,
            'total_amount' => 200 + $index,
            'status' => 'paid',
        ]);
        $olderOrder->forceFill([
            'created_at' => now()->subMinutes(20 + $index),
            'updated_at' => now()->subMinutes(20 + $index),
        ])->save();
    }

    Payment::create([
        'order_id' => $orders[0]->id,
        'user_id' => $orders[0]->user_id,
        'amount' => $orders[0]->total_amount,
        'status' => 'succeeded',
    ]);

    $this->actingAs($admin)
        ->get('/admin-panel')
        ->assertOk();

    expect(Filament::getPanel('admin')->getWidgets())
        ->toContain(StoreOverview::class, LatestOrders::class);

    Livewire::test(StoreOverview::class)
        ->assertSee(__('filament.dashboard.stats.customers'))
        ->assertSee(__('filament.dashboard.stats.orders'))
        ->assertSee(__('filament.dashboard.stats.pending_orders'))
        ->assertSee(__('filament.dashboard.stats.payments'))
        ->assertSee('6')
        ->assertSee('8')
        ->assertSee('3')
        ->assertSee('1');

    Livewire::test(LatestOrders::class)
        ->assertSee('Customer 5')
        ->assertDontSee('Customer 0');
});

test('category and product translations and category relationship are preserved', function () {
    $category = Category::create([
        'name' => ['ar' => 'فئة اختبار', 'en' => 'Test category'],
        'slug' => 'test-category',
        'description' => ['ar' => 'وصف فئة للاختبار', 'en' => 'Test category description'],
        'image' => 'categories/test.jpg',
        'is_showing' => '1',
        'is_popular' => '0',
        'meta_title' => ['ar' => 'عنوان', 'en' => 'Title'],
        'meta_description' => ['ar' => 'وصف تعريفي للاختبار', 'en' => 'Test meta description'],
    ]);

    $product = Product::create([
        'category_id' => $category->id,
        'name' => ['ar' => 'منتج اختبار', 'en' => 'Test product'],
        'slug' => 'test-product',
        'short_description' => ['ar' => 'وصف مختصر للاختبار', 'en' => 'Test short description'],
        'description' => ['ar' => 'وصف كامل للاختبار', 'en' => 'Test full description'],
        'image' => 'products/test.jpg',
        'is_showing' => '1',
        'is_popular' => '0',
        'price' => '100',
        'selling_price' => '90',
        'qty' => '5',
        'tax' => '10',
        'meta_title' => ['ar' => 'عنوان المنتج', 'en' => 'Product title'],
        'meta_description' => ['ar' => 'وصف المنتج للاختبار', 'en' => 'Test product meta description'],
    ]);

    expect($category->getTranslation('name', 'ar'))->toBe('فئة اختبار')
        ->and($category->getTranslation('name', 'en'))->toBe('Test category')
        ->and($product->getTranslation('name', 'ar'))->toBe('منتج اختبار')
        ->and($product->getTranslation('name', 'en'))->toBe('Test product')
        ->and($product->category->is($category))->toBeTrue();
});

test('order and payment resources remain read-only', function () {
    expect(OrderResource::canCreate())->toBeFalse()
        ->and(PaymentResource::canCreate())->toBeFalse();

    $order = new Order;
    $payment = new Payment;

    expect(OrderResource::canEdit($order))->toBeFalse()
        ->and(OrderResource::canDelete($order))->toBeFalse()
        ->and(PaymentResource::canEdit($payment))->toBeFalse()
        ->and(PaymentResource::canDelete($payment))->toBeFalse();
});

test('settings update existing keys and invalidate settings cache', function () {
    Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'Old name']);
    Cache::put('settings', collect(['site_name' => 'Old name']), now()->addHour());

    Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'New name']);
    Cache::forget('settings');

    expect(Setting::where('key', 'site_name')->value('value'))->toBe('New name')
        ->and(setting('site_name'))->toBe('New name');
});
