
@extends('layouts.master')

@section('title', 'Student Registration - Charity Hub')

@section('content')

<div class="pay-wrapper" style="max-width: 500px; margin: 40px auto;">

    <div class="dashboard-heading" style="text-align: center;">
        <h2>Create Student Account</h2>
        <p>Join Charity Hub and start contributing to charitable causes.</p>
    </div>

    <div class="pay-card">

        @if ($errors->any())
            <div style="margin-bottom: 18px; padding: 12px 16px;
                border-radius: 8px; background: #FEE2E2;
                color: #B91C1C; font-size: 13px;">

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">

            @csrf

            {{-- STUDENT NAME --}}
            <div class="pay-form-group">

                <label for="student_name" class="pay-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="student_name"
                    id="student_name"
                    value="{{ old('student_name') }}"
                    placeholder="Enter your full name"
                    required
                    class="pay-input"
                >

            </div>

            {{-- STUDENT EMAIL --}}
            <div class="pay-form-group">

                <label for="student_email" class="pay-label">
                    BINUS Email
                </label>

                <input
                    type="email"
                    name="student_email"
                    id="student_email"
                    value="{{ old('student_email') }}"
                    placeholder="Enter your email"
                    required
                    class="pay-input"
                >

            </div>

            {{-- PASSWORD --}}
            <div class="pay-form-group">

                <label for="password" class="pay-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                    class="pay-input"
                >

            </div>

            {{-- CONFIRM PASSWORD --}}
            <div class="pay-form-group">

                <label for="password_confirmation" class="pay-label">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Confirm your password"
                    minlength="8"
                    required
                    class="pay-input"
                >

            </div>

            <button
                type="submit"
                class="btn-primary-blue"
                style="width: 100%; margin-top: 10px;"
            >
                Create Account
            </button>

        </form>

        <div style="text-align: center; margin-top: 20px;">

            <span style="font-size: 13px; color: var(--text-secondary);">
                Already have an account?
            </span>

            <a href="{{ route('login') }}"
               style="font-size: 13px; color: #2563EB;
               font-weight: 600; text-decoration: none;">
                Login
            </a>

        </div>

    </div>

</div>

@endsection
