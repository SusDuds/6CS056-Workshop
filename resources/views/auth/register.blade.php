@extends('layouts.app')

@section('title', 'Register')
@section('section', 'Register')
@section('heading', 'Create an account')
@section('description', 'Register as a staff member to use the Training Institute application.')

@section('content')
    <section class="panel form-panel">
        <div class="form-body">
            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="form-grid">
                    <x-form-input name="name" label="Name" :value="old('name')" autocomplete="name" required full />
                    <x-form-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" required full />
                    <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
                    <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-primary">Register</button>
                    <a href="{{ route('login') }}" class="button">Already registered? Login</a>
                </div>
            </form>
        </div>
    </section>
@endsection
