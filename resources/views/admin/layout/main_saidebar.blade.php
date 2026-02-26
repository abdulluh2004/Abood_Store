<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('website.index') }}" class="brand-link">
        <span class="brand-text font-weight-light">🛒{{ setting('site_name') }}</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                @if (Auth::user()->image)
                    <img src="{{ asset('storage/' . Auth::user()->image) }}" class="img-circle elevation-2"
                        alt="User Image" />
                @else
                    <img src="https://th.bing.com/th/id/OIP.sXLXpFjl-Ze_tONUp_hPPwHaHa?rs=1&pid=ImgDetMain"
                        class="img-circle elevation-2" alt="User Image" />
                @endif
            </div>
            <div class="info">
                <a href="{{ route('profile.edit') }}" class="d-block">{{ Auth::user()->first_name }}
                    {{ Auth::user()->last_name }}</a>
            </div>
        </div>

        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search"
                    placeholder="{{ __('messages.Search') }}" aria-label="Search" />
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                @auth
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link @if (request()->is('*/dashboard*')) active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                {{ __('messages.Dashboard') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{ route('categories.index') }}"
                            class="nav-link @if (request()->is('*/categories*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-tags"></i>
                            <p>
                                {{ __('messages.Categories') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{ route('products.index') }}"
                            class="nav-link @if (request()->is('*/products*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-heart"></i>
                            <p>
                                {{ __('messages.Products') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{route('orders')}}"
                            class="nav-link @if (request()->is('*/orders*') || request()->is('*/orders/{id}*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-shopping-cart"></i>
                            <p>
                                {{ __('messages.Orders') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{route('payments')}}"
                            class="nav-link @if (request()->is('*/payments*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-wallet"></i>
                            <p>
                                {{ __('messages.Payments') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{ route('admin.customers') }}"
                            class="nav-link @if (request()->is('*/customers*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-users"></i>
                            <p>
                                {{ __('messages.Customers') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open mt-2">
                        <a href="{{ route('settings.index') }}"
                            class="nav-link @if (request()->is('*/settings*')) active @endif">
                            <i class="nav-icon fas fa-fw fa-cogs"></i>
                            <p>
                                {{ __('messages.Settings') }}
                            </p>
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </div>
</aside>
