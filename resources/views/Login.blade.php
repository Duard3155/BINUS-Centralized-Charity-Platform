
@extends('layouts.master')

@section('title', 'Login - Charity Hub')

@section('content')

<div class="pay-wrapper" style="max-width: 500px; margin: 40px auto;">

    <div class="dashboard-heading" style="text-align: center;">
        <h2>Welcome to Charity Hub</h2>
        <p>Log in to access your account.</p>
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

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            {{-- ACCOUNT TYPE --}}
            <div class="pay-form-group">

                <label class="pay-label">Account Type</label>

                <select name="account_type" class="pay-select" required>

                    <option value="student"
                        {{ old('account_type', 'student') === 'student' ? 'selected' : '' }}>
                        Student
                    </option>

                    <option value="admin"
                        {{ old('account_type') === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                </select>

            </div>

            {{-- EMAIL --}}
            <div class="pay-form-group">

                <label for="email" class="pay-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    class="pay-input"
                >

            </div>

            {{-- PASSWORD --}}
            <div class="pay-form-group">

                <label for="password" class="pay-label">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Enter your password"
                    required
                    class="pay-input"
                >

            </div>

            <button
                type="submit"
                class="btn-primary-blue"
                style="width: 100%; margin-top: 10px;"
            >
                Login
            </button>

            {{-- STUDENT REGISTRATION --}}
            <div style="text-align: center; margin-top: 20px;">

                <p style="font-size: 13px; color: var(--text-secondary);">
                    Don't have a student account?
                </p>

                <a href="{{ route('register') }}"
                class="btn-secondary-outline"
                style="display: block; text-align: center; margin-top: 10px;">

                    Register Student Account

                </a>

            </div>

        </form>

        <div style="text-align: center; margin-top: 20px;">

            <a href="{{ route('dashboard') }}"
               style="font-size: 13px; color: var(--text-secondary);
               text-decoration: none;">
                Back to Dashboard
            </a>

        </div>

    </div>

</div>

@endsection
