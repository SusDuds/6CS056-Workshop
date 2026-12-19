@extends('layouts.app')

@section('title', 'Course details')
@section('section', 'Courses')
@section('heading', $course->name)
@section('description', 'Course information and details.')

@section('actions')
    <a href="{{ route('courses.edit', $course) }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
        Edit course
    </a>
@endsection

@section('content')
    <section class="w-full max-w-4xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course information</p>
                    <h2 class="mt-1 text-xl font-semibold text-slate-900">{{ $course->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">Course ID #{{ $course->id }}</p>
                </div>
                <span class="inline-flex w-fit items-center rounded-full border px-3 py-1 text-xs font-medium
                    {{ $course->is_active ? 'border-green-200 bg-green-50 text-green-700' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>

        <div class="px-5 py-5 sm:px-6">
            <h3 class="mb-5 text-sm font-semibold text-slate-900">Course overview</h3>
            <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500">Course name</dt>
                    <dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $course->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Duration</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Fee</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Difficulty</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $course->difficulty }}</dd>
                </div>
            </dl>
        </div>

        <div class="border-t border-slate-200 px-5 py-5 sm:px-6">
            <h3 class="mb-2 text-sm font-semibold text-slate-900">Description</h3>
            <p class="whitespace-pre-line break-words text-sm leading-6 text-slate-600">{{ $course->description ?: 'No description provided.' }}</p>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                Back to courses
            </a>
            <x-delete-form
                :action="route('courses.destroy', $course)"
                label="Delete course"
                button-class="inline-flex items-center justify-center rounded-md border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                confirm="Delete this course?"
            />
        </div>
    </section>
@endsection
