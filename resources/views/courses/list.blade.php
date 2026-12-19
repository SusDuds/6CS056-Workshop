@extends('layouts.app')

@section('title', 'Courses')
@section('section', 'Courses')
@section('heading', 'Courses')
@section('description', 'Manage course records.')

@section('actions')
    <a href="{{ route('courses.create') }}" class="button button-primary">Add course</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">All courses</h2>
            <span class="panel-meta" id="course-record-count">{{ $courses->count() }} {{ $courses->count() === 1 ? 'record' : 'records' }}</span>
        </div>
        <div class="search-area form-field">
            <label for="course-search">Search Courses</label>
            <input type="search" id="course-search" name="search" placeholder="Search by course name..." autocomplete="off">
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-table-body">
                    @forelse($courses as $course)
                        <tr>
                            <td>
                                <span class="cell-primary">{{ $course->name }}</span>
                                <span class="cell-secondary">ID #{{ $course->id }}</span>
                            </td>
                            <td class="cell-muted">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td>
                            <td class="cell-muted">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="cell-muted">{{ $course->difficulty }}</td>
                            <td><span class="status {{ $course->is_active ? '' : 'inactive' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="actions-cell">
                                <div class="row-actions">
                                    <a href="{{ route('courses.show', $course) }}" class="text-action">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="text-action">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" confirm="Delete this course?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><strong>No courses found.</strong></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('#course-search');
    const tableBody = document.querySelector('#course-table-body');
    const recordCount = document.querySelector('#course-record-count');
    let searchTimeout;
    let courseController = null;

    const showUrl = @json(route('courses.show', ['course' => '__ID__']));
    const editUrl = @json(route('courses.edit', ['course' => '__ID__']));
    const deleteUrl = @json(route('courses.destroy', ['course' => '__ID__']));
    const csrfToken = @json(csrf_token());

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[character];
        });
    }

    function renderCourses(courses) {
        if (courses.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6"><div class="empty-state"><strong>No courses found.</strong></div></td></tr>';
            recordCount.textContent = '0 records';
            return;
        }

        let rows = '';
        courses.forEach(function (course) {
            const id = encodeURIComponent(course.id);
            const durationLabel = course.duration === 1 ? 'week' : 'weeks';
            rows += `
                <tr>
                    <td><span class="cell-primary">${escapeHtml(course.name)}</span><span class="cell-secondary">ID #${escapeHtml(course.id)}</span></td>
                    <td class="cell-muted">${escapeHtml(course.duration)} ${durationLabel}</td>
                    <td class="cell-muted">${Number(course.fee).toFixed(2)}</td>
                    <td class="cell-muted">${escapeHtml(course.difficulty)}</td>
                    <td><span class="status ${course.is_active ? '' : 'inactive'}">${course.is_active ? 'Active' : 'Inactive'}</span></td>
                    <td class="actions-cell"><div class="row-actions">
                        <a href="${showUrl.replace('__ID__', id)}" class="text-action">View</a>
                        <a href="${editUrl.replace('__ID__', id)}" class="text-action">Edit</a>
                        <form method="POST" action="${deleteUrl.replace('__ID__', id)}" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-action">Delete</button>
                        </form>
                    </div></td>
                </tr>`;
        });
        tableBody.innerHTML = rows;
        recordCount.textContent = courses.length + (courses.length === 1 ? ' record' : ' records');
    }

    async function searchCourses() {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        const url = @json(route('courses.search')) + '?search=' + encodeURIComponent(searchInput.value);

        try {
            const response = await fetch(url, {signal: courseController.signal});
            if (!response.ok) {
                throw new Error('Unable to search courses. Please try again.');
            }
            const data = await response.json();
            renderCourses(data.courses);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            tableBody.innerHTML = '<tr><td colspan="6"><div class="empty-state">' + escapeHtml(error.message) + '</div></td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchCourses, 300);
    });
});
</script>
@endsection
