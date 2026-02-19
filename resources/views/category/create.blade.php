@extends('layouts.app')
@section('title', 'Create Category')
@section('menu-open', 'menu-open')
@section('category', 'active')
@section('content')
<div class="card-header">
    <h3 class="card-title">{{ __('Create_Category') }}</h3>
</div>
    <div class="card" style="width: 97%; margin-left: 20px; margin-top: 10px;">
        <div class="card-body">
            <form action="{{ route('category.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="code" class="form-label">{{ __('code') }}</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="active" class="form-label">{{ __('Active') }}</label>
                            <select class="form-control @error('active') is-invalid @enderror" id="active" name="active">
                                <option value="1" {{ old('active', 1) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('active', 1) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                <a href="{{ route('category.index') }}" type="button" class="btn btn-danger">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
