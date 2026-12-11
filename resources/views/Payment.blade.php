@extends('layouts.master')

@section('title', __('payment.page_title') . ' - ' . $charity->charity_name)

@section('content')
@php
    $progress = $charity->charity_target_fund > 0
        ? min(100, ($charity->charity_total_fund / $charity->charity_target_fund) * 100)
        : 0;
@endphp

<div class="pay-wrapper">
    <div class="dashboard-heading">
        <h2>{{ __('payment.page_title') }}</h2>
        <p>{{ __('payment.page_intro', ['charity' => $charity->charity_name, 'organization' => $charity->organization->organization_name]) }}</p>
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
                    <label for="student_id" class="pay-label">{{ __('payment.donor') }}</label>
                    <select name="student_id" id="student_id" required class="pay-select">
                        @foreach ($students as $student)
                            <option value="{{ $student->student_id }}" {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                {{ $student->student_name }} ({{ $student->student_email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label">{{ __('payment.select_amount') }}</label>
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
                    <p style="font-size: 12px; color: var(--text-secondary); margin-top: 6px;">{{ __('payment.minimum') }}</p>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label">{{ __('payment.payment_method') }}</label>
                    <div class="pay-methods">
                        @php
                            $methods = [
                                ['value' => 'Bank Transfer', 'desc' => __('payment.bank_transfer_desc')],
                                ['value' => 'E-Wallet', 'desc' => __('payment.ewallet_desc')],
                                ['value' => 'QRIS', 'desc' => __('payment.qris_desc')],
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
                    <a href="{{ route('charities.details', $charity->charity_id) }}" class="btn-secondary-outline">{{ __('payment.back') }}</a>
                    <button type="submit" class="btn-primary-blue" style="flex: 1;">{{ __('payment.confirm_pay') }}</button>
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
                {{ __('general.organized_by') }} {{ $charity->organization->organization_name }}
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
                    <span>{{ __('general.target') }}</span>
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
