@extends('layouts.user')

@section('title','Dashboard')
@section('pageTitle','User Dashboard')

@section('content')

<div class="grid">

    <div class="card stat">
        <div>
            <h3>Total Properties</h3>
            <div class="num">{{ $totalProperties }}</div>
        </div>
        <span class="badge success">Active</span>
    </div>

    <div class="card stat">
        <div>
            <h3>Account Status</h3>
            <div class="num">User</div>
        </div>
        <span class="badge">Normal</span>
    </div>

</div>

@endsection