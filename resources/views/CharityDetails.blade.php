@extends('layouts.master')

@section('title', $charity->charity_name . ' - Charity Hub')

@section('content')
@php
    $progress = $charity->charity_target_fund > 0
        ? min(100, ($charity->charity_total_fund / $charity->charity_target_fund) * 100)
        : 0;
@endphp

<div class="pay-wrapper">

    {{-- BANNER (shows the "no image" icon when the charity has no photo) --}}
    <div class="charity-banner {{ $charity->hero_url ? '' : 'charity-banner-empty' }}">
        @if ($charity->hero_url)
            <img src="{{ $charity->hero_url }}" alt="{{ $charity->charity_name }}">
        @else
            <img src="{{ asset('images/no_img_icon.svg') }}" alt="No banner image" class="charity-banner-icon">
        @endif
    </div>

    <div class="pay-grid">
        {{-- LEFT: CHARITY INFO --}}
        <div class="pay-card">
            <span class="charity-badge">{{ $charity->charity_type }}</span>
            <h2 style="font-size: 26px; font-weight: 700; margin-bottom: 6px;">{{ $charity->charity_name }}</h2>
            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                Organized by <strong>{{ $charity->organization->organization_name }}</strong>
                &bull; {{ $charity->charity_date_start->format('d M Y') }} – {{ $charity->charity_date_end->format('d M Y') }}
            </p>

            <p style="font-size: 15px; line-height: 1.7; color: var(--text-secondary); margin-bottom: 24px;">
                {{ $charity->charity_desc }}
            </p>

            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 12px;">Recent Contributors</h3>
            @forelse ($charity->contributors->where('payment_status', 'paid') as $c)
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border-color); font-size: 14px;">
                    <span>{{ $c->student->student_name ?? 'Student' }} ({{ $c->payment_method }})</span>
                    <strong style="color: #16A34A;">Rp {{ number_format($c->contributed_fund, 0, ',', '.') }}</strong>
                </div>
            @empty
                <p style="font-size: 14px; color: var(--text-secondary);">No paid contributions yet. Be the first!</p>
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
                    <span>Target</span>
                    <span>Rp {{ number_format($charity->charity_target_fund, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="pay-actions" style="flex-direction: column;">
                <a href="{{ route('charities.payment', $charity->charity_id) }}" class="btn-primary-blue">
                    Donate Now
                </a>
                <a href="{{ route('dashboard') }}" class="btn-secondary-outline">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection