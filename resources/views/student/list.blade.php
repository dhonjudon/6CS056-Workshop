@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Students</h1>
<a href="{{ route('students.create') }}">Add student</a>
<table><thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead><tbody>
@forelse ($students as $student)
<tr><td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td><td>{{ $student->email }}</td><td><a href="{{ route('students.edit', $student) }}">Edit</a> <x-delete-form :action="route('students.destroy', $student)" /></td></tr>
@empty<tr><td colspan="3">No students yet.</td></tr>@endforelse
</tbody></table>
@endsection
