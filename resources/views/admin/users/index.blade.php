@extends('layouts.admin', ['title' => 'Users - SmartEstate Portal', 'pageTitle' => 'Users'])

@section('content')

<div class="card">
    <h2 style="margin-bottom:15px;">All Users</h2>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Joined</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                    <td>{{ $user->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection