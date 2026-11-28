<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Students</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>Students</h1>
<a href="{{ route('students.create') }}">Add student</a>
<table><thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead><tbody>
@forelse ($students as $student)
<tr><td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td><td>{{ $student->email }}</td><td><a href="{{ route('students.edit', $student) }}">Edit</a> <form action="{{ route('students.destroy', $student) }}" method="post">@csrf @method('DELETE')<button>Delete</button></form></td></tr>
@empty<tr><td colspan="3">No students yet.</td></tr>@endforelse
</tbody></table>
</main></body></html>
