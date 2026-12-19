@extends('layouts.app')

@section('title', 'Login')
@section('section', 'Login')
@section('heading', 'Login')
@section('description', 'Sign in to manage courses and student records.')

@section('content')
    <section class="mx-auto w-full max-w-md border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="mb-5 text-base font-semibold text-slate-900">Sign in to your account</h2>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-5">
                <x-form-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" required full />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required full />
            </div>

            <div class="mt-6 flex flex-col gap-3">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Login
                </button>
                <p class="text-center text-sm text-slate-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-blue-700 hover:text-blue-900">Create an account</a>
                </p>
            </div>
        </form>
    </section>
@endsection
