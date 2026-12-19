@extends('layouts.app')

@section('title', 'Students')
@section('section', 'Students')
@section('heading', 'Students')
@section('description', 'Manage student records.')

@section('actions')
    <a href="{{ route('students.create') }}"
       class="inline-flex items-center justify-center cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
        Add student
    </a>
@endsection

@section('content')
    <section class="border border-slate-200 bg-white">
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">All students</h2>
                <p class="mt-1 text-sm text-slate-500">Browse and manage student records.</p>
            </div>
            <span class="text-sm text-slate-500" id="student-record-count" aria-live="polite">Loading students...</span>
        </div>

        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <label for="student-search" class="mb-2 block text-sm font-medium text-slate-700">Search students</label>
            <input
                type="search"
                id="student-search"
                name="search"
                placeholder="Search by name, email or phone..."
                autocomplete="off"
                class="block w-full max-w-md rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"
            >
            <p class="mt-2 text-xs text-slate-500">Results update automatically as you type.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Email</th>
                        <th scope="col" class="px-4 py-3">Phone</th>
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-100">
                    {{-- Students are loaded using the Fetch API. --}}
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p id="student-page" class="text-sm text-slate-600" aria-live="polite">Page 1</p>
            <div class="flex items-center gap-2">
                <button type="button" id="student-previous" disabled
                        class="cursor-pointer rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
                    Previous
                </button>
                <button type="button" id="student-next" disabled
                        class="cursor-pointer rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
                    Next
                </button>
            </div>
        </div>

        <p id="student-error" class="border-t border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700 sm:px-6" role="alert" hidden></p>
    </section>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('#student-search');
    const tableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');
    const errorMessage = document.querySelector('#student-error');
    const recordCount = document.querySelector('#student-record-count');

    const showUrl = @json(route('students.show', ['student' => '__ID__']));
    const editUrl = @json(route('students.edit', ['student' => '__ID__']));
    const deleteUrl = @json(route('students.destroy', ['student' => '__ID__']));
    const csrfToken = @json(csrf_token());

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[character];
        });
    }

    function renderStudents(data) {
        let studentTableRows = '';
        if (data.students.length === 0) {
            studentTableRows = '<tr><td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">No students found.</td></tr>';
            tableBody.innerHTML = studentTableRows;
            recordCount.textContent = '0 records';
            return;
        }

        data.students.forEach(function (student) {
            const id = encodeURIComponent(student.id);
            studentTableRows += `
                <tr class="transition-colors hover:bg-slate-50">
                    <td class="px-5 py-4">
                        <span class="block font-medium text-slate-900">${escapeHtml(student.name)}</span>
                        <span class="mt-1 block text-xs text-slate-500">ID #${escapeHtml(student.id)}</span>
                    </td>
                    <td class="px-4 py-4 text-slate-600">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">${escapeHtml(student.phone)}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                            <a href="${showUrl.replace('__ID__', id)}" class="font-medium text-blue-700 hover:text-blue-900">View</a>
                            <a href="${editUrl.replace('__ID__', id)}" class="font-medium text-slate-600 hover:text-slate-900">Edit</a>
                            <form method="POST" action="${deleteUrl.replace('__ID__', id)}" onsubmit="return confirm('Delete this student?')" class="inline-flex">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>`;
        });
        tableBody.innerHTML = studentTableRows;
        recordCount.textContent = data.students.length + (data.students.length === 1 ? ' record on this page' : ' records on this page');
    }

    function updateStudentPagination(currentPage, lastPage) {
        previousButton.disabled = currentPage === 1;
        nextButton.disabled = currentPage === lastPage;
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();
        errorMessage.hidden = true;

        const search = searchInput.value;
        const url = @json(route('students.data')) + '?search=' + encodeURIComponent(search) + '&page=' + page;

        try {
            const response = await fetch(url, {signal: studentController.signal});
            if (!response.ok) {
                throw new Error('Unable to load students. Please try again.');
            }
            const data = await response.json();
            renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            errorMessage.textContent = error.message;
            errorMessage.hidden = false;
        }
    }

    previousButton.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

    loadStudents(1);
});
</script>
@endsection
