@extends('admin.index')
@section('content_title')
    <h1 class="alert alert-light" role="alert">{{ __('messages.Edit category') }}</h1>
@endsection
@section('content')
@section('messages')
    @if (session()->has('success'))
        <div class="alert alert-success" style="width:300px" role="alert">
            {{ session()->get('success') }}
        </div>
    @endif
@endsection
<div class="container">
    <form action="{{ route('categories.update' , $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            {{-- name_ar --}}
            <div class="col-md-6 mb-3">
                <label for="name_ar" class="form-label">{{ __('messages.name_ar') }}</label>
                <input type="text" name="name_ar" id="name_ar" value="{{$category->getTranslation('name','ar')}}"
                    class="form-control @error('name_ar') is-invalid @enderror">
                @error('name_ar')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- name_en --}}
            <div class="col-md-6 mb-3">
                <label for="name_en" class="form-label">{{ __('messages.name_en') }}</label>
                <input type="text" name="name_en" id="name_en" value="{{$category->getTranslation('name','en')}}"
                    class="form-control @error('name_en') is-invalid @enderror">
                @error('name_en')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- slug --}}
            <div class="col-md-6 mb-3">
                <label for="slug" class="form-label">{{ __('messages.slug') }}</label>
                <input type="text" name="slug" id="slug" value="{{$category->slug}}"
                    class="form-control @error('slug') is-invalid @enderror">
                @error('slug')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- image --}}
            <div class="col-md-6 mb-3">
                <label for="image" class="form-label">{{ __('messages.image') }}</label>
                <input type="file" name="image" id="image"
                    class="form-control @error('image') is-invalid @enderror">
                @error('image')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- description_ar --}}
            <div class="col-md-6 mb-3">
                <label for="description_ar" class="form-label">{{ __('messages.description_ar') }}</label>
                <textarea name="description_ar" id="description_ar" rows="4"
                    class="form-control @error('description_ar') is-invalid @enderror">{{$category->getTranslation('description','ar')}}</textarea>
                @error('description_ar')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- description_en --}}
            <div class="col-md-6 mb-3">
                <label for="description_en" class="form-label">{{ __('messages.description_en') }}</label>
                <textarea name="description_en" id="description_en" rows="4"
                    class="form-control @error('description_en') is-invalid @enderror">{{$category->getTranslation('description','en')}}</textarea>
                @error('description_en')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- is_showing --}}
            <div class="col-md-6 mb-3">
                <label class="form-label d-block">{{ __('messages.is_showing') }}</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_showing" id="active" value="1" {{($category->is_showing == 1)? 'checked' : '' }}>
                    <label class="form-check-label" for="active">{{ __('messages.yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_showing" id="inactive" value="0" {{($category->is_showing == 0)? 'checked' : '' }}>
                    <label class="form-check-label" for="inactive">{{ __('messages.no') }}</label>
                </div>
                @error('is_showing')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- is_popular --}}
            <div class="col-md-6 mb-3">
                <label class="form-label d-block">{{ __('messages.is_popular') }}</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_popular" id="yes" value="1" {{($category->is_popular == 1)? 'checked' : '' }}>
                    <label class="form-check-label" for="yes">{{ __('messages.yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_popular" id="no" value="0" {{($category->is_popular == 0)? 'checked' : '' }}>
                    <label class="form-check-label" for="no">{{ __('messages.no') }}</label>
                </div>
                @error('is_popular')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- meta_title_ar --}}
            <div class="col-md-6 mb-3">
                <label for="meta_title_ar" class="form-label">{{ __('messages.meta_title_ar') }}</label>
                <input type="text" name="meta_title_ar" id="meta_title_ar" value="{{$category->getTranslation('meta_title','ar')}}"
                    class="form-control @error('meta_title_ar') is-invalid @enderror">
                @error('meta_title_ar')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- meta_title_en --}}
            <div class="col-md-6 mb-3">
                <label for="meta_title_en" class="form-label">{{ __('messages.meta_title_en') }}</label>
                <input type="text" name="meta_title_en" id="meta_title_en" value="{{$category->getTranslation('meta_title','en')}}"
                    class="form-control @error('meta_title_en') is-invalid @enderror">
                @error('meta_title_en')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- meta_description_ar --}}
            <div class="col-md-6 mb-3">
                <label for="meta_description_ar" class="form-label">{{ __('messages.meta_description_ar') }}</label>
                <textarea name="meta_description_ar" id="meta_description_ar" rows="3"
                    class="form-control @error('meta_description_ar') is-invalid @enderror">{{$category->getTranslation('meta_description','ar')}}</textarea>
                @error('meta_description_ar')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- meta_description_en --}}
            <div class="col-md-6 mb-3">
                <label for="meta_description_en" class="form-label">{{ __('messages.meta_description_en') }}</label>
                <textarea name="meta_description_en" id="meta_description_en" rows="3"
                    class="form-control @error('meta_description_en') is-invalid @enderror">{{$category->getTranslation('meta_description','en')}}</textarea>
                @error('meta_description_en')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- meta_keywords --}}
            <div class="col-md-12 mb-3">
                <label for="meta_keywords" class="form-label">{{ __('messages.meta_keywords') }}</label>
                <span class="text-danger">{{ __('messages.put comma between keywords') }}</span>
                <input type="text" name="meta_keywords" id="meta_keywords" value ="{{$category->meta_keywords}}"
                    class="form-control @error('meta_keywords') is-invalid @enderror"
                    placeholder="{{ __('messages.put comma between keywords') }}">
                @error('meta_keywords')
                    <div class="alert alert-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            {{-- save --}}
            <div class="col-12">
                <button type="submit" class="btn btn-primary mb-1">{{ __('messages.save') }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
