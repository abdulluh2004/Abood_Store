@extends('website.index')
@section('content_main_header')
    <h1 class="display-4 fw-bolder">{{ $category->getTranslation('name', app()->getLocale()) }}</h1>
    <p class="lead fw-normal text-white mb-0 fs-3">
        {{ $category->getTranslation('description', app()->getLocale()) }}
    </p>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-md-5 mb-4">
                <img src="{{ asset('storage/' . $category->image) }}"
                    alt="{{ $category->getTranslation('name', app()->getLocale()) }}" class="img-fluid rounded shadow-sm">
            </div>

            <div class="col-md-7">
                <h2 class="fw-bold">{{ $category->getTranslation('name', app()->getLocale()) }}</h2>

                <p class="text-muted mb-2">
                    <strong>{{ __('messages.slug') }}:</strong> {{ $category->slug }}
                </p>
                <p class="text-muted mb-2">
                    <strong>{{ __('messages.slug') }}:</strong> {{ $category->section }}
                </p>

                <p class="text-secondary small mb-4">
                    {{ $category->getTranslation('description', app()->getLocale()) }}
                </p>

                <div class="mt-2">
                    @if ($category->is_popular)
                        <span class="badge bg-warning text-dark">🔥 {{ __('messages.Popular') }}</span>
                    @endif
                    {{-- @if ($category->is_showing)
                        <span class="badge bg-success">{{ __('messages.Visible') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('messages.Hidden') }}</span>
                    @endif --}}
                </div>
            </div>
        </div>

        <div class="mb-5">
            <h5 class="fw-bold">{{ __('messages.Meta Information') }}</h5>
            <ul class="list-unstyled small">
                <li><strong>{{ __('messages.Meta Title') }}:</strong>
                    {{ $category->getTranslation('meta_title', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Description') }}:</strong>
                    {{ $category->getTranslation('meta_description', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Keywords') }}:</strong> {{ $category->meta_keywords }}</li>
            </ul>
        </div>

        @if (isset($category->products) && $category->products->count() > 0)
            <div>
                <h4 class="fw-bold mb-4">{{ __('messages.Products in this Category') }}</h4>
                <div class="row">
                    @foreach ($category->products as $product)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->getTranslation('name', app()->getLocale()) }}">
                                <div class="card-body">
                                    <h6 class="card-title mb-2">
                                        {{ $product->getTranslation('name', app()->getLocale()) }}
                                    </h6>
                                    <p class="text-success fw-bold mb-1">${{ $product->selling_price }}</p>
                                    <a href="{{ route('getProductsBySlug', [$category->slug, $product->slug]) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        {{ __('messages.View Product') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="text-muted">{{ __('messages.No products available in this category.') }}</p>
        @endif
    </div>
@endsection
