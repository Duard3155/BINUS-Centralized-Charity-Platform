@extends('layouts.master')

@section('title', $charity->charity_name . ' - Charity Hub')

@section('content')

@php
    $organization = $charity->organization;

    // "https://www.example.org/" -> "www.example.org" (for display only)
    $websiteLabel = $charity->charity_website
        ? rtrim(preg_replace('#^https?://#', '', $charity->charity_website), '/')
        : null;
@endphp

@if (session('success'))
    <div class="flash-success">{{ session('success') }}</div>
@endif

{{-- HERO BANNER --}}
<div class="charity-hero">
    @if ($charity->charity_hero)
        <img
            src="{{ asset('storage/' . $charity->charity_hero) }}"
            alt="{{ $charity->charity_name }}"
            onerror="this.remove();"
        >
    @endif
</div>

{{-- CHARITY DETAILS --}}
<div class="charity-detail">

    {{-- LEFT: ORGANIZATION LOGO AND DONATE BUTTON --}}
    <div class="charity-detail-side">

        <div class="charity-detail-logo">
            @if ($organization?->organization_logo)
                <img
                    src="{{ asset('storage/' . $organization->organization_logo) }}"
                    alt="{{ $organization->organization_name }}"
                    onerror="this.onerror=null; this.src='{{ asset('images/no_img_icon.svg') }}';"
                >
            @else
                <img src="{{ asset('images/no_img_icon.svg') }}" alt="No organization logo">
            @endif
        </div>

        <a href="{{ route('charities.payment', $charity->charity_id) }}" class="donate-button">DONATE</a>

    </div>

    {{-- RIGHT: CHARITY INFORMATION --}}
    <div class="charity-detail-info">

        <h2>{{ $charity->charity_name }}</h2>

        <p class="charity-detail-desc">
            {{ $charity->charity_desc ?? 'No description available.' }}
        </p>

        <p>
            <strong>Organized by:</strong>
            {{ $organization->organization_name ?? 'Unknown Organization' }}
        </p>

        <p>
            <strong>Charity Type:</strong>
            {{ $charity->charity_type }}
        </p>

        <p>
            <strong>Date:</strong>
            {{ $charity->charity_date_start->format('d/m/Y') }}
            -
            {{ $charity->charity_date_end->format('d/m/Y') }}
        </p>

        <p>
            <strong>Official Website:</strong>
            @if ($websiteLabel)
                <a href="{{ $charity->charity_website }}" target="_blank" rel="noopener noreferrer">
                    {{ $websiteLabel }}
                </a>
            @else
                Not available
            @endif
        </p>

    </div>

</div>

@endsection
