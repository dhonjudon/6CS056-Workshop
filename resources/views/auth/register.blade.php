@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an Account</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name"
               value="{{ old('name') }}" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input type="password" id="password"
               name="password" minlength="8" required>

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation"
               name="password_confirmation" required>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
@endsection
