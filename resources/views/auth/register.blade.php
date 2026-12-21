@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="w-full rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8 mx-auto my-auto max-w-md">
    <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl mb-6">Create an Account</h1>


    <form class="space-y-5" method="POST" action="{{ route('register') }}">
        @csrf

        <x-form-input name="name" type="text" label="Full Name" required />

        <x-form-input name="email" type="email" label="Email Address" required />

        <x-form-input name="password" type="password" label="Password" minlength="8" required />

        <x-form-input name="password_confirmation" type="password" label="Confirm Password" required />

        <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800 w-full" type="submit">Register</button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        Already have an account?
        <a class="font-semibold text-blue-700 hover:underline" href="{{ route('login') }}">Login here</a>
    </p>
</section>
@endsection
