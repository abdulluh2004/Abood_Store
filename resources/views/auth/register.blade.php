@extends('website.index')
@section('image')
{{ asset('storage/' . setting('hero_image')) }}
@endsection
@section('content')
    <!-- Section: Design Block -->
    <section class="">
        <!-- Jumbotron -->
        <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%);">
            <div class="container">
                <div class="row gx-lg-5 align-items-center">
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
                                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                                    @csrf
                                    <!-- 2 column grid layout with text inputs for the first and last names -->
                                    <div class="row">
                                        {{-- first_name --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="first_name" :value="__('messages.first_name')" />
                                                <input type="text" id="form3Example1" name="first_name"
                                                    class="form-control @error('first_name') is-invalid @enderror" />
                                                @error('first_name')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- last_name --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="Last_name" :value="__('messages.Last_name')" />
                                                <input type="text" id="form3Example2" name="last_name"
                                                    class="form-control @error('last_name') is-invalid @enderror" />
                                                @error('last_name')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- Password input -->
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="passwrod" :value="__('messages.password')" />
                                                <input type="password" id="form3Example4" name="password"
                                                    class="form-control @error('password') is-invalid @enderror" />
                                                @error('password')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- password_confirmation --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="password_confirmation" :value="__('messages.password_confirmation')" />
                                                <input type="password" name="password_confirmation" id="form3Example4"
                                                    class="form-control @error('password_confirmation') is-invalid @enderror" />
                                                @error('password_confirmation')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- Email input -->
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="email" :value="__('messages.email')" />
                                                <input type="email" name="email" id="form3Example3"
                                                    class="form-control @error('email') is-invalid @enderror" />
                                                @error('email')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- phone_number --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="phone_number" :value="__('messages.phone_number')" />
                                                <input type="text" id="form3Example2" name="phone_number"
                                                    class="form-control @error('phone_number') is-invalid @enderror" />
                                                @error('phone_number')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- address1 --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="address1" :value="__('messages.address1')" />
                                                <input type="text" id="form3Example2" name="address1"
                                                    class="form-control @error('address1') is-invalid @enderror" />
                                                @error('address1')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- address2 --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="address2" :value="__('messages.address2')" />
                                                <input type="text" id="form3Example2" name="address2"
                                                    class="form-control @error('address2') is-invalid @enderror" />
                                                @error('address2')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- country --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="country" :value="__('messages.country')" />
                                                <input type="text" id="form3Example2" name="country"
                                                    class="form-control @error('country') is-invalid @enderror" />
                                                @error('country')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- city --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="city" :value="__('messages.city')" />
                                                <input type="text" id="form3Example2" name="city"
                                                    class="form-control @error('city') is-invalid @enderror" />
                                                @error('city')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- pincode --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="pincode" :value="__('messages.pincode')" />
                                                <input type="text" id="form3Example2" name="pincode"
                                                    class="form-control @error('pincode') is-invalid @enderror" />
                                                @error('pincode')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- image --}}
                                        <div class="col-md-6 mb-4">
                                            <div data-mdb-input-init class="form-outline">
                                                <x-input-label for="image" :value="__('messages.image')" />
                                                <input type="file" id="form3Example2" name="image"
                                                    class="form-control @error('image') is-invalid @enderror" />
                                                @error('image')
                                                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit button -->
                                    <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                        class="btn btn-primary btn-block col-md-12 mb-4">
                                        {{ __('messages.Sign up') }}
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
