@extends('website.index')
@section('messages')
    @if (session()->has('success'))
        <div class="alert alert-success m-auto my-3 w-3" role="alert">
            {{ session()->get('success') }}
        </div>
    @endif
@endsection
@section('content')
    <div class="" style="height: 630px">
        <div class="col-4 m-auto my-5" style="border: 1px solid rgb(205, 192, 192); padding:10px;">
            <header>
                <h2 class="text-lg font-medium">
                    {{ __('messages.Update Password') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-500">
                    {{ __('messages.Ensure your account is using a long, random password to stay secure.') }}
                </p>
            </header>
            <br>
            <hr>
            <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')
                <div class="col-md-12 mb-4">
                    <div data-mdb-input-init class="form-outline">
                        <x-input-label for="update_password_current_password" :value="__('messages.current_password')" />
                        <input type="password" id="update_password_current_password" name="current_password"
                            class="form-control" autocomplete="current-password" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <div data-mdb-input-init class="form-outline">
                        <x-input-label for="update_password_password" :value="__('messages.New Password')" />
                        <input type="password" id="form3Example4" name="password" class="form-control"
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <div data-mdb-input-init class="form-outline">
                        <x-input-label for="update_password_password_confirmation" :value="__('messages.Confirm Password')" />
                        <input type="password" id="update_password_password_confirmation" name="password_confirmation"
                            class="form-control" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" data-mdb-button-init data-mdb-ripple-init
                        class="btn btn-secondary btn-block mb-4">
                        {{ __('messages.Update') }}
                    </button>

                    @if (session('status') === 'password-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm text-gray-600 dark:text-gray-400">{{ __('Password Updated.') }}</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
