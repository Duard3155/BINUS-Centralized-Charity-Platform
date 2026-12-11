@extends('layouts.master')

@section('title', $student->student_name . ' - ' . __('profile.title'))

@section('content')
<div class="pay-wrapper">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">
        <div class="dashboard-heading" style="margin-bottom: 0;">
            <h2>{{ __('profile.title') }}</h2>
            <p>{{ __('profile.intro') }}</p>
        </div>

        {{-- TEMPORARY DEMO SWITCHER (remove once Login is built) --}}
        <form action="{{ route('profile') }}" method="GET" style="display: flex; align-items: center; gap: 8px;">
            <label for="switch_student" style="font-size: 13px; color: var(--text-secondary);">{{ __('profile.demo_account') }}</label>
            <select name="student_id" id="switch_student" class="pay-select" style="width: auto;" onchange="this.form.submit()">
                @foreach ($students as $item)
                    <option value="{{ $item->student_id }}" {{ $item->student_id === $student->student_id ? 'selected' : '' }}>
                        {{ $item->student_name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if (session('success'))
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #DCFCE7; color: #15803D; font-size: 14px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="pay-grid" style="grid-template-columns: 1fr 1.5fr;">
        {{-- LEFT: PROFILE SUMMARY & EDIT FORM --}}
        <div class="pay-card">
            <form action="{{ route('profile.update', $student->student_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="file"
                       name="student_profile_file"
                       id="student_profile_file"
                       accept="image/*"
                       style="display: none;">

                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                    <label for="student_profile_file"
                           title="{{ __('profile.change_photo_title') }}"
                           style="position: relative; width: 72px; height: 72px; border-radius: 50%; cursor: pointer; flex-shrink: 0; display: block;">
                        <div style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; background: var(--bg-secondary); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; color: #2563EB;">
                            <img id="avatar-preview"
                                 src="{{ $student->student_profile ? asset('storage/' . $student->student_profile) : '' }}"
                                 alt="{{ $student->student_name }}"
                                 style="width: 100%; height: 100%; object-fit: cover; {{ $student->student_profile ? '' : 'display: none;' }}"
                                 onerror="this.style.display='none'; document.getElementById('avatar-initial').style.display='block';">
                            <span id="avatar-initial" style="{{ $student->student_profile ? 'display: none;' : '' }}">
                                {{ strtoupper(substr($student->student_name, 0, 1)) }}
                            </span>
                        </div>
                        <span style="position: absolute; bottom: 0; right: 0; width: 24px; height: 24px; border-radius: 50%; background: #2563EB; color: #FFFFFF; font-size: 12px; display: flex; align-items: center; justify-content: center; border: 2px solid var(--bg-card);">
                            ✎
                        </span>
                    </label>

                    <div>
                        <h3 style="font-size: 18px; font-weight: 700;">{{ $student->student_name }}</h3>
                        <p style="font-size: 13px; color: var(--text-secondary);">{{ $student->student_email }}</p>
                        <p style="font-size: 11px; color: #2563EB; margin-top: 2px;">{{ __('profile.change_photo') }}</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 22px;">
                    <div style="padding: 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color);">
                        <div style="font-size: 12px; color: var(--text-secondary);">{{ __('profile.total_donated') }}</div>
                        <div style="font-size: 15px; font-weight: 700; color: #16A34A; margin-top: 2px;">
                            Rp {{ number_format($totalPaid, 0, ',', '.') }}
                        </div>
                    </div>
                    <div style="padding: 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color);">
                        <div style="font-size: 12px; color: var(--text-secondary);">{{ __('profile.contributions') }}</div>
                        <div style="font-size: 15px; font-weight: 700; margin-top: 2px;">
                            {{ $student->contributors->count() }}
                        </div>
                    </div>
                </div>

                <div class="pay-form-group">
                    <label for="student_name" class="pay-label">{{ __('profile.full_name') }}</label>
                    <input type="text" name="student_name" id="student_name" value="{{ old('student_name', $student->student_name) }}" required class="pay-input">
                </div>

                <div class="pay-form-group">
                    <label for="student_email" class="pay-label">{{ __('profile.binus_email') }}</label>
                    <input type="email" name="student_email" id="student_email" value="{{ old('student_email', $student->student_email) }}" required class="pay-input">
                </div>

                <button type="submit" class="btn-primary-blue" style="width: 100%;">{{ __('general.save_changes') }}</button>
            </form>
        </div>

        {{-- RIGHT: CONTRIBUTION HISTORY --}}
        <div class="pay-card">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 16px;">{{ __('profile.history') }}</h3>

            @forelse ($student->contributors as $c)
                @php
                    $badgeColors = [
                        'paid' => ['bg' => '#DCFCE7', 'text' => '#15803D'],
                        'pending' => ['bg' => '#FEF3C7', 'text' => '#B45309'],
                        'failed' => ['bg' => '#FEE2E2', 'text' => '#B91C1C'],
                    ];
                    $badge = $badgeColors[$c->payment_status] ?? ['bg' => '#E5E7EB', 'text' => '#374151'];
                @endphp

                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--border-color);">
                    <div>
                        <a href="{{ route('charities.details', $c->charity_id) }}" style="font-size: 15px; font-weight: 700; color: var(--text-primary); text-decoration: none;">
                            {{ $c->charity->charity_name ?? __('general.charity_fallback') }}
                        </a>
                        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 3px;">
                            {{ $c->payment_method ?? __('general.not_available') }} &bull; {{ $c->created_at?->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <div style="font-size: 14px; font-weight: 700; color: #16A34A;">
                            Rp {{ number_format($c->contributed_fund, 0, ',', '.') }}
                        </div>
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; margin-top: 4px;">
                            <span style="padding: 2px 8px; border-radius: 999px; background: {{ $badge['bg'] }}; color: {{ $badge['text'] }}; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                {{ $c->payment_status }}
                            </span>
                            <a href="{{ route('contributions.receipt', $c->contribution_id) }}" style="font-size: 12px; color: #2563EB; text-decoration: none; font-weight: 600;">
                                {{ __('general.receipt') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 32px 0; text-align: center; color: var(--text-secondary); font-size: 14px;">
                    {{ __('profile.no_contributions') }}
                    <a href="{{ route('dashboard') }}" style="color: #2563EB; font-weight: 600;">{{ __('profile.browse_charities') }}</a>
                    {{ __('profile.first_donation') }}
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    const fileInput = document.getElementById('student_profile_file');
    const previewImg = document.getElementById('avatar-preview');
    const initialSpan = document.getElementById('avatar-initial');

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            previewImg.src = event.target.result;
            previewImg.style.display = 'block';
            if (initialSpan) initialSpan.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
