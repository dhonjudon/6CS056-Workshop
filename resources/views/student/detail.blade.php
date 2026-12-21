@extends('layouts.app')
@section('title', 'Students')
@section('content')
<section class="w-full rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8 mx-auto max-w-3xl">
<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl mb-6 break-words">{{ $student->name }}</h1>
<dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="min-w-0">
        <dt class="text-sm text-slate-500">Email</dt>
        <dd class="mt-1 font-semibold break-words text-slate-950">{{ $student->email }}</dd>
    </div>
    <div class="min-w-0">
        <dt class="text-sm text-slate-500">Phone</dt>
        <dd class="mt-1 font-semibold break-words text-slate-950">{{ $student->phone }}</dd>
    </div>
    <div class="min-w-0">
        <dt class="text-sm text-slate-500">Address</dt>
        <dd class="mt-1 font-semibold break-words text-slate-950">{{ $student->address }}</dd>
    </div>
    <div class="min-w-0">
        <dt class="text-sm text-slate-500">Date of birth</dt>
        <dd class="mt-1 font-semibold break-words text-slate-950">{{ $student->date_of_birth?->format('Y-m-d') }}</dd>
    </div>
    <div class="min-w-0">
        <dt class="text-sm text-slate-500">Age</dt>
        <dd class="mt-1 font-semibold break-words text-slate-950">{{ $student->age }}</dd>
    </div>
</dl>
<div class="mt-7 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
<a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800" href="{{ route('students.edit', $student) }}">Edit student</a> <x-delete-form :action="route('students.destroy', $student)" />
<a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100" href="{{ route('students.index') }}">Back to students</a>
</div>
</section>
@endsection
