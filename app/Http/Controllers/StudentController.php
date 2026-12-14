<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }

    public function data(Request $request)
    {
        $request->validate(['page' => 'sometimes|integer|min:1', 'search' => 'nullable|string']);
        $term = trim((string) $request->query('search'));
        $query = Student::query();
        if ($term !== '') {
            $pattern = '%' . $term . '%';
            $query->where('name', 'like', $pattern)
                ->orWhere('email', 'like', $pattern)
                ->orWhere('phone', 'like', $pattern);
        }

        $pageSize = 10;
        $lastPage = max(1, (int) ceil($query->count() / $pageSize));
        $page = min($request->integer('page', 1), $lastPage);
        $students = $query->orderBy('id')->skip(($page - 1) * $pageSize)
            ->take($pageSize)->get(['id', 'name', 'email', 'phone']);

        return response()->json(['students' => $students, 'current_page' => $page, 'last_page' => $lastPage]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    public function store(Request $request)
    {
        Student::create($request->validate($this->rules()));

        return redirect()->route('students.index')->with('success', 'Student created.');
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()->route('students.show', $student)->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
