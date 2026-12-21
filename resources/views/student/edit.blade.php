@extends('layouts.app')
@section('title', 'Students')
@section('content')
<section class="w-full rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8 mx-auto max-w-3xl">
<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl mb-6 break-words">Edit student</h1>
<form class="space-y-5" method="post" action="{{ route('students.update', $student) }}">
@csrf
@method('PUT')
@include('student._form')
<button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800 w-full sm:w-auto">Save student</button>
</form>

<a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 mt-3 w-full sm:w-auto" href="{{ route('students.index') }}">Back to students</a>
</section>
@endsection
