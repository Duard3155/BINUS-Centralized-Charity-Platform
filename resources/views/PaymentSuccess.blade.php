@extends('layouts.master')

@section('title', __('receipt.page_title') . ' - Charity Hub')

@section('content')
<div class="pay-wrapper" style="max-width: 650px;">
    <div class="pay-card" style="text-align: center;">
        <div style="width: 60px; height: 60px; margin: 0 auto 16px; border-radius: 50%; background: #DCFCE7; color: #16A34A; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700;">
            ✓
        </div>

        <h2 style="font-size: 22px; font-weight: 700;">{{ __('receipt.thank_you') }}</h2>
        <p style="font-size: 14px; color: var(--text-secondary); margin-top: 6px; margin-bottom: 24px;">
            {{ __('receipt.success_message') }}
        </p>

        <div style="background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; padding: 18px; text-align: left; font-size: 14px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-secondary);"> {{ __('general.receipt') }} ID</span>
                <strong>#{{ $contributor->contribution_id }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-secondary);">{{ __('receipt.donor') }}</span>
                <strong>{{ $contributor->student->student_name }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-secondary);">{{ __('receipt.charity') }}</span>
                <strong>{{ $contributor->charity->charity_name }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-secondary);">{{ __('general.payment_method') }}</span>
                <strong>{{ $contributor->payment_method }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: var(--text-secondary);">{{ __('general.status') }}</span>
                <span style="padding: 2px 10px; border-radius: 999px; background: #DCFCE7; color: #15803D; font-size: 12px; font-weight: 700; text-transform: uppercase;">
                    {{ $contributor->payment_status }}
                </span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--border-color); font-size: 16px; font-weight: 700;">
                <span>{{ __('general.amount_paid') }}</span>
                <span style="color: #16A34A;">Rp {{ number_format($contributor->contributed_fund, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="pay-actions">
            <a href="{{ route('charities.details', $contributor->charity->charity_id) }}" class="btn-secondary-outline" style="flex: 1;">
                {{ __('receipt.back_charity') }}
            </a>
            <a href="{{ route('dashboard') }}" class="btn-primary-blue" style="flex: 1;">
                {{ __('receipt.back_dashboard') }}
            </a>
        </div>
    </div>
</div>
@endsection
