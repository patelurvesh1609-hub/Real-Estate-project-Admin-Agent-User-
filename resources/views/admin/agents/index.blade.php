@extends('layouts.admin', ['title' => 'Agents - SmartEstate Portal', 'pageTitle' => 'Agents'])

@section('content')

<div class="card">
    <h2 style="margin-bottom:15px;">All Agents</h2>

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
            @forelse($agents as $key => $agent)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $agent->name }}</td>
                    <td>{{ $agent->email }}</td>
                    <td>{{ $agent->phone ?? 'N/A' }}</td>
                    <td>{{ $agent->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No agents found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection