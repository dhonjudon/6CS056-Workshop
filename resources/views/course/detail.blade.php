@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>{{ $course->name }}</h1>
<dl>
<dt>description</dt><dd>{{ $course->description }}</dd>
<dt>duration</dt><dd>{{ $course->duration }}</dd>
<dt>fee</dt><dd>{{ $course->fee }}</dd>
<dt>difficulty</dt><dd>{{ $course->difficulty }}</dd>
<dt>is active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
</dl>
<a href="{{ route('courses.edit', $course) }}">Edit course</a> <x-delete-form :action="route('courses.destroy', $course)" />
<a href="{{ route('courses.index') }}">Back to courses</a>
@endsection
