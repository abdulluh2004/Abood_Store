@extends('website.index')
@section('image')
{{ asset('storage/' . setting('hero_image')) }}
@endsection
@section('content_main_header')
    <h1 class="display-4 fw-bolder">{{ __('messages.Products') }}</h1>
    <p class="lead fw-normal text-white mb-0 fs-3">
        {{ __('messages.Trending Products') }}
    </p>
@endsection
@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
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
@endsection
