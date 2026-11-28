<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Courses</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>{{ $course->name }}</h1>
<dl>
<dt>description</dt><dd>{{ $course->description }}</dd>
<dt>duration</dt><dd>{{ $course->duration }}</dd>
<dt>fee</dt><dd>{{ $course->fee }}</dd>
<dt>difficulty</dt><dd>{{ $course->difficulty }}</dd>
<dt>is active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
</dl>
<a href="{{ route('courses.edit', $course) }}">Edit course</a> <form action="{{ route('courses.destroy', $course) }}" method="post">@csrf @method('DELETE')<button>Delete</button></form>
<a href="{{ route('courses.index') }}">Back to courses</a>
</main></body></html>
