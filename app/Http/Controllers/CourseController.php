<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return view('course.list', ['courses' => ($request->user()->role === 'admin' ? Course::query() : $request->user()->courses())->latest()->get()]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function store(Request $request)
    {
        $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:9999999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'boolean',
        ];
    }
}
