@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">
        {{ __('messages.Payments') }}</h1>
@endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <table id="example1" class="table table-bpaymented table-striped">
                <thead>
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('messages.customers') }}</th>
                        <th>{{ __('messages.price') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.Added at') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->user->first_name }}</td>
                            <td>${{ $payment->amount }}</td>
                            <td>
                                <span class="badge bg-success p-1">{{ $payment->status }}</span>
                            </td>
                            <td>{{ $payment->created_at->format('h:m a') }}</td>
                            <td>
                                <a href="{{route('orders.show' , $payment->order->id)}}" class="btn btn-info"><i class="fi fi-sr-eye mx-3"></i></a>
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
