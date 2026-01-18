@extends('website.index')
@section('content_main_header')
    @if (isset($product->category))
        <h1 class="display-4 fw-bolder">{{ $product->category->getTranslation('name', app()->getLocale()) }}</h1>
    @endif
    <p class="lead fw-normal text-white mb-0 fs-3">
        {{ $product->getTranslation('name', app()->getLocale()) }}
    </p>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-5 mb-4">
                <img src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->getTranslation('name', app()->getLocale()) }}" class="img-fluid rounded shadow-sm">
            </div>

            <div class="col-md-7">
                <h2 class="fw-bold">{{ $product->getTranslation('name', app()->getLocale()) }}</h2>

                <p class="text-muted">
                    {{ __('messages.category') }}:
                    <span class="text-primary">{{ $product->category->name ?? '-' }}</span>
                </p>

                <p class="text-secondary small">
                    {{ $product->getTranslation('short_description', app()->getLocale()) }}
                </p>

                <div class="my-3">
                    <h4 class="fw-bold text-success mb-0">${{ $product->selling_price }}</h4>
                    @if ($product->selling_price < $product->price)
                        <small class="text-muted text-decoration-line-through">${{ $product->price }}</small>
                    @endif
                    <div class="small text-muted">{{ __('messages.tax') }}: {{ $product->tax }}%</div>
                </div>

                <p>
                    <strong>{{ __('messages.Available Quantity') }}:</strong>
                    {{ $product->qty > 0 ? $product->qty : __('messages.Out of Stock') }}
                </p>

                @if (session()->has('error'))
                    <div class="alert alert-danger col-md-7 mb-4" role="alert">
                        {{ session()->get('error') }}
                    </div>
                @elseif (session()->has('success'))
                    <div class="alert alert-success col-md-7 mb-4" role="alert">
                        {{ session()->get('success') }}
                    </div>
                @endif
                @auth
                    <div class="mb-4 d-flex flex-wrap align-items-center gap-2">
                        @if ($product->qty > 0)
                            <form action="{{ route('cart.addToCart', $product->id) }}" method="POST"
                                class="d-flex flex-wrap align-items-center gap-2">
                                @csrf
                                <div class="input-group" style="width: 120px;">
                                    <span class="input-group-text">{{ __('messages.qty') }}</span>
                                    <input type="number" name="qty" value="1" min="1"
                                        max="{{ $product->qty }}" oninput="validateQty(this)" class="form-control text-center">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    🛒 {{ __('messages.Add to Cart') }}
                                </button>

                            </form>
                            <form action="{{ route('wishlist.AddTowishlist', $product->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    ❤ {{ __('messages.Add to Wishlist') }}
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <p class="text-muted">
                        {{ __('messages.Login to add to cart or wishlist') }} :
                        <a href="{{ route('login') }}" class="text-primary ">{{ __('messages.Login') }}</a>
                    </p>
                @endauth
                <div class="mt-4">
                    <h5 class="fw-bold">{{ __('messages.Description') }}</h5>
                    <p>{{ $product->getTranslation('description', app()->getLocale()) }}</p>
                </div>

                <div class="mt-3">
                    @if ($product->is_popular)
                        <span class="badge bg-warning text-dark">🔥 {{ __('messages.Popular') }}</span>
                    @else
                        <span class="badge bg-warning text-dark"> {{ __('messages.not popular') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-0">
            <h5 class="fw-bold">{{ __('messages.Meta Information') }}</h5>
            <ul class="list-unstyled small">
                <li><strong>{{ __('messages.Meta Title') }}:</strong>
                    {{ $product->getTranslation('meta_title', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Description') }}:</strong>
                    {{ $product->getTranslation('meta_description', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Keywords') }}:</strong> {{ $product->meta_keywords }}</li>
            </ul>
        </div>

        @if (isset($product->category))
            <div>
                <h4 class="fw-bold mb-4">{{ __('messages.The product belongs to this category') }}</h4>
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('storage/' . $product->category->image) }}" class="card-img-top"
                                alt="{{ $product->category->getTranslation('name', app()->getLocale()) }}">
                            <div class="card-body">
                                <h6 class="card-title mb-2">
                                    {{ $product->category->getTranslation('name', app()->getLocale()) }}
                                </h6>
                                <a href="{{ route('getCategoriesBySlug', $product->category->slug) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    {{ __('messages.View Category') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@section('more_scripts')
    <script>
        function validateQty(input) {
            const min = parseInt(input.min);
            const max = parseInt(input.max);
            let value = parseInt(input.value);

            if (isNaN(value) || value < min) {
                input.value = min;
            } else if (value > max) {
                input.value = max;
            }
        }
    </script>
@endsection
@endsection
