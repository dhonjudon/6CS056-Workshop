@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>Courses</h1>
<a href="{{ route('courses.create') }}">Add course</a>
<table><thead><tr><th>Name</th><th>Difficulty</th><th>Actions</th></tr></thead><tbody>
@forelse ($courses as $course)
<tr><td><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td><td>{{ $course->difficulty }}</td><td><a href="{{ route('courses.edit', $course) }}">Edit</a> <x-delete-form :action="route('courses.destroy', $course)" /></td></tr>
@empty<tr><td colspan="3">No courses yet.</td></tr>@endforelse
</tbody></table>
@endsection
