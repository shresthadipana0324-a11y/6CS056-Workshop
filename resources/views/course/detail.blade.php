<x-layouts.app title="Course Details">

    <div class="w-full max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Course Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $course->id }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Course Name</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $course->course_name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Course Code</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $course->course_code }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ number_format((float) $course->fee, 2) }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-2">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 text-gray-900 break-words">
                        {{ $course->description }}
                    </dd>
                </div>

            </dl>

            <div class="flex flex-col sm:flex-row gap-3 mt-6 pt-6 border-t border-gray-200">

                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex justify-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="inline-flex justify-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
