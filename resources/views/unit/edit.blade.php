@extends('layouts.app')
@section('title', 'Edit Unit')
@section('menu-open', 'menu-open')
@section('unit', 'active')
@section('content')
<div class="card-header">
    <h3 class="card-title">Edit Unit</h3>
</div>
    <div class="card" style="width: 97%; margin-left: 20px; margin-top: 10px;">
        <div class="card-body">
            <form action="{{ route('unit.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $unit->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="note" class="form-label">Note</label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note">{{ old('note', $unit->note) }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="active" class="form-label">Active</label>
                            <select class="form-control @error('active') is-invalid @enderror" id="active" name="active">
                                <option value="1" {{ old('active', $unit->active) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('active', $unit->active) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('unit.index') }}" type="button" class="btn btn-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
