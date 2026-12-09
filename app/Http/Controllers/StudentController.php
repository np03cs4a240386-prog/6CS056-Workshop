<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
public function index()
{
    return view('students.index');
}

public function data(Request $request)
{
    $search = $request->input('search', '');

    $perPage = 10;
    $page = max(1, (int) $request->input('page', 1));

    $query = Student::query();

    if ($search !== '') {
        $query->where('name', 'like', '%' . $search . '%');
    }

    $totalStudents = $query->count();

    $lastPage = max(1, (int) ceil($totalStudents / $perPage));

    $page = min($page, $lastPage);

    $students = $query
        ->orderBy('id')
        ->take($perPage)
        ->skip(($page - 1) * $perPage)
        ->get();

    return response()->json([
        'students' => $students,
        'current_page' => $page,
        'last_page' => $lastPage,
    ]);
}


    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('students.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        Student::create($validated);

        return redirect('/students')->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        $student->update($validated);

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
}