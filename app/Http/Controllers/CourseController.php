<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = auth()->user()->courses;
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

public function search(Request $request)
{
    $search = $request->input('search');

    if (auth()->user()->role === 'admin') {
        $query = Course::query();
    } else {
        $query = auth()->user()->courses();
    }

    $courses = $query
        ->where('name', 'like', '%' . $search . '%')
        ->get();

    return response()->json($courses);
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->courses()->create($validated);

        return redirect('/courses')->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->checkOwnership($course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:255'],
        ]);

        $course->update($validated);

        return redirect('/courses')->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        $this->checkOwnership($course);

        $course->delete();

        return redirect('/courses')->with('success', 'Course deleted successfully!');
    }

    private function checkOwnership(Course $course)
{
    \Illuminate\Support\Facades\Gate::authorize('manage-course', $course);
}
    }

