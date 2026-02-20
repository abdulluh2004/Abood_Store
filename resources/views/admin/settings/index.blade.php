@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">{{ __('messages.site settings') }}</h1>
@endsection
@section('content')
    <div class="container">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row">
                <div class="col-md-9 mb-3">
                    <label>{{ __('messages.site name') }}</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="form-control">
                </div>

                <div class="col-md-9 mb-3">
                    <label>{{ __('messages.site logo') }}</label>
                    <input type="file" name="site_logo" class="form-control">
                </div>

                <div class="col-md-9 mb-3">
                    <label>{{ __('messages.hero image') }}</label>
                    <input type="file" name="hero_image" class="form-control">
                </div>

                <div class="col-md-9 mb-3">
                    <label>{{ __('messages.contact image') }}</label>
                    <input type="file" name="contact_image" class="form-control">
                </div>

                <div class="col-12">
                <button type="submit" class="btn btn-primary mb-1">{{ __('messages.save') }}</button>
            </div>
            </div>
        </form>
    </div>
@endsection
