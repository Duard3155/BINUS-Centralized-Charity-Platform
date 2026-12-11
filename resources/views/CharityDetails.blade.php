@extends('layouts.master')

@section('title', $charity->charity_name . ' - Charity Hub')

@section('content')
@php
    $progress = $charity->charity_target_fund > 0
        ? min(100, ($charity->charity_total_fund / $charity->charity_target_fund) * 100)
        : 0;
@endphp

<div class="pay-wrapper">
    <div class="pay-grid">
        {{-- LEFT: CHARITY INFO --}}
        <div class="pay-card">
            @if ($charity->charity_hero)
                <img src="{{ asset('storage/' . $charity->charity_hero) }}"
                     alt="{{ $charity->charity_name }}"
                     class="charity-hero-img"
                     style="height: 260px;"
                     onerror="this.style.display='none'">
            @endif

            <span class="charity-badge">{{ $charity->charity_type }}</span>
            <h2 style="font-size: 26px; font-weight: 700; margin-bottom: 6px;">{{ $charity->charity_name }}</h2>
            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                {{ __('general.organized_by') }} <strong>{{ $charity->organization->organization_name }}</strong>
                &bull; {{ $charity->charity_date_start->format('d M Y') }} – {{ $charity->charity_date_end->format('d M Y') }}
            </p>

            <p style="font-size: 15px; line-height: 1.7; color: var(--text-secondary); margin-bottom: 24px;">
                {{ $charity->charity_desc }}
            </p>

            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 12px;">{{ __('charity.recent_contributors') }}</h3>
            @forelse ($charity->contributors->where('payment_status', 'paid') as $c)
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border-color); font-size: 14px;">
                    <span>{{ $c->student->student_name ?? __('general.student_fallback') }} ({{ $c->payment_method }})</span>
                    <strong style="color: #16A34A;">Rp {{ number_format($c->contributed_fund, 0, ',', '.') }}</strong>
                </div>
            @empty
                <p style="font-size: 14px; color: var(--text-secondary);">{{ __('charity.no_contributors') }}</p>
            @endforelse
        </div>

        {{-- RIGHT: FUNDING & DONATE CTA --}}
        <div class="pay-card">
            <div class="charity-funding" style="margin-top: 0;">
                <div class="funding-info">
                    <span class="funding-collected">
                        Rp {{ number_format($charity->charity_total_fund, 0, ',', '.') }}
                    </span>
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

            <div class="pay-actions" style="flex-direction: column;">
                <a href="{{ route('charities.payment', $charity->charity_id) }}" class="btn-primary-blue">
                    {{ __('charity.donate_now') }}
                </a>
                <a href="{{ route('dashboard') }}" class="btn-secondary-outline">
                    {{ __('charity.back_dashboard') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
