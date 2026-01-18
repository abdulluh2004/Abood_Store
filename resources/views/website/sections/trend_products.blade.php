@extends('website.index')
@section('content_main_header')
    <h1 class="display-4 fw-bolder">{{ __('messages.Products') }}</h1>
    <p class="lead fw-normal text-white mb-0 fs-3">
        {{ __('messages.Trending Products') }}
    </p>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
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

                                <div class="card-body p-4 text-center">
                                    <h5 class="fw-bolder">{{ $product->name }}</h5>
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
