<x-layouts.app title="Student Details">

    <div class="w-full max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Student Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <dt class="text-sm text-gray-500">Student ID</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $student->id }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $student->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 font-semibold text-gray-900 break-all">
                        {{ $student->email }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $student->phone }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                    </dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 text-gray-900 break-words">
                        {{ $student->address }}
                    </dd>
                </div>

            </dl>

            <div class="flex flex-col sm:flex-row gap-3 mt-6 pt-6 border-t border-gray-200">

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex justify-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="inline-flex justify-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
