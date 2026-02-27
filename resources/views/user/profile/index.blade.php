@extends('layouts.user')
@section('title','Profile')
@section('pageTitle','Profile')

@section('content')
<div class="card" style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">

  {{-- Profile Update --}}
  <div class="card">
    <h3 style="margin-top:0;">Update Profile</h3>

    <form method="POST" action="{{ route('user.profile.update') }}">
      @csrf

      <div class="form-group">
        <label>Name</label>
        <input class="input" type="text" name="name" value="{{ old('name',$user->name) }}">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group" style="margin-top:10px;">
        <label>Email</label>
        <input class="input" type="email" name="email" value="{{ old('email',$user->email) }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <button class="btn btn-primary" style="margin-top:12px;">Save</button>
    </form>
  </div>

  {{-- Password Update --}}
  <div class="card">
    <h3 style="margin-top:0;">Change Password</h3>

    <form method="POST" action="{{ route('user.password.update') }}">
      @csrf

      <div class="form-group">
        <label>Current Password</label>
        <input class="input" type="password" name="current_password">
        @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group" style="margin-top:10px;">
        <label>New Password</label>
        <input class="input" type="password" name="password">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group" style="margin-top:10px;">
        <label>Confirm Password</label>
        <input class="input" type="password" name="password_confirmation">
      </div>

      <button class="btn btn-primary" style="margin-top:12px;">Update Password</button>
    </form>
  </div>

</div>
@endsection