
<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">
                View and manage training courses.
            </p>
        </div>

    <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer transition">
        Create Course
    </a>
    </div>

    <div class="mb-6 w-full sm:max-w-md">

        <label for="course-search" class="block mb-2 text-sm font-medium text-gray-700">Search Courses</label>

        <input
            type="search"
            id="course-search"
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            placeholder="Search by course name..."
        >
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
    <table class="w-full min-w-[900px] text-left text-sm [&_form]:inline-block">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Course Name</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Course Code</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results" class="divide-y divide-gray-200 [&>tr:hover]:bg-gray-50">
            @forelse($courses as $course)
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->id }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->course_name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->course_code }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ number_format((float) $course->fee, 2) }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                        <a href="{{ route('courses.show', $course) }}" class="inline-block mr-3 font-medium text-blue-600 hover:underline">View</a>

                        <a href="{{ route('courses.edit', $course) }}" class="inline-block mr-3 font-medium text-amber-600 hover:underline">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const controller = courseController;

            const params = new URLSearchParams({
                search: search
            });

            try {

                const response = await fetch(
                    "{{ route('courses.search') }}?" + params.toString(),
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(`HTTP error: ${response.status}`);
                }

                const courses = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML =
                    courses.map(buildTableRow).join('');

            } catch (error) {

                if (error.name === 'AbortError' ||
                    controller.signal.aborted) {
                    return;
                }

                console.error('Course search failed:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Debounced search
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildTableRow(course) {

            const csrfToken = @json(csrf_token());

            const id = encodeURIComponent(course.id);

            return `
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.course_name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.course_code)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${Number(course.fee).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${Number(course.is_active) ? 'Yes' : 'No'}</td>

                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                        <a href="/courses/${id}" class="inline-block mr-3 font-medium text-blue-600 hover:underline">View</a>

                        <a href="/courses/${id}/edit" class="inline-block mr-3 font-medium text-amber-600 hover:underline">Edit</a>

                        <form action="/courses/${id}"
                              method="POST"
                              class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="inline-flex items-center justify-center bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 cursor-pointer transition">Delete</button>

                        </form>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
