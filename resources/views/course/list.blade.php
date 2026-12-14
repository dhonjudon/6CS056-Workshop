@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>Courses</h1>
<a href="{{ route('courses.create') }}">Add course</a>
<div id="directory" data-kind="course" data-url="{{ route('courses.search') }}">
    <label for="course-search">Search courses</label>
    <input id="course-search" type="search" placeholder="Search by course name">
    <p role="status"></p>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Actions</th></tr></thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }}</td>
                    <td>Rs. {{ number_format($course->fee, 2, '.', '') }}</td><td>{{ $course->difficulty }}</td>
                    <td><a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" /></td>
                </tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <template>
        <tr>
            <td></td><td></td><td></td><td></td><td></td>
            <td>
                <a href="{{ route('courses.show', '__id__') }}">View</a>
                <a href="{{ route('courses.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('courses.destroy', '__id__')" />
            </td>
        </tr>
    </template>
</div>
<script defer src="{{ asset('js/directory.js') }}"></script>
@endsection
