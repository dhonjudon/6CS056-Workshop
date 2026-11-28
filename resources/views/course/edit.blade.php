<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Courses</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>Edit course</h1>
<form method="post" action="{{ route('courses.update', $course) }}">
@csrf
@method('PUT')
<div><label for="name">Name</label> <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}"></div>
<div><label for="description">Description</label> <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea></div>
<div><label for="duration">Duration (weeks)</label> <input id="duration" name="duration" type="number" value="{{ old('duration', $course->duration) }}" min="1"></div>
<div><label for="fee">Fee</label> <input id="fee" name="fee" type="number" value="{{ old('fee', $course->fee) }}" min="0" step="0.01"></div>
<label for="difficulty">Difficulty</label><select id="difficulty" name="difficulty">@foreach (['Easy','Medium','Hard'] as $level)<option @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select>
<input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Active</label>
<button>Save course</button>
</form>
<a href="{{ route('courses.index') }}">Back to courses</a>
</main></body></html>
