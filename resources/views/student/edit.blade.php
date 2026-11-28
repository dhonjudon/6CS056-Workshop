@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Edit student</h1>
<form method="post" action="{{ route('students.update', $student) }}">
@csrf
@method('PUT')
@include('student._form')
<button>Save student</button>
</form>
<a href="{{ route('students.index') }}">Back to students</a>
@endsection
