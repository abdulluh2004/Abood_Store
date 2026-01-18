@extends('website.index')

@section('messages')
    @if (session()->has('success'))
        <div class="alert alert-success m-auto my-3 text-center" style="max-width: 400px;">
            {{ session()->get('success') }}
        </div>
    @endif
@endsection

@section('content')
    <div class="container my-5" style="min-height: 70vh;">

        <div class="card shadow-sm border-0" style="max-width: 650px; margin: auto;">
            <div class="card-body p-4">

                <h3 class="fw-bold text-danger mb-3">{{ __('messages.Delete Account') }}</h3>

                <p class="text-muted">
                    {{ __('messages.delete_account_warning') }}
                </p>

                <hr>

                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-3">
                    @csrf
                    @method('delete')

                    <label for="password" class="form-label">{{ __('messages.Password') }}</label>

                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ __('messages.confirm_delete') }}">

                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            {{ __('messages.cancel') }}
                        </a>

                        <button type="submit" class="btn btn-danger">
                            {{ __('messages.delete_permanently') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
@endsection
