@extends('layouts.app')

@section('title', 'Edit Category')
@section('category-open', 'menu-open')
@section('category-expanded', 'true')
@section('category-show', 'show')
@section('categories', 'active')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"></h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="card" style="width: 97%; margin-left: 20px;">
            <div class="card-header">
                <h3 class="card-title">{{ __('Update_Category') }}</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('category.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="code" class="form-label">{{ __('code') }}</label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $category->code) }}" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="active" class="form-label">{{ __('Active') }}</label>
                                <select class="form-control @error('active') is-invalid @enderror" id="active" name="active">
                                    <option value="1" {{ old('active', $category->active) == 1 ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ old('active', $category->active) == 0 ? 'selected' : '' }}>No</option>
                                </select>
                                @error('active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('category.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
