@extends('website.index')
@section('image')
    {{ asset('storage/' . setting('contact_image')) }}
@endsection
@section('content_main_header')
    <h1 class="display-4 fw-bolder">{{ __('messages.Contact Us') }}</h1>
@endsection
@section('content')
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <p class="mt-4 fs-3 fw-bold">{{__('messages.contact_p')}}</p>
                <div class="my-5">
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="form-floating mb-3">
                            <input class="form-control" name="name" type="text" placeholder="Enter your name"
                                @error('name') is-invalid @enderror />
                            <label for="name">{{__('messages.name')}}</label>
                            @error('name')
                                <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" name="email" type="email" placeholder="Enter your email"
                                @error('email') is-invalid @enderror />
                            <label for="email">{{__('messages.email')}}</label>
                            @error('email')
                                <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" name="subject" type="tel" placeholder="Subject"
                                @error('subject') is-invalid @enderror />
                            <label for="phone">{{__('messages.subject')}}</label>
                            @error('subject')
                                <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="message" placeholder="Enter your message here" style="height: 12rem"
                                @error('message') is-invalid @enderror></textarea>
                            <label for="message">{{__('messages.message')}}</label>
                            @error('message')
                                <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button class="btn btn-primary" id="submitButton" type="submit">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
