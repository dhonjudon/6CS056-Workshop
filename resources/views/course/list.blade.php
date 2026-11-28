<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Courses</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>Courses</h1>
<a href="{{ route('courses.create') }}">Add course</a>
<table><thead><tr><th>Name</th><th>Difficulty</th><th>Actions</th></tr></thead><tbody>
@forelse ($courses as $course)
<tr><td><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td><td>{{ $course->difficulty }}</td><td><a href="{{ route('courses.edit', $course) }}">Edit</a> <form action="{{ route('courses.destroy', $course) }}" method="post">@csrf @method('DELETE')<button>Delete</button></form></td></tr>
@empty<tr><td colspan="3">No courses yet.</td></tr>@endforelse
</tbody></table>
</main></body></html>
