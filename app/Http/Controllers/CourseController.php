<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::latest()->get();
        } else {
            $courses = $request->user()->courses()->latest()->get();
        }

        return view('course.list', [
            'courses' => $courses
        ]);
    }

    // Workshop 5: Course Search
    public function search(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim($request->input('search') ?? '');

        $user = $request->user();

        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
        }

        if ($search !== '') {
            $query->where('course_name', 'LIKE', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->course_name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course
        ]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course
        ]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update(
            $request->validate($this->rules($course))
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(?Course $course = null): array
    {
        $uniqueCode = Rule::unique('courses', 'course_code');

        if ($course) {
            $uniqueCode->ignore($course->id);
        }

        return [
            'course_name' => 'required|string|max:255',

            'course_code' => [
                'required',
                'string',
                'max:255',
                $uniqueCode
            ],

            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',

            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard'])
            ],

            'is_active' => 'required|boolean',
        ];
    }
}
