@extends('website.index')
@section('content_main_header')
    <h1 class="display-4 fw-bolder">{{ __('messages.Your purchases') }}</h1>
@endsection
@section('main_header')
    @include('website.layout.main_header')
@endsection
@section('content')
    <div class="container py-5">

        <h2 class="mb-5 text-center fw-bold">
            🛒 {{ __('messages.Your Shopping Cart') }}
        </h2>

        @if (session()->has('success'))
            <div class="alert alert-success col-md-5 mb-4 m-auto" role="alert">
                {{ session()->get('success') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger col-md-5 mb-4 m-auto" role="alert">
                {{ session()->get('error') }}
            </div>
        @endif

        @if ($cart_items->isEmpty())
            <div id="" class="text-center ">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Empty Cart" width="150"
                    class="mb-4">
                <h5 class="">{{ __('messages.Your cart is empty') }}</h5>
                <a href="{{ route('getProducts') }}" class="btn btn-primary mt-3">{{ __('messages.Back to Shop') }}</a>
            </div>
        @else
            <div class="row g-4" id="cartItems">
                @php
                    $total_price = 0;
                @endphp
                @foreach ($cart_items as $item)
                    <div class="col-md-6 col-lg-4 m-auto mt-2">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="card-img-top"
                                alt="Product Image" style="height: 500px;object-fit: cover;">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title fw-bold">{{ $item->product->name }}</h5>
                                    <p class="card-text text-muted small">{{ $item->product->short_description }}</p>
                                </div>

                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">{{ __('messages.price') }}:</span>
                                        <span class="text-success fw-bold">{{ $item->product->price }}$</span>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="fw-semibold">{{ __('messages.Quantity') }} :
                                            {{ $item->qty }}</span>
                                        <div class="input-group input-group-sm" style="max-width: 100px;">
                                            <form action="{{ route('cart.UpdateQty', [$item->id, $item->product->id]) }}"
                                                method="POST" class="input-group input-group-sm">
                                                @csrf
                                                @method('put')
                                                <input type="number" class="form-control text-center" name="qty"
                                                    value="{{ $item->qty }}" min="1"
                                                    max="{{ $item->product->qty }}">
                                                <button class="btn btn-outline-secondary">→</button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-semibold">{{ __('messages.Total') }}:</span>
                                        <span
                                            class="text-success fw-bold">{{ $totale_item_price = $item->qty * $item->product->price }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-semibold">{{ __('messages.Added at') }} :</span>
                                        <span class="fw-bold">{{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-semibold">{{ __('messages.Updated at') }} :</span>
                                        <span class="fw-bold">{{ $item->updated_at->diffForHumans() }}</span>
                                    </div>
                                    <button type="submit" type="button" class="btn btn-outline-danger" style="width:150px"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{ $item->id }}">
                                        <i class="bi bi-trash"></i>{{ __('messages.Remove') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @php
                        $total_price += $totale_item_price;
                    @endphp
                @endforeach
            </div>
        @endif

        @if (!$cart_items->isEmpty())
            <div class="mt-5 text-end">
                <h4 class="fw-bold mb-3">
                    {{ __('messages.Grand Total') }}: <span class="text-success">${{ $total_price }}</span>
                </h4>
                <a href="" class="btn btn-primary btn-lg">
                    {{ __('messages.Proceed to Checkout') }} →
                </a>
            </div>
        @endif
    </div>
    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.Delete confirmation') }}</h5>
                </div>

                <div class="modal-body">
                    {{ __('messages.Are you sure you want to delete?') }}
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>

                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">{{ __('messages.delete') }}</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var deleteModal = document.getElementById('deleteModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {

                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');

                var form = document.getElementById('deleteForm');
                form.action = "/product/cart/" + id;
            });
        });
    </script>
@endsection
