@extends('layouts.admin', ['title'=>'Change Password','pageTitle'=>'Change Password'])

@section('content')

@if ($errors->any())
    <div style="padding:12px;border:1px solid #fecaca;background:#fff1f2;border-radius:12px;margin-bottom:12px;">
        @foreach($errors->all() as $e)
            <div style="color:#991b1b;font-weight:800;">{{ $e }}</div>
        @endforeach
    </div>
@endif

@if(session('success'))
    <div style="padding:12px;border:1px solid #bbf7d0;background:#f0fdf4;border-radius:12px;margin-bottom:12px;">
        <b style="color:#166534;">{{ session('success') }}</b>
    </div>
@endif

@if(session('error'))
    <div style="padding:12px;border:1px solid #fecaca;background:#fff1f2;border-radius:12px;margin-bottom:12px;">
        <b style="color:#991b1b;">{{ session('error') }}</b>
    </div>
@endif

<div style="background:#fff;padding:20px;border-radius:16px;border:1px solid #e2e8f0;">
    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf

        <label style="font-weight:800;">Current Password</label>
        <input type="password" name="current_password"
               style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:12px;margin:8px 0 14px;" required>

        <label style="font-weight:800;">New Password</label>
        <input type="password" name="password"
               style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:12px;margin:8px 0 14px;" required>

        <label style="font-weight:800;">Confirm Password</label>
        <input type="password" name="password_confirmation"
               style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:12px;margin:8px 0 18px;" required>

        <button type="submit"
                style="padding:12px 18px;border-radius:12px;background:#0f172a;color:#fff;font-weight:900;border:none;">
            Change Password
        </button>
    </form>
</div>

@endsection