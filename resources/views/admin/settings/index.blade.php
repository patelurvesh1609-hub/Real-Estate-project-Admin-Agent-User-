@extends('layouts.admin', ['title'=>'General Settings','pageTitle'=>'General Settings'])

@section('content')

@if(session('success'))
<div class="s-success">{{ session('success') }}</div>
@endif

<div class="s-card">

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
@csrf

<label>Site Name</label>
<input class="s-input" name="site_name" value="{{ old('site_name',$setting->site_name) }}">

<label>Logo</label>
<input type="file" name="logo" class="s-input">

@if($setting->logo)
<img src="{{ asset('storage/'.$setting->logo) }}" class="s-logo">
@endif

<label>Email</label>
<input class="s-input" name="email" value="{{ old('email',$setting->email) }}">

<label>Phone</label>
<input class="s-input" name="phone" value="{{ old('phone',$setting->phone) }}">

<label>Address</label>
<textarea class="s-input" name="address">{{ old('address',$setting->address) }}</textarea>

<label>Footer Text</label>
<textarea class="s-input" name="footer_text">{{ old('footer_text',$setting->footer_text) }}</textarea>

<button class="s-btn">Save Settings</button>

</form>

</div>

@endsection