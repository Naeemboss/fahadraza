
@extends('layouts.app') {{-- optional layout --}}

@section('content')
<div class="container">
    <h1>Welcome to the Dashboard</h1>
    <a href="{{ route('post') }}" class="btn btn-primary">Go to Posts</a>
    <a href="{{ route('profile') }}" class="btn btn-secondary">View Profile</a>
</div>
@endsection
