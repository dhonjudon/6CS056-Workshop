@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>Add course</h1>
<form method="post" action="{{ route('courses.store') }}">
@csrf
@include('course._form')
<button>Save course</button>
</form>
<a href="{{ route('courses.index') }}">Back to courses</a>
@endsection
