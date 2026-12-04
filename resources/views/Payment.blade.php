@extends('layouts.master')

@section('title', 'Donate - ' . $charity->charity_name)

@section('content')
@php
    $progress = $charity->charity_target_fund > 0
        ? min(100, ($charity->charity_total_fund / $charity->charity_target_fund) * 100)
        : 0;
@endphp

<div class="pay-wrapper">
    <div class="dashboard-heading">
        <h2>Complete Your Contribution</h2>
        <p>Support {{ $charity->charity_name }} by {{ $charity->organization->organization_name }}</p>
    </div>

    <div class="pay-grid">
        {{-- LEFT: PAYMENT FORM --}}
        <div class="pay-card">
            @if ($errors->any())
                <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('charities.pay.store', $charity->charity_id) }}" method="POST">
                @csrf

                <div class="pay-form-group">
                    <label for="student_id" class="pay-label">Donor (Student)</label>
                    <select name="student_id" id="student_id" required class="pay-select">
                        @foreach ($students as $student)
                            <option value="{{ $student->student_id }}" {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                {{ $student->student_name }} ({{ $student->student_email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label">Select Donation Amount (IDR)</label>
                    <div class="pay-presets">
                        @foreach ([25000, 50000, 100000, 250000, 500000, 1000000] as $preset)
                            <button type="button" data-amount="{{ $preset }}" class="pay-preset-btn">
                                Rp {{ number_format($preset, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>

                    <div class="pay-input-prefix-wrap">
                        <span class="pay-input-prefix">Rp</span>
                        <input type="number"
                               name="contributed_fund"
                               id="contributed_fund"
                               min="1000"
                               step="1000"
                               value="{{ old('contributed_fund', 50000) }}"
                               required
                               class="pay-input pay-input-with-prefix">
                    </div>
                    <p style="font-size: 12px; color: var(--text-secondary); margin-top: 6px;">Minimum contribution: Rp 1.000</p>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label">Payment Method</label>
                    <div class="pay-methods">
                        @php
                            $methods = [
                                ['value' => 'Bank Transfer', 'desc' => 'BCA / Mandiri Virtual Account'],
                                ['value' => 'E-Wallet', 'desc' => 'GoPay / OVO / Dana'],
                                ['value' => 'QRIS', 'desc' => 'Scan any QRIS app'],
                            ];
                        @endphp

                        @foreach ($methods as $method)
                            <label class="pay-method-option">
                                <input type="radio"
                                       name="payment_method"
                                       value="{{ $method['value'] }}"
                                       {{ old('payment_method', 'Bank Transfer') === $method['value'] ? 'checked' : '' }}>
                                <div class="pay-method-card">
                                    <div class="pay-method-title">{{ $method['value'] }}</div>
                                    <div class="pay-method-desc">{{ $method['desc'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pay-actions">
                    <a href="{{ route('charities.details', $charity->charity_id) }}" class="btn-secondary-outline">Back</a>
                    <button type="submit" class="btn-primary-blue" style="flex: 1;">Confirm &amp; Pay Now</button>
                </div>
            </form>
        </div>

        {{-- RIGHT: CHARITY SUMMARY --}}
        <div class="pay-card">
            @if ($charity->charity_hero)
                <img src="{{ asset('storage/' . $charity->charity_hero) }}"
                     alt="{{ $charity->charity_name }}"
                     class="charity-hero-img"
                     onerror="this.style.display='none'">
            @endif

            <span class="charity-badge">{{ $charity->charity_type }}</span>
            <h3 style="font-size: 18px; font-weight: 700;">{{ $charity->charity_name }}</h3>
            <p style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">
                Organized by {{ $charity->organization->organization_name }}
            </p>

            <div class="charity-funding" style="margin-top: 16px;">
                <div class="funding-info">
                    <span class="funding-collected">Rp {{ number_format($charity->charity_total_fund, 0, ',', '.') }}</span>
                    <span>{{ number_format($progress, 0) }}%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: {{ $progress }}%;"></div>
                </div>
                <div class="funding-target">
                    <span>Target</span>
                    <span>Rp {{ number_format($charity->charity_target_fund, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const amountInput = document.getElementById('contributed_fund');
    const presetButtons = document.querySelectorAll('.pay-preset-btn');

    presetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            amountInput.value = btn.dataset.amount;
            presetButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
</script>
@endsection