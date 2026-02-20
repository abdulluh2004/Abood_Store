@extends('website.index')
@section('image')
{{ asset('storage/' . setting('hero_image')) }}
@endsection
@section('content')
    {{--  Section: Design Block -->hsl(0, 0%, 96%) --}}
    <section class="">
        <!-- Jumbotron -->
        <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%); height:680px;">
            <div class="container">
                <div class="row gx-lg-5 align-items-center py-5">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <h1 class="my-5 display-3 fw-bold ls-tight">
                            {{ __('messages.The Best offer') }}
                            <br />
                            <span class="text-primary">{{ __('messages.for your purchases') }}</span>
                        </h1>
                        <p style="color: hsl(217, 10%, 50.8%)">
                            {{ __('messages.Discover our store — where quality meets value!') }}
                            <br>
                            {{ __('messages.intro text') }}
                        </p>
                    </div>
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="card">
                            <div class="card-body py-5 px-md-5">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <!-- 2 column grid layout with text inputs for the first and last names -->
                                    <div class="row">
                                        @if (session()->has('error'))
                                            <div class="alert alert-danger col-md-12 mb-4"  role="alert">
                                                {{ session()->get('error') }}
                                            </div>
                                        @endif
                                        <!-- Email input -->
                                        <div class="col-md-12 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                {{-- <x-input-error :messages="$errors->get('email')" class="mt-2" /> --}}
                                                <x-input-label for="email" :value="__('messages.email')" />
                                                <input type="email" name="email" id="form3Example3"
                                                    class="form-control @error('email') is-invalid @enderror" />
                                                @error('email')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- Password input -->
                                        <div class="col-md-12 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                {{-- <x-input-error :messages="$errors->get('password')" class="mt-2" /> --}}
                                                <x-input-label for="passwrod" :value="__('messages.password')" />
                                                <input type="password" id="form3Example4" name="password"
                                                    class="form-control @error('email') is-invalid @enderror" />
                                                @error('password')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end mb-2">
                                            @if (Route::has('password.request'))
                                                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                                                    href="{{ route('password.request') }}">
                                                    {{ __('messages.Forgot your password?') }}
                                                </a>
                                            @endif
                                        </div>
                                        <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-primary btn-block mb-4">
                                            {{ __('messages.Login') }}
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
@endsection
