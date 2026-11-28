<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Students</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>{{ $student->name }}</h1>
<dl>
<dt>email</dt><dd>{{ $student->email }}</dd>
<dt>phone</dt><dd>{{ $student->phone }}</dd>
<dt>address</dt><dd>{{ $student->address }}</dd>
<dt>date of birth</dt><dd>{{ $student->date_of_birth }}</dd>
</dl>
<a href="{{ route('students.edit', $student) }}">Edit student</a> <form action="{{ route('students.destroy', $student) }}" method="post">@csrf @method('DELETE')<button>Delete</button></form>
<a href="{{ route('students.index') }}">Back to students</a>
</main></body></html>
