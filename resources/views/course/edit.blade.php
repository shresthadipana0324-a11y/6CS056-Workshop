<x-layouts.app title="Edit Course">

    <div class="w-full max-w-2xl mx-auto bg-white border
                border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Course
        </h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <button type="submit"
                        class="inline-flex items-center justify-center
                               bg-blue-600 text-white px-4 py-2 rounded-md
                               hover:bg-blue-700 cursor-pointer transition">
                    Update Course
                </button>

                <a href="{{ route('courses.show', $course) }}"
                   class="inline-flex items-center justify-center
                          bg-gray-100 text-gray-700 px-4 py-2 rounded-md
                          hover:bg-gray-200 transition">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>