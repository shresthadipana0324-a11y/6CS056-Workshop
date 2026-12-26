
<x-layouts.app title="Students">

    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">
                View and manage student records.
            </p>
        </div>

    <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer transition">
        Create Student
    </a>
    </div>

    <div class="mb-6 w-full sm:max-w-md">

        <label for="student-search" class="block mb-2 text-sm font-medium text-gray-700">Search Students</label>

        <input
            type="search"
            id="student-search"
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            placeholder="Search students..."
        >
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
    <table class="w-full min-w-[750px] text-left text-sm [&_form]:inline-block">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body" class="divide-y divide-gray-200 [&>tr:hover]:bg-gray-50">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>
    </div>

    <div id="student-pagination" class="mt-6 flex flex-wrap items-center justify-center gap-3">

        <button type="button" id="student-previous" class="px-4 py-2 rounded-md border border-gray-300 bg-white text-sm font-medium text-gray-700 enabled:hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed transition" disabled>
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-600">
            Page 1
        </span>

        <button type="button" id="student-next" class="px-4 py-2 rounded-md border border-gray-300 bg-white text-sm font-medium text-gray-700 enabled:hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed transition" disabled>
            Next
        </button>

    </div>

    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Load students using Fetch
        async function loadStudents(page = 1) {

            const search = document
                .querySelector('#student-search').value;

            const tableBody = document
                .querySelector('#student-table-body');

            // Abort the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            const controller = studentController;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = @json(route('students.data'))
                + '?' + params.toString();

            document.querySelector('#student-previous').disabled = true;
            document.querySelector('#student-next').disabled = true;

            try {

                const response = await fetch(url, {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            Unable to load students.
                        </td>
                    </tr>
                `;

                document.querySelector('#student-page')
                    .textContent = 'Unable to load page';
            }
        }

        // Safely display student information
        function escapeHtml(value) {

            const div = document.createElement('div');

            div.textContent = value ?? '';

            return div.innerHTML;
        }

        // Convert student data into HTML rows
        function renderStudents(data) {

            let studentTableRows = '';

            const csrfToken = @json(csrf_token());

            const baseUrl = @json(route('students.index'));

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                const id = encodeURIComponent(student.id);

                studentTableRows += `
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>

                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                            <a href="${baseUrl}/${id}" class="inline-block mr-3 font-medium text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="${baseUrl}/${id}/edit" class="inline-block mr-3 font-medium text-amber-600 hover:underline">
                                Edit
                            </a>

                            <form
                                action="${baseUrl}/${id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit" class="inline-flex items-center justify-center bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 cursor-pointer transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(currentPage, lastPage) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;

            nextButton.disabled = currentPage === lastPage;

            pageLabel.textContent =
                `Page ${currentPage} of ${lastPage}`;
        }

        // Initial page load
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        // Next button
        document.querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }
            });

        // Previous button
        document.querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }
            });

        // Step 3.12: Debounced student search
        document.querySelector('#student-search')
            .addEventListener('input', function () {

                clearTimeout(studentSearchTimeout);

                if (studentController) {
                    studentController.abort();
                }

                document.querySelector('#student-previous').disabled = true;
                document.querySelector('#student-next').disabled = true;

                studentSearchTimeout = setTimeout(function () {

                    loadStudents(1);

                }, 300);
            });

    </script>

</x-layouts.app>
