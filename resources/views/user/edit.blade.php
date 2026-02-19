@extends('layouts.app')

@section('title', __('Edit User'))
@section('menu-open', 'menu-open')
@section('user', 'active')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="card" style="width: 97%; margin: 20px;">
        <div class="card-body">
            <h1>{{ __('Edit User') }}</h1>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="user-form">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }} ({{ __('leave_blank') }})</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">{{ __('Back to List') }}</a>
            </form>
        </div>
    </div>

    @section('scripts')
        <script>
            $(document).ready(function() {
                $('.user-form').on('submit', function(e) {
                    e.preventDefault();
                    const form = $(this);
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __('Success') }}',
                                text: response.success,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '{{ route('users.index') }}';
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('Error') }}',
                                text: xhr.responseJSON.message || '{{ __('Error occurred') }}',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            });
        </script>
    @endsection
@endsection
