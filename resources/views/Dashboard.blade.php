
@extends('layouts.master')

@section('title', 'Dashboard - Charity Hub')

@section('content')

<div class="dashboard-container">

    {{-- PAGE HEADING --}}
    <div class="dashboard-heading">
        @if ($keyword !== '')
            <h2>Search results for "{{ $keyword }}"</h2>
            <p>
                {{ $charities->count() }}
                {{ \Illuminate\Support\Str::plural('charity', $charities->count()) }} found.
                <a href="{{ route('dashboard') }}" class="clear-search">Clear search</a>
            </p>
        @else
            <h2>Available Charities</h2>
            <p>Discover and support charity initiatives.</p>
        @endif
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
                                        alt="No organization logo"
                                    >
                                @endif

                            </div>

                        </div>

                        <span class="organization-name">
                            {{ $charity->organization->organization_name ?? 'Unknown Organization' }}
                        </span>

                    </div>


                    {{-- RIGHT: CHARITY INFORMATION --}}
                    <div class="charity-information">

                        {{-- TOP RIGHT: CHARITY DATES --}}
                        <div class="charity-card-top">

                            <span class="charity-date">
                                {{ \Carbon\Carbon::parse($charity->charity_date_start)->format('d/m/Y') }}
                                -
                                {{ \Carbon\Carbon::parse($charity->charity_date_end)->format('d/m/Y') }}
                            </span>

                        </div>


                        {{-- CHARITY NAME --}}
                        <h3 class="charity-name">
                            {{ $charity->charity_name }}
                        </h3>


                        {{-- CHARITY DESCRIPTION --}}
                        <p class="charity-description">
                            {{ $charity->charity_desc ?? 'No description available.' }}
                        </p>


                        {{-- FUNDING PROGRESS --}}
                        <div class="charity-funding">

                            <div class="funding-info">

                                <span>Funds Collected</span>

                                <span class="funding-collected">
                                    Rp {{ number_format($collected, 0, ',', '.') }}
                                </span>

                            </div>


                            {{-- PROGRESS BAR --}}
                            <div class="progress-track">

                                <div
                                    class="progress-fill"
                                    style="width: {{ $progress }}%"
                                ></div>

                            </div>


                            {{-- TARGET FUND --}}
                            <div class="funding-target">

                                <span>
                                    Target: Rp {{ number_format($target, 0, ',', '.') }}
                                </span>

                                <span>
                                    {{ number_format($progress, 1) }}%
                                </span>

                            </div>

                        </div>

                    </div>

                </div>
            </a>

        @empty

            <div class="empty-charity">
                <h3>No charities found</h3>
                <p>
                    @if ($keyword !== '')
                        Nothing matched your search. Try a different keyword.
                    @else
                        There are currently no available charities to display.
                    @endif
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
