@extends('website.index')
@section('image')
{{ asset('storage/' . setting('hero_image')) }}
@endsection
@section('content_main_header')
    <h1 class="fw-bold">{{ __('messages.The latest products at the best prices') }}</h1>
    <h4 class="">
        {{ __('messages.Start your journey with the best products') }}
    </h4>
    <a href="{{ route('getProducts') }}" class="btn btn-light btn-lg mt-3">{{ __('messages.Browse Products') }}</a>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <h3 class="mb-5 text-center">{{ __('messages.Shop by category') }}</h3>
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                @forelse ($categories as $category)
                    <div class="col mb-5">
                        <div class="card h-100 shadow-sm">
                            <div style="width: 100%; height: 250px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name ?? 'Category Image' }}" class="card-img-top"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="card-body p-4 text-center">
                                <h5 class="fw-bolder">{{ $category->name }}</h5>
                                <p class="text-muted mb-0">{{ $category->products_count . ' ' . __('messages.product')}}</p>
                            </div>

                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent text-center">
                                <a class="btn btn-outline-dark mt-auto col-12"
                                    href="{{ route('getCategoriesBySlug', $category->slug) }}">
                                    {{ __('messages.Show More') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center ">
                        <h4 class="">{{ __('messages.No categories to display') }}</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <h3 class="mb-4 text-center">{{ __('messages.Featured Products') }}</h3>
            <div class="row g-4">
                @forelse ($products as $product)
                    @if ($product->category->is_showing == 1)
                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div style="width: 100%; height: 300px; overflow: hidden;">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name ?? 'product Image' }}" class="card-img-top"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="text-success fw-bold">{{ $product->selling_price }}$</p>
                                    <a class="btn btn-outline-dark mt-auto col-12"
                                        href="{{ route('getProductsBySlug', [$product->category->slug, $product->slug]) }}">
                                        {{ __('messages.Show More') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center ">
                        <h4 class="">{{ __('messages.No products to display') }}</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5 text-center">
        <div class="container">
            <h3>{{ __('messages.Subscribe to get all the latest updates') }}📩</h3>
            <p class="text-muted">{{ __('messages.Exclusive offers and special discounts for subscribers') }}</p>
            <form class="row justify-content-center mt-4">
                <div class="col-md-4">
                    <input type="email" class="form-control" placeholder="{{ __('messages.Enter your email') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">{{ __('messages.Subscription') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
