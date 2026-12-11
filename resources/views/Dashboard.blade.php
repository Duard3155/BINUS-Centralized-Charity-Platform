@extends('layouts.master')

@section('title', __('general.dashboard') . ' - Charity Hub')

@section('content')

<div class="dashboard-container">

    {{-- PAGE HEADING --}}
    <div class="dashboard-heading">
        <h2>{{ __('dashboard.available') }}</h2>
        <p>{{ __('dashboard.intro') }}</p>
    </div>

    {{-- CHARITY LIST --}}
    <div class="charity-list">

        @forelse ($charities as $charity)

            @php
                $target = (float) $charity->charity_target_fund;
                $collected = (float) $charity->charity_total_fund;

                $progress = $target > 0
                    ? min(($collected / $target) * 100, 100)
                    : 0;
            @endphp

            <a href="{{ route('charities.details', $charity->charity_id) }}" class="charity-card-link">

                <div class="charity-card">

                    {{-- LEFT: ORGANIZATION LOGO AND NAME --}}
                    <div class="charity-organization">

                        <div class="organization-logo">
                            <div class="organization-logo">
                                @if ($charity->organization?->organization_logo)
                                    <img
                                        src="{{ asset('storage/' . $charity->organization->organization_logo) }}"
                                        alt="{{ $charity->organization->organization_name }}"
                                        onerror="this.onerror=null; this.src='{{ asset('images/no_img_icon.svg') }}';"
                                    >
                                @else
                                    <img
                                        src="{{ asset('images/no_img_icon.svg') }}"
                                        alt="{{ __('general.unknown_organization') }}"
                                    >
                                @endif
                            </div>
                        </div>

                        <span class="organization-name">
                            {{ $charity->organization->organization_name ?? __('general.unknown_organization') }}
                        </span>

                    </div>

                    {{-- RIGHT: CHARITY INFORMATION --}}
                    <div class="charity-information">

                        <div class="charity-card-top">
                            <span class="charity-date">
                                {{ \Carbon\Carbon::parse($charity->charity_date_start)->format('d/m/Y') }}
                                -
                                {{ \Carbon\Carbon::parse($charity->charity_date_end)->format('d/m/Y') }}
                            </span>
                        </div>

                        <h3 class="charity-name">
                            {{ $charity->charity_name }}
                        </h3>

                        <p class="charity-description">
                            {{ $charity->charity_desc ?? __('general.no_description') }}
                        </p>

                        <div class="charity-funding">

                            <div class="funding-info">
                                <span>{{ __('dashboard.funds_collected') }}</span>

                                <span class="funding-collected">
                                    Rp {{ number_format($collected, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $progress }}%"></div>
                            </div>

                            <div class="funding-target">
                                <span>
                                    {{ __('dashboard.target_prefix') }} Rp {{ number_format($target, 0, ',', '.') }}
                                </span>

                                <span>{{ number_format($progress, 1) }}%</span>
                            </div>

                        </div>

                    </div>
                </div>
            </a>

        @empty

            <div class="empty-charity">
                <h3>{{ __('dashboard.empty_title') }}</h3>
                <p>{{ __('dashboard.empty_message') }}</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
