@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">{{ __('messages.Cutsomer Detiles') }}</h1>
@endsection
@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow rounded-4 p-4" style="width: 28rem; background-color: #ffffff;">
            <div class="text-center mb-3">
                @if ($customer->image !== null)
                    <img src="{{ asset('storage/' . $customer->image) }}" class="rounded-circle"
                        style="width: 150px; margin:auto; height: 150px; object-fit: cover;">
                @else
                    <img src="https://th.bing.com/th/id/OIP.sXLXpFjl-Ze_tONUp_hPPwHaHa?rs=1&pid=ImgDetMain&cb=idpwebp1&o=7&rm=3"
                        class="rounded-circle" style="width: 150px; margin:auto; height: 150px; object-fit: cover;">
                @endif
            </div>
            <h4 class="text-center mb-4" style="font-size: 30px">{{ $customer->first_name }} {{ $customer->last_name }}</h4>

            <table class="table table-borderless shadow">
                <tbody>
                    <tr>
                        <th class="text-muted">{{ __('messages.email') }}</th>
                        <td>{{ $customer->email ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.phone_number') }}</th>
                        <td>{{ $customer->phone_number ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.address1') }}</th>
                        <td>{{ $customer->address1 ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.address2') }}</th>
                        <td>{{ $customer->address2 ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.pincode') }}</th>
                        <td>{{ $customer->pincode ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.country') }}</th>
                        <td>{{ $customer->country ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.city') }}</th>
                        <td>{{ $customer->city ?? '----' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('messages.register_at') }}</th>
                        <td>{{ $customer->created_at->format('d:M:Y')}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
