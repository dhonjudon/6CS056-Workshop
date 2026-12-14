@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Students</h1>
<a href="{{ route('students.create') }}">Add student</a>
<div id="directory" data-kind="student" data-url="{{ route('students.data') }}">
    <label for="student-search">Search students</label>
    <input id="student-search" type="search" placeholder="Search by name, email or phone">
    <p role="status"></p>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="student-table-body">
        </tbody>
    </table>
    <template>
        <tr>
            <td></td><td></td><td></td><td></td>
            <td>
                <a href="{{ route('students.show', '__id__') }}">View</a>
                <a href="{{ route('students.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('students.destroy', '__id__')" />
            </td>
        </tr>
    </template>
    <div id="student-pagination">
        <button id="student-previous" type="button" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button id="student-next" type="button" disabled>Next</button>
    </div>
</div>
<script defer src="{{ asset('js/directory.js') }}"></script>
@endsection
