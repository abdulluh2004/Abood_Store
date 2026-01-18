@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">{{ __('messages.sohw product') }}</h1>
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

                <div class="mt-4">
                    <h5 class="fw-bold">{{ __('messages.Description') }}</h5>
                    <p>{!! $product->getTranslation('description', app()->getLocale()) !!}</p>
                </div>

                <div class="mt-3">
                    @if ($product->is_popular)
                        <span class="badge bg-warning text-dark">🔥 {{ __('messages.Popular') }}</span>
                    @else
                        <span class="badge bg-warning text-dark"> {{ __('messages.not popular') }}</span>
                    @endif
                    @if ($product->is_showing)
                        <span class="badge bg-success">{{ __('messages.Visible') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('messages.Hidden') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-5">
            <h5 class="fw-bold">{{ __('messages.Meta Information') }}</h5>
            <ul class="list-unstyled small">
                <li><strong>{{ __('messages.Meta Title') }}:</strong>
                    {{ $product->getTranslation('meta_title', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Description') }}:</strong>
                    {{ $product->getTranslation('meta_description', app()->getLocale()) }}</li>
                <li><strong>{{ __('messages.Meta Keywords') }}:</strong> {{ $product->meta_keywords }}</li>
            </ul>
        </div>
    </div>
@endsection
