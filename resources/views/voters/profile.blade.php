@extends('voters.layout')

@section('content')
<div class="container mt-4">
    <h2>My Profile</h2>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Joined On:</strong> {{ $user->created_at->format('d M Y') }}</p>

            <a href="/voters/my-profile/edit" class="btn btn-primary mt-3">Edit Profile</a>
        </div>
    </div>
</div>
@endsection
