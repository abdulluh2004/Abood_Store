@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">
        {{ __('messages.Orders') }}</h1>
@endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('messages.customers') }}</th>
                        <th>{{ __('messages.price') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.Added at') }}</th>
                        <th>{{ __('messages.Updated at') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->user->first_name }}</td>
                            <td>${{ $order->total_amount }}</td>
                            <td>
                                @if ($order->status == 'paid')
                                    <span class="badge bg-success p-1">{{ $order->status }}</span>
                                @elseif ($order->status == 'pending')
                                    <span class="badge bg-info p-1">{{ $order->status }}</span>
                                @else
                                    <span class="badge bg-danger p-1">{{ $order->status }}</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('h:m a') }}</td>
                            <td>{{ $order->updated_at->format('h:m a') }}</td>
                            <td>
                                <a href="{{route('orders.show' , $order->id)}}" class="btn btn-info"><i class="fi fi-sr-eye mx-3"></i></a>
                            </td>

                        </tr>
                    @empty
                        <h1 class="alert alert-light" role="alert">{{ __('messages.No data to display') }}</h1>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
@endsection
