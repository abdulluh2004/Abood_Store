@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">
        {{ __('messages.Order') }} #({{ $order->id }})</h1>
@endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 30%">{{ __('messages.customers') }}</th>
                        <td style="width: 20%">{{ $order->user->first_name }}</td>
                        <th style="width: 30%">{{ __('messages.total_price') }}</th>
                        <td style="width: 20%">${{ $order->total_amount }}</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th style="width: 30%">{{ __('messages.Added at') }}</th>
                        <td style="width: 20%">{{ $order->created_at->format('h:m a') }}</td>
                        <th style="width: 30%">{{ __('messages.Updated at') }}</th>
                        <td style="width: 20%">{{ $order->updated_at->format('h:m a') }}</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
    @if($order->status == 'paid')
    <div class="card mt-5">
        <div class="card-body">
            <h3 class="alert alert-light" role="alert">
                {{ __('messages.Order_items') }}</h3>

            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('messages.product_name') }}</th>
                        <th>{{ __('messages.price') }}</th>
                        <th>{{ __('messages.quantity') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order_items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>${{ $item->product->price }}</td>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
@endsection
