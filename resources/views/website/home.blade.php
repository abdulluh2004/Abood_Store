@extends('website.index')
@section('content_main_header')
    <h3 class="display-4 fw-bolder">{{ __('Abood_Store') }}</h3>
    <p class="lead fw-normal text-white mb-0 fs-3">
        {{ __('messages.Start your journey with the best products') }}
    </p>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                @forelse ($categories as $category)
                    <div class="col mb-5">
                        <div class="card h-100 shadow-sm">
                            <div style="width: 100%; height: 250px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name ?? 'Category Image' }}" class="card-img-top"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                            <span class="text-bg-secondary text-center"
                                style="padding:5px 5px;">{{ __('messages.category') }}</span>
                            <div class="card-body p-4 text-center">
                                <h5 class="fw-bolder">{{ $category->meta_title }}</h5>
                                <hr>
                                <p class="text-muted mb-0">{{ $category->meta_description }}</p>
                            </div>

                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent text-center">
                                <a class="btn btn-outline-dark mt-auto"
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
            {{ $categories->withQueryString()->links() }}
        </div>
    </section>
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                @forelse ($products as $product)
                    @if ($product->category->is_showing == 1)
                        <div class="col mb-5">
                            <div class="card h-100 shadow-sm">
                                <div style="width: 100%; height: 250px; overflow: hidden;">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name ?? 'product Image' }}" class="card-img-top"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                </div>

                                <span class="text-bg-secondary text-center"
                                    style="padding:5px 5px;">{{ __('messages.product') }}</span>
                                <div class="card-body p-4 text-center">
                                    <h5 class="fw-bolder">{{ $product->name }}</h5>
                                    <hr>
                                    <p class="text-muted mb-0">{{ $product->meta_description }}</p>
                                </div>

                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent text-center">
                                    <a class="btn btn-outline-dark mt-auto"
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
            {{ $products->withQueryString()->links() }}
        </div>
    </section>
@endsection
