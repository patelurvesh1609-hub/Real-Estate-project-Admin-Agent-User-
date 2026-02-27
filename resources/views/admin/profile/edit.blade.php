@extends('layouts.admin', [
    'title' => 'My Profile - Admin',
    'pageTitle' => 'Profile'
])

@section('content')

{{-- SUCCESS --}}
@if(session('success'))
    <div class="alert success">
        <strong>{{ session('success') }}</strong>
    </div>
@endif

{{-- ERRORS --}}
@if(session('error'))
    <div class="alert danger">
        <strong>{{ session('error') }}</strong>
    </div>
@endif

@if($errors->any())
    <div class="alert danger">
        <div style="font-weight:800;margin-bottom:6px;">Please fix the following:</div>
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid">

    {{-- Profile Information --}}
    <div class="card form-card">
        <h3>Profile Information</h3>
        <p class="sub">Update your name, email and phone.</p>

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ✅ PHONE FIELD ADDED --}}
                <div class="field">
                    <label for="phone">Phone</label>
                    <input id="phone" type="text" name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="+91XXXXXXXXXX">
                    @error('phone')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field full" style="display:flex;gap:10px;align-items:center;margin-top:6px;">
                    <button class="btn btn-primary" type="submit">Update Profile</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="card form-card">
        <h3>Change Password</h3>
        <p class="sub">Use a strong new password.</p>

        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="current_password">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required>
                    @error('current_password')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="new_password">New Password</label>
                    <input id="new_password" type="password" name="new_password" required>
                    @error('new_password')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input id="new_password_confirmation" type="password" name="new_password_confirmation" required>
                </div>

                <div class="field full" style="display:flex;gap:10px;align-items:center;margin-top:6px;">
                    <button class="btn btn-primary" type="submit">Change Password</button>
                </div>
            </div>
        </form>
    </div>

</div>

@endsection