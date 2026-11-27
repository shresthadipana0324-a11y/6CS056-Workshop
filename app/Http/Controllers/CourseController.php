<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        return view('course.list', [
            'courses' => Course::all()
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $course = Course::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->course_name} created successfully!");
    }

    public function show(Course $course)
    {
        return view('course.detail', [
            'course' => $course
        ]);
    }

    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $course->update(
            $request->validate($this->rules($course))
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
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