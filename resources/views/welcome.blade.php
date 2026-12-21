@extends('layouts.app')
@section('title', 'Training Institute')
@section('content')
<section class="w-full rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8 my-auto max-w-3xl self-center">
<p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">Management system</p>
<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Training Institute</h1>
<div class="mt-6 flex flex-col gap-3 sm:flex-row">
<p><a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800 w-full" href="{{ route('students.index') }}">Manage students</a></p>
<p><a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800 w-full" href="{{ route('courses.index') }}">Manage courses</a></p>
</div>
</section>
@endsection
