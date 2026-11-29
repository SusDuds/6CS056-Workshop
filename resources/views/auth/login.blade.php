@extends('layouts.app')

@section('title', 'Login')
@section('section', 'Login')
@section('heading', 'Login')
@section('description', 'Sign in to manage courses and student records.')

@section('content')
    <section class="panel form-panel">
        <div class="form-body">
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-grid">
                    <x-form-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" required full />
                    <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required full />
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-primary">Login</button>
                    <a href="{{ route('register') }}" class="button">Create an account</a>
                </div>
            </form>
        </div>
    </section>
@endsection
