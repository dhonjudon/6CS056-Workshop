@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>Edit course</h1>
<form method="post" action="{{ route('courses.update', $course) }}">
@csrf
@method('PUT')
@include('course._form')
<button>Save course</button>
</form>
<a href="{{ route('courses.index') }}">Back to courses</a>
@endsection
