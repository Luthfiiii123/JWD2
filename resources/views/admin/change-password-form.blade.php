@extends('adminlte::page')

@section('title', 'Change Password')

@section('content_header')
    <h1>Change Password</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@error('current_password')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<section id="update-password">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="current_password">Current Password</label>
            <input id="current_password" type="password" name="current_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password">New Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</section>
@stop
