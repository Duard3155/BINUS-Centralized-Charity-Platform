@extends('layouts.master')

@section('title', $student->student_name . ' - Profile - Charity Hub')

@section('content')

@php
    $rupiah = fn ($amount) => 'Rp' . number_format($amount, 0, ',', '.');
@endphp

<div class="profile-page">

    {{-- HEADING AND DEMO ACCOUNT SWITCHER --}}
    <div class="profile-top">

        <div class="dashboard-heading">
            <h2>Student Profile</h2>
            <p>Manage your account details and view your charity contributions.</p>
        </div>

        {{-- Temporary until there is a login: choose which student to view --}}
        <form action="{{ route('profile') }}" method="GET" class="profile-switcher">
            <label for="switch_student">Demo account:</label>

            <select name="student_id" id="switch_student" onchange="this.form.submit()">
                @foreach ($students as $item)
                    <option value="{{ $item->student_id }}" {{ $item->student_id === $student->student_id ? 'selected' : '' }}>
                        {{ $item->student_name }}
                    </option>
                @endforeach
            </select>
        </form>

    </div>

    @if (session('success'))
        <div class="flash-success profile-flash">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="payment-errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="profile-grid">

        {{-- LEFT: PROFILE AND EDIT FORM --}}
        <div class="profile-card">

            <form
                action="{{ route('profile.update', $student->student_id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <input type="file" name="student_profile_file" id="student_profile_file" accept="image/*" hidden>

                <div class="profile-identity">

                    <label for="student_profile_file" class="profile-avatar" title="Click to change profile photo">

                        <img
                            id="avatar-preview"
                            src="{{ $student->student_profile ? asset('storage/' . $student->student_profile) : '' }}"
                            alt="{{ $student->student_name }}"
                            @if (! $student->student_profile) hidden @endif
                            onerror="this.hidden = true; document.getElementById('avatar-initial').hidden = false;"
                        >

                        <span id="avatar-initial" @if ($student->student_profile) hidden @endif>
                            {{ strtoupper(substr($student->student_name, 0, 1)) }}
                        </span>

                    </label>

                    <div>
                        <h3>{{ $student->student_name }}</h3>
                        <p>{{ $student->student_email }}</p>
                        <small>Click the photo to change it</small>
                    </div>

                </div>

                <div class="profile-stats">
                    <div>
                        <span>Total donated</span>
                        <strong class="profile-green">{{ $rupiah($totalPaid) }}</strong>
                    </div>

                    <div>
                        <span>Contributions</span>
                        <strong>{{ $student->contributors->count() }}</strong>
                    </div>
                </div>

                <div class="profile-field">
                    <label for="student_name">Full name</label>
                    <input
                        type="text"
                        id="student_name"
                        name="student_name"
                        value="{{ old('student_name', $student->student_name) }}"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="profile-field">
                    <label for="student_email">BINUS email</label>
                    <input
                        type="email"
                        id="student_email"
                        name="student_email"
                        value="{{ old('student_email', $student->student_email) }}"
                        maxlength="255"
                        required
                    >
                </div>

                <button type="submit" class="profile-save">Save Changes</button>

            </form>

        </div>

        {{-- RIGHT: CONTRIBUTION HISTORY --}}
        <div class="profile-card">

            <h3 class="profile-history-title">Contribution History</h3>

            @forelse ($student->contributors as $contribution)

                <div class="history-item">

                    <div>
                        <a href="{{ route('charities.details', $contribution->charity_id) }}">
                            {{ $contribution->charity->charity_name ?? 'Charity' }}
                        </a>

                        <small>
                            {{ $contribution->payment_method ?? 'N/A' }}
                            &bull;
                            {{ $contribution->created_at?->format('d M Y, H:i') }}
                        </small>
                    </div>

                    <div class="history-amount">
                        <strong>{{ $rupiah($contribution->contributed_fund) }}</strong>

                        <span class="history-status history-status-{{ $contribution->payment_status }}">
                            {{ $contribution->payment_status }}
                        </span>
                    </div>

                </div>

            @empty

                <p class="history-empty">
                    No contributions yet.
                    <a href="{{ route('dashboard') }}">Browse charities</a>
                    to make your first donation!
                </p>

            @endforelse

        </div>

    </div>

</div>

<script>
    (function () {
        var fileInput = document.getElementById('student_profile_file');
        var preview = document.getElementById('avatar-preview');
        var initial = document.getElementById('avatar-initial');

        // Show the chosen photo right away (it is saved when you press Save Changes)
        fileInput.addEventListener('change', function (event) {
            var file = event.target.files[0];

            if (!file) {
                return;
            }

            var reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.hidden = false;
                initial.hidden = true;
            };

            reader.readAsDataURL(file);
        });
    })();
</script>

@endsection
