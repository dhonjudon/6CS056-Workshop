@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Courses</h1>
        <p class="mt-1 text-slate-600">Find a course and review its duration, fee and difficulty.</p>
    </div>
    <a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800" href="{{ route('courses.create') }}">Add course</a>
</header>
<div class="min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm" id="directory" data-kind="course" data-url="{{ route('courses.search') }}">
    <div class="p-4 sm:p-6">
    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="course-search">Search courses</label>
    <input class="block w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-950 focus:border-blue-600 focus:ring-2 focus:ring-blue-200 focus:outline-none max-w-lg" id="course-search" type="search" placeholder="Search by course name">
    <p class="mt-1 text-sm text-slate-600" role="status"></p>
    </div>
    <div class="overflow-x-auto" tabindex="0" aria-label="Scrollable results" role="region">
    <table class="w-full min-w-[720px] text-left text-sm whitespace-nowrap [&_th]:px-4 [&_th]:py-3 [&_td]:px-4 [&_td]:py-3 [&_td:nth-child(2)]:font-semibold">
        <thead class="border-y border-slate-200 bg-slate-100 text-slate-600"><tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100 [&_tr:hover]:bg-blue-50" id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }}</td>
                    <td>Rs. {{ number_format($course->fee, 2, '.', '') }}</td><td>{{ $course->difficulty }}</td>
                    <td><a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" /></td>
                </tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <template>
        <tr>
            <td></td><td></td><td></td><td></td><td></td>
            <td>
                <a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('courses.show', '__id__') }}">View</a>
                <a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('courses.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('courses.destroy', '__id__')" />
            </td>
        </tr>
    </template>
</div>
<script defer src="{{ asset('js/directory.js') }}"></script>
@endsection
