@extends('layouts.app')

@section('title', 'Student details')
@section('section', 'Students')
@section('heading', $student->name)
@section('description', 'Student information and contact details.')

@section('actions')
    <a href="{{ route('students.edit', $student) }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
        Edit student
    </a>
@endsection

@section('content')
    <section class="w-full max-w-4xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Student information</p>
            <h2 class="mt-1 text-xl font-semibold text-slate-900">{{ $student->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">Student ID #{{ $student->id }}</p>
        </div>

        <div class="px-5 py-5 sm:px-6">
            <h3 class="mb-5 text-sm font-semibold text-slate-900">Personal details</h3>
            <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500">Full name</dt>
                    <dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Email address</dt>
                    <dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Phone</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Date of birth</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Age</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-slate-500">Address</dt>
                    <dd class="mt-1 whitespace-pre-line break-words text-sm font-medium text-slate-900">{{ $student->address ?: '—' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                Back to students
            </a>
            <x-delete-form
                :action="route('students.destroy', $student)"
                label="Delete student"
                button-class="inline-flex items-center justify-center rounded-md border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                confirm="Delete this student?"
            />
        </div>
    </section>
@endsection
