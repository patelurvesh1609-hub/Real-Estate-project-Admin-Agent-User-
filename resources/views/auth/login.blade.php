@extends('layouts.auth', ['title' => 'Login - Real Estate'])

@section('content')

<h2>Login</h2>
<p>Enter your email and password to continue.</p>

@if(session('error'))
<div class="alert">{{ session('error') }}</div>
@endif

@if ($errors->any())
<div class="errors">
@foreach ($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<form method="POST" action="{{ route('login.post') }}">
@csrf

<div class="field">
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
</div>

<div class="field">
    <label>Password</label>
    <input type="password" name="password" required>
</div>



<button class="btn">Login</button>

<div class="link">
    Don’t have an account? <a href="{{ route('register') }}">Register</a>
</div>

</form>
@endsection
