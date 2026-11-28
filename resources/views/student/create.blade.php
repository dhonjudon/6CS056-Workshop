@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Add student</h1>
<form method="post" action="{{ route('students.store') }}">
@csrf
@include('student._form')
<button>Save student</button>
</form>
<a href="{{ route('students.index') }}">Back to students</a>
@endsection
