<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="{{ route('website.index') }}">🛒{{ setting('site_name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
                class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item"><a class="nav-link" aria-current="page"
                        href="{{ route('website.index') }}">{{ __('messages.Home') }}</a></li>
                <li class="nav-item"><a class="nav-link" aria-current="page"
                        href="{{ route('contact.index') }}">{{ __('messages.Contact') }}</a></li>
                <li class="nav-item"><a class="nav-link"
                        href="{{ route('getCategories') }}">{{ __('messages.Categories') }}</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">{{ __('messages.Shop') }}</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item"
                                href="{{ route('getProducts') }}">{{ __('messages.Products') }}</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item"
                                href="{{ route('TrendProducts') }}">{{ __('messages.Trending Products') }}</a></li>
                    </ul>
                </li>
                <div class="dropdown mx-1">
                    <a class="btn btn- dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ LaravelLocalization::getCurrentLocaleNative() }}
                    </a>
                    <ul class="dropdown-menu">
                        @foreach (LaravelLocalization::getSupportedLocales() as $code => $local)
                            <li>
                                <a class="dropdown-item"
                                    href="{{ LaravelLocalization::getLocalizedURL($code) }}">{{ $local['native'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </ul>
            @auth
                <a href="{{ route('cart.index') }}">
                    <button class="btn btn-outline-dark" type="submit">
                        <i class="bi-cart-fill me-1"></i>
                        {{ __('messages.Cart') }}
                        <span
                            class="badge bg-dark text-white ms-1 rounded-pill">{{ Auth::user()->carts->sum('qty') }}</span>
                    </button>
                </a>
                <a href="{{ route('wishlist.index') }}">
                    <button class="btn btn-outline-danger mx-2" type="submit">
                        <i class="bi bi-heart-fill me-1"></i>
                        {{ __('messages.Wishlist') }}
                        <span
                            class="badge bg-danger text-white ms-1 rounded-pill">{{ Auth::user()->wishlists->count() }}</span>
                    </button>
                </a>
            @endauth
            @if (!Auth::check())
                <ul class="navbar-nav mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item"><a class="nav-link" aria-current="page"
                            href="{{ route('login') }}">{{ __('messages.Login') }}</a></li>
                    <li class="nav-item"><a class="nav-link" aria-current="page"
                            href="{{ route('register') }}">{{ __('messages.Register') }}</a></li>
                </ul>
            @else
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary   dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ Auth::user()->first_name }}
                    </button>
                    <ul class="dropdown-menu">
                        @auth
                            @if (Auth::user()->is_admin == 1)
                                <li><a class="dropdown-item"
                                        href="{{ route('admin.dashboard') }}">{{ __('messages.Dashboard') }}</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                            @endif
                        @endauth
                        <li><a class="dropdown-item"
                                href="{{ route('profile.edit') }}">{{ __('messages.Profile') }}</a></li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">{{ __('messages.Logout') }}</button>
                        </form>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</nav>
