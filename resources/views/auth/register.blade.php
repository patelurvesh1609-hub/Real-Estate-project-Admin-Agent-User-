@extends('layouts.auth', ['title' => 'Register - Real Estate'])

@section('content')

<h2>Register</h2>
<p>Create your Real Estate account.</p>

@if ($errors->any())
<div class="errors">
    @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form method="POST" action="{{ route('register.post') }}">
@csrf

<div class="field">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>
</div>

<div class="field">
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
</div>

{{-- ✅ PHONE NUMBER --}}
<div class="field">
    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91XXXXXXXXXX">
</div>

<div class="field">
    <label>Register As</label>
    <select name="role" required>
        <option value="user"  {{ old('role')=='user' ? 'selected' : '' }}>User</option>
        <option value="agent" {{ old('role')=='agent' ? 'selected' : '' }}>Agent</option>
    </select>
</div>

<div class="field">
    <label>Password</label>
    <input type="password" name="password" required>
</div>

<div class="field">
    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" required>
</div>

<button class="btn">Register</button>

<div class="link">
    Already have an account? <a href="{{ route('login') }}">Login</a>
</div>

</form>
@endsection