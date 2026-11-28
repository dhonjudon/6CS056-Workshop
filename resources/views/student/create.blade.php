<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Students</title></head>
<body>
<nav><a href="/">Training Institute</a></nav>
<main>
@if (session('success'))<p role="status">{{ session('success') }}</p>@endif
@if ($errors->any())
<ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
<h1>Add student</h1>
<form method="post" action="{{ route('students.store') }}">
@csrf
<div><label for="name">Name</label> <input id="name" name="name" type="text" value="{{ old('name', null) }}"></div>
<div><label for="email">Email</label> <input id="email" name="email" type="email" value="{{ old('email', null) }}"></div>
<div><label for="phone">Phone</label> <input id="phone" name="phone" type="tel" value="{{ old('phone', null) }}"></div>
<div><label for="address">Address</label> <textarea id="address" name="address">{{ old('address', null) }}</textarea></div>
<div><label for="date_of_birth">Date of birth</label> <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', null) }}"></div>
<button>Save student</button>
</form>
<a href="{{ route('students.index') }}">Back to students</a>
</main></body></html>
