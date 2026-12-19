@extends('layouts.app')

@section('title', 'Courses')
@section('section', 'Courses')
@section('heading', 'Courses')
@section('description', 'Manage course records.')

@section('actions')
    <a href="{{ route('courses.create') }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
        Add course
    </a>
@endsection

@section('content')
    <section class="border border-slate-200 bg-white">
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">All courses</h2>
                <p class="mt-1 text-sm text-slate-500">Browse and manage institute courses.</p>
            </div>
            <span class="text-sm text-slate-500" id="course-record-count">
                {{ $courses->count() }} {{ $courses->count() === 1 ? 'record' : 'records' }}
            </span>
        </div>

        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <label for="course-search" class="mb-2 block text-sm font-medium text-slate-700">Search courses</label>
            <input
                type="search"
                id="course-search"
                name="search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="block w-full max-w-md rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"
            >
            <p class="mt-2 text-xs text-slate-500">Results update automatically as you type.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Course</th>
                        <th scope="col" class="px-4 py-3">Duration</th>
                        <th scope="col" class="px-4 py-3">Fee</th>
                        <th scope="col" class="px-4 py-3">Difficulty</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-table-body" class="divide-y divide-slate-100">
                    @forelse($courses as $course)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <span class="block font-medium text-slate-900">{{ $course->name }}</span>
                                <span class="mt-1 block text-xs text-slate-500">ID #{{ $course->id }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $course->difficulty }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium {{ $course->is_active ? 'border-green-200 bg-green-50 text-green-700' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:text-blue-900">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-slate-600 hover:text-slate-900">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" confirm="Delete this course?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No courses found.</td>
                        </tr>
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
            tableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No courses found.</td></tr>';
            recordCount.textContent = '0 records';
            return;
        }

        let rows = '';
        courses.forEach(function (course) {
            const id = encodeURIComponent(course.id);
            const durationLabel = course.duration === 1 ? 'week' : 'weeks';
            const statusClass = course.is_active
                ? 'border-green-200 bg-green-50 text-green-700'
                : 'border-slate-200 bg-slate-100 text-slate-600';

            rows += `
                <tr class="transition-colors hover:bg-slate-50">
                    <td class="px-5 py-4">
                        <span class="block font-medium text-slate-900">${escapeHtml(course.name)}</span>
                        <span class="mt-1 block text-xs text-slate-500">ID #${escapeHtml(course.id)}</span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">${escapeHtml(course.duration)} ${durationLabel}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-4 text-slate-600">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-4">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium ${statusClass}">${course.is_active ? 'Active' : 'Inactive'}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                            <a href="${showUrl.replace('__ID__', id)}" class="font-medium text-blue-700 hover:text-blue-900">View</a>
                            <a href="${editUrl.replace('__ID__', id)}" class="font-medium text-slate-600 hover:text-slate-900">Edit</a>
                            <form method="POST" action="${deleteUrl.replace('__ID__', id)}" onsubmit="return confirm('Delete this course?')" class="inline-flex">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </td>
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
            tableBody.innerHTML = '<tr><td colspan="6" class="px-5 py-10 text-center text-sm text-red-600">' + escapeHtml(error.message) + '</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchCourses, 300);
    });
});
</script>
@endsection
