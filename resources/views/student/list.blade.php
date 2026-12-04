
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group" style="margin-top: 20px; margin-bottom: 20px;">

        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 15px;">

        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button type="button" id="student-next" disabled>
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
                        <td colspan="5">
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                const id = encodeURIComponent(student.id);

                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <a href="${baseUrl}/${id}">
                                View
                            </a>

                            <a href="${baseUrl}/${id}/edit">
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

                                <button type="submit" class="btn">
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
