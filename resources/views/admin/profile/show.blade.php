@extends('layouts.admin')

@section('page-title', 'User Profile')
@section('page-subtitle', 'Update your account details and password')

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card p-4 h-100">
            <div class="text-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=7c3aed&color=fff&size=120" alt="avatar" class="rounded-circle mb-3" style="width:120px;height:120px;">
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge bg-primary">{{ $user->roles->pluck('name')->first() ?? 'User' }}</span>
            </div>

            <hr class="my-4">

            <div class="small text-muted">
                Signed in as <strong>{{ $user->email }}</strong>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="mb-4">Edit Profile</h5>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    <div class="form-text">Leave blank to keep your current password.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Save Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
