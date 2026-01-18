{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
 --}}

@include('admin.layout.head')
<section class="">
    <!-- Jumbotron -->
    <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%); height:100%">
        <div class="container">
            <div class="row gx-lg-5 align-items-center py-5">
                <div class="col-lg-6 mb-5 mb-lg-0 mx-auto">
                    <div class="card">
                        <div class="card-body py-5 px-md-5">
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <!-- 2 column grid layout with text inputs for the first and last names -->
                                <div class="row">
                                    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                                        {{ __('messages.Forgot your password') }}
                                    </div>
                                    <!-- Email input -->
                                    <div class="col-md-12 mb-4">
                                        <div data-mdb-input-init class="form-outline">
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            <input type="email" name="email" id="form3Example3"
                                                class="form-control" />
                                            <x-input-label for="email" :value="__('messages.email')" />
                                        </div>
                                    </div>
                                    <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                        class="btn btn-primary btn-block mb-4">
                                        {{ __('messages.Email Password Reset Link') }}
                                    </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jumbotron -->
</section>
<!-- Section: Design Block -->
@include('admin.layout.footer_scripts')
