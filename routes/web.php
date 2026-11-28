<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::view('/', 'welcome');

Route::get('/students', function () {
    return view('student.list', ['students' => Student::all()]);
})->name('students.index');

Route::get('/students/create', function () {
    return view('student.create');
})->name('students.create');

Route::get('/students/{student}', function (Student $student) {
    return view('student.detail', compact('student'));
})->name('students.show');

Route::get('/students/{student}/edit', function (Student $student) {
    return view('student.edit', compact('student'));
})->name('students.edit');

Route::post('/students', function (Request $request) {
    Student::create($request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]));
    return redirect()->route('students.index')->with('success', 'Student created.');
})->name('students.store');

Route::put('/students/{student}', function (Request $request, Student $student) {
    $student->update($request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]));
    return redirect()->route('students.show', $student)->with('success', 'Student updated.');
})->name('students.update');

Route::delete('/students/{student}', function (Student $student) {
    $student->delete();
    return redirect()->route('students.index')->with('success', 'Student deleted.');
})->name('students.destroy');

Route::get('/courses', function () {
    return view('course.list', ['courses' => Course::all()]);
})->name('courses.index');

Route::get('/courses/create', function () {
    return view('course.create');
})->name('courses.create');

Route::get('/courses/{course}', function (Course $course) {
    return view('course.detail', compact('course'));
})->name('courses.show');

Route::get('/courses/{course}/edit', function (Course $course) {
    return view('course.edit', compact('course'));
})->name('courses.edit');

Route::post('/courses', function (Request $request) {
    Course::create($request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:9999999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'boolean',
        ]));
    return redirect()->route('courses.index')->with('success', 'Course created.');
})->name('courses.store');

Route::put('/courses/{course}', function (Request $request, Course $course) {
    $course->update($request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:9999999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'boolean',
        ]));
    return redirect()->route('courses.show', $course)->with('success', 'Course updated.');
})->name('courses.update');

Route::delete('/courses/{course}', function (Course $course) {
    $course->delete();
    return redirect()->route('courses.index')->with('success', 'Course deleted.');
})->name('courses.destroy');
