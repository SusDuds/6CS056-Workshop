@extends('layouts.app')

@section('title', 'Students')
@section('section', 'Students')
@section('heading', 'Students')
@section('description', 'Manage student records.')

@section('actions')
    <a href="{{ route('students.create') }}" class="button button-primary">Add student</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">All students</h2>
            <span class="panel-meta" id="student-record-count">Loading students...</span>
        </div>
        <div class="search-area form-field">
            <label for="student-search">Search Students</label>
            <input type="search" id="student-search" name="search" placeholder="Search by name, email or phone..." autocomplete="off">
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API. --}}
                </tbody>
            </table>
        </div>
        <div class="pagination-controls">
            <button type="button" id="student-previous" class="button" disabled>Previous</button>
            <span id="student-page">Page 1</span>
            <button type="button" id="student-next" class="button" disabled>Next</button>
        </div>
        <p id="student-error" role="alert" hidden></p>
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
            studentTableRows = '<tr><td colspan="4"><div class="empty-state">No students found.</div></td></tr>';
            tableBody.innerHTML = studentTableRows;
            recordCount.textContent = '0 records';
            return;
        }

        data.students.forEach(function (student) {
            const id = encodeURIComponent(student.id);
            studentTableRows += `
                <tr>
                    <td><span class="cell-primary">${escapeHtml(student.name)}</span><span class="cell-secondary">ID #${escapeHtml(student.id)}</span></td>
                    <td class="cell-muted">${escapeHtml(student.email)}</td>
                    <td class="cell-muted">${escapeHtml(student.phone)}</td>
                    <td class="actions-cell"><div class="row-actions">
                        <a href="${showUrl.replace('__ID__', id)}" class="text-action">View</a>
                        <a href="${editUrl.replace('__ID__', id)}" class="text-action">Edit</a>
                        <form method="POST" action="${deleteUrl.replace('__ID__', id)}" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-action">Delete</button>
                        </form>
                    </div></td>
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
