@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>{{ $student->name }}</h1>
<dl>
<dt>email</dt><dd>{{ $student->email }}</dd>
<dt>phone</dt><dd>{{ $student->phone }}</dd>
<dt>address</dt><dd>{{ $student->address }}</dd>
<dt>date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') }}</dd>
<dt>Age</dt><dd>{{ $student->age }}</dd>
</dl>
<a href="{{ route('students.edit', $student) }}">Edit student</a> <x-delete-form :action="route('students.destroy', $student)" />
<a href="{{ route('students.index') }}">Back to students</a>
@endsection
