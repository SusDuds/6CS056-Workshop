@extends('layouts.app')

@section('title', 'Add course')
@section('section', 'Courses')
@section('heading', 'Add course')
@section('description', 'Enter the course details below.')

@section('content')
    <section class="w-full max-w-3xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-slate-900">Course information</h2>
            <p class="mt-1 text-sm text-slate-500">Fields marked with an asterisk are required.</p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <div class="px-5 py-6 sm:px-6">
                @include('courses._form')
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Save course
                </button>
            </div>
        </form>
    </section>
@endsection
