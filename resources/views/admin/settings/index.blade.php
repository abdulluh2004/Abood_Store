@extends('admin.index')

@section('content')
    <h3 class="alert alert-light" role="alert">{{ __('Store settings') }}</h3>
{{-- @section('messages') --}}
    @if (session()->has('success'))
        <div class="alert alert-success" style="width:300px">{{ session()->get('success') }}</div>
    @endif
{{-- @endsection --}}
<div class="container">
    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')

        {{-- @dd($settings) --}}
        <div class="col-md-9 mb-3">
            <label>{{ __('messages.store name') }}</label>
            <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="form-control">
        </div>

        <div class="col-md-9 mb-3">
            <label>{{ __('messages.site description') }}</label>
            <textarea name="site_description" class="form-control">
            {{ $settings['site_description'] ?? '' }}
        </textarea>
        </div>

        <div class="col-md-9 mb-3">
            <label>{{ __('messages.website logo') }}</label>
            <input type="file" name="logo" class="form-control">

            @if (!empty($settings['logo']))
                <img src="{{ asset('storage/' . $settings['logo']) }}" width="120" class="mt-2">
            @endif
        </div>

        <button class="btn btn-primary">{{ __('messages.save') }}</button>
    </form>
</div>
@endsection
