@extends('website.index')
@section('messages')
    @if (session()->has('success'))
        <div class="alert alert-success m-auto my-2" style="width:300px" role="alert">
            {{ session()->get('success') }}
        </div>
    @endif
@endsection
@section('content')
    <div class="container py-5">
        <div class="card shadow rounded-4 p-4" style="max-width: 850px; margin: auto;">
            <div class="row g-4 align-items-center">
                {{-- user image --}}
                <div class="col-4" style="margin-bottom: 300px;">
                    @if (Auth::user()->image)
                        <img src="{{ asset('storage/' . Auth::user()->image) }}" class="rounded-circle "
                            style="width:180px;height:180px;">
                    @else
                        <img src="https://th.bing.com/th/id/OIP.sXLXpFjl-Ze_tONUp_hPPwHaHa?rs=1&pid=ImgDetMain"
                            class="rounded-circle" style="width: 180px; height: 180px;">
                    @endif
                    <a href="{{ route('password.create') }}" class="btn btn-primary mt-3"
                        style="border-radius: 20px; width:180px">{{ __('messages.Change Password') }}</a>
                    <a href="{{ route('profile.delete') }}" class="btn btn-danger mt-3"
                        style="border-radius: 20px; width:180px">{{ __('messages.delete acount') }}</a>
                </div>
                {{--  user info --}}
                <div class="col-md-8 @if (LaravelLocalization::getCurrentLocale() == 'en') border-start px-5 @else border-end pe-5 @endif">
                    <h3 class="mb-4 fw-bold " style="font-size: 30px">{{ __('messages.Edit Your Profile!') }}</h3>
                    <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('patch')
                        <div class="row">
                            {{-- first_name --}}
                            <div class="col-md-6 mb-4">
                                <div data-mdb-input-init class="form-outline">
                                    <x-input-label for="first_name" :value="__('messages.first_name')" />
                                    <input type="text" id="form3Example1" name="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        value="{{ Auth::user()->first_name }}" />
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
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        value="{{ Auth::user()->last_name }}" />
                                    @error('last_name')
                                        <div class="alert alert-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            {{-- email --}}
                            <div class="col-md-6 mb-4">
                                <div data-mdb-input-init class="form-outline">
                                    <x-input-label for="email" :value="__('messages.email')" />
                                    <input type="email" name="email" id="form3Example3"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ Auth::user()->email }}" />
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
                                        class="form-control @error('phone_number') is-invalid @enderror"
                                        value="{{ Auth::user()->phone_number }}" />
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
                                        class="form-control @error('address1') is-invalid @enderror"
                                        value="{{ Auth::user()->address1 }}" />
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
                                        class="form-control @error('address2') is-invalid @enderror"
                                        value="{{ Auth::user()->address2 }}" />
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
                                        class="form-control @error('country') is-invalid @enderror"
                                        value="{{ Auth::user()->country }}" />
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
                                        class="form-control @error('city') is-invalid @enderror"
                                        value="{{ Auth::user()->city }}" />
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
                                        class="form-control @error('pincode') is-invalid @enderror"
                                        value="{{ Auth::user()->pincode }}" />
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
                            {{ __('messages.Update') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
