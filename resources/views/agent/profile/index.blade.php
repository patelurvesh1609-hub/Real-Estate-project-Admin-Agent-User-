@extends('agent.layout')

@section('title','My Profile')
@section('page_title','Profile')
@section('page_subtitle','Update your account settings')

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="alert success">
        <strong>{{ session('success') }}</strong>
    </div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
    <div class="alert danger">
        <strong>{{ session('error') }}</strong>
    </div>
@endif

@if($errors->any())
    <div class="alert danger">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="grid">

    {{-- ================= PROFILE INFO ================= --}}
    <div class="card form-card">
        <h3>Profile Information</h3>
        <p class="sub">Update your name, email and phone.</p>

        <form method="POST" action="{{ route('agent.profile.update') }}">
            @csrf

            <div class="form-grid">

                <div class="field">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required>
                    @error('name')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required>
                    @error('email')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ✅ PHONE FIELD --}}
                <div class="field">
                    <label>Phone</label>
                    <input type="text"
                           name="phone"
                           placeholder="+91XXXXXXXXXX"
                           value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field full" style="display:flex;gap:10px;align-items:center;margin-top:6px;">
                    <button class="btn btn-primary" type="submit">
                        Update Profile
                    </button>
                </div>

            </div>
        </form>
    </div>


    {{-- ================= CHANGE PASSWORD ================= --}}
    <div class="card form-card">
        <h3>Change Password</h3>
        <p class="sub">Use a strong new password.</p>

        <form method="POST" action="{{ route('agent.profile.password') }}">
            @csrf

            <div class="form-grid">

                <div class="field">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                    @error('current_password')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                    @error('new_password')
                        <p class="help" style="color:#ffb4b4;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label>Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" required>
                </div>

                <div class="field full" style="display:flex;gap:10px;align-items:center;margin-top:6px;">
                    <button class="btn btn-primary">
                        Change Password
                    </button>
                </div>

            </div>
        </form>
    </div>

</div>

@endsection