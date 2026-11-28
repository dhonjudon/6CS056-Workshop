@extends('layouts.app')
@section('title', 'Training Institute')
@section('content')
<h1>Training Institute</h1>
<p><a href="{{ route('students.index') }}">Manage students</a></p>
<p><a href="{{ route('courses.index') }}">Manage courses</a></p>
@endsection
