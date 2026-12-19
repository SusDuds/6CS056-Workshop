
@extends('layouts.app')

@section('title', 'Overview')
@section('section', 'Overview')
@section('heading', 'Welcome to Training Institute')
@section('description', 'Manage student records and course information from one place.')

@section('content')

    <div class="mb-8">
        <p class="text-sm font-medium text-slate-500">
            MANAGEMENT
        </p>
        <h2 class="mt-2 text-lg font-semibold text-slate-900">
            Your workspace
        </h2>
        <p class="mt-1 text-sm leading-6 text-slate-500">
            Select a section to get started.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- Students --}}
        <a href="{{ route('students.index') }}"
           class="group flex min-h-40 flex-col justify-between border border-slate-200 bg-white p-6 transition-colors hover:border-slate-400 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">

            <div class="flex items-start justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-slate-900">
                        Students
                    </h3>

                    <p class="mt-2 max-w-xs text-sm leading-6 text-slate-500">
                        View, add and manage student records.
                    </p>
                </div>

                <span class="text-xl text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-blue-700"
                      aria-hidden="true">
                    →
                </span>

            </div>

            <span class="mt-6 text-sm font-semibold text-blue-700">
                Manage students
            </span>

        </a>

        {{-- Courses --}}
        <a href="{{ route('courses.index') }}"
           class="group flex min-h-40 flex-col justify-between border border-slate-200 bg-white p-6 transition-colors hover:border-slate-400 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">

            <div class="flex items-start justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-slate-900">
                        Courses
                    </h3>

                    <p class="mt-2 max-w-xs text-sm leading-6 text-slate-500">
                        View, create and manage institute courses.
                    </p>
                </div>

                <span class="text-xl text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-blue-700"
                      aria-hidden="true">
                    →
                </span>

            </div>

            <span class="mt-6 text-sm font-semibold text-blue-700">
                Manage courses
            </span>

        </a>

    </div>

@endsection
