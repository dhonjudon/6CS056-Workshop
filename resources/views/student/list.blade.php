@extends('layouts.app')
@section('title', 'Students')
@section('content')
<header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Students</h1>
        <p class="mt-1 text-slate-600">Search student records by name, email or phone.</p>
    </div>
    <a class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors bg-blue-700 text-white hover:bg-blue-800" href="{{ route('students.create') }}">Add student</a>
</header>
<div class="min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm" id="directory" data-kind="student" data-url="{{ route('students.data') }}">
    <div class="p-4 sm:p-6">
    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="student-search">Search students</label>
    <input class="block w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-950 focus:border-blue-600 focus:ring-2 focus:ring-blue-200 focus:outline-none max-w-lg" id="student-search" type="search" placeholder="Search by name, email or phone">
    <p class="mt-1 text-sm text-slate-600" role="status"></p>
    </div>
    <div class="overflow-x-auto" tabindex="0" aria-label="Scrollable results" role="region">
    <table class="w-full min-w-[720px] text-left text-sm whitespace-nowrap [&_th]:px-4 [&_th]:py-3 [&_td]:px-4 [&_td]:py-3 [&_td:nth-child(2)]:font-semibold">
        <thead class="border-y border-slate-200 bg-slate-100 text-slate-600"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100 [&_tr:hover]:bg-blue-50" id="student-table-body">
        </tbody>
    </table>
    </div>
    <template>
        <tr>
            <td></td><td></td><td></td><td></td>
            <td>
                <a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('students.show', '__id__') }}">View</a>
                <a class="font-semibold text-blue-700 hover:underline inline-block rounded-lg px-3 py-2 hover:bg-blue-100" href="{{ route('students.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('students.destroy', '__id__')" />
            </td>
        </tr>
    </template>
    <div class="flex flex-wrap items-center justify-center gap-3 border-t border-slate-200 p-4 text-sm sm:justify-end" id="student-pagination">
        <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50" id="student-previous" type="button" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50" id="student-next" type="button" disabled>Next</button>
    </div>
</div>
<script defer src="{{ asset('js/directory.js') }}"></script>
@endsection
