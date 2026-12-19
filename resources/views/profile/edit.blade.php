@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
    <div class="profile-head">
        <span class="avatar-lg">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div>
            <h1>{{ $user->name }}</h1>
            <span class="chip">{{ ucfirst($user->role) }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('PUT')

        <h2>Account information</h2>
        <label>Name
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required @error('name') aria-invalid="true" @enderror>
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required @error('email') aria-invalid="true" @enderror>
        </label>
        <label>Role
            <input type="text" value="{{ ucfirst($user->role) }}" disabled>
        </label>

        <h2>Change password <small>(leave blank to keep the current one)</small></h2>
        <label>Current password
            <input type="password" name="current_password" autocomplete="current-password" @error('current_password') aria-invalid="true" @enderror>
        </label>
        <label>New password
            <input type="password" name="password" autocomplete="new-password" @error('password') aria-invalid="true" @enderror>
        </label>
        <label>Confirm new password
            <input type="password" name="password_confirmation" autocomplete="new-password">
        </label>

        <div class="form-actions">
            <button type="submit">Save changes</button>
            <a href="{{ route('books.index') }}" class="cancel-link">Cancel</a>
        </div>
    </form>
@endsection
