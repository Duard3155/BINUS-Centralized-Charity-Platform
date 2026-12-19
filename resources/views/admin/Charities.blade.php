
@extends('layouts.master')

@section('title', 'Manage Charities - Charity Hub')

@section('content')
<div class="pay-wrapper">

    {{-- HEADER --}}
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">
        <div class="dashboard-heading" style="margin-bottom: 0;">
            <h2>Manage Charities</h2>
            <p>View, create, update, and manage charity campaigns.</p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.dashboard') }}"
               class="btn-secondary-outline"
               style="text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>

            <a href="{{ route('admin.charities.create') }}"
               class="btn-primary-blue"
               style="text-decoration: none;">
                <i class="fa-solid fa-plus"></i> Add Charity
            </a>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #DCFCE7; color: #15803D; font-size: 14px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 14px; font-weight: 600;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- CHARITY TABLE --}}
    <div class="pay-card">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px;">
            <h3 style="font-size: 18px; font-weight: 700;">Charity Campaigns</h3>
            <span style="font-size: 13px; color: var(--text-secondary);">
                {{ $charities->count() }} campaigns
            </span>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 750px; font-size: 13px;">

                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border-color); color: var(--text-secondary);">
                        <th style="padding: 13px 10px;">Charity</th>
                        <th style="padding: 13px 10px;">Organization</th>
                        <th style="padding: 13px 10px;">Period</th>
                        <th style="padding: 13px 10px;">Target Fund</th>
                        <th style="padding: 13px 10px; text-align: center;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($charities as $charity)
                        <tr style="border-bottom: 1px solid var(--border-color);">

                            <td style="padding: 14px 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">

                                    @if($charity->charity_hero)
                                        <img
                                            src="{{ asset('storage/' . $charity->charity_hero) }}"
                                            alt="{{ $charity->charity_name }}"
                                            style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px;"
                                        >
                                    @endif

                                    <div>
                                        <div style="font-weight: 700; color: var(--text-primary);">
                                            {{ $charity->charity_name }}
                                        </div>
                                        <div style="font-size: 11px; color: var(--text-secondary);">
                                            {{ $charity->charity_type }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td style="padding: 14px 10px; color: var(--text-secondary);">
                                {{ $charity->organization->organization_name ?? 'N/A' }}
                            </td>

                            <td style="padding: 14px 10px; color: var(--text-secondary);">
                                {{ $charity->charity_date_start?->format('d M Y') }}
                                <div>to {{ $charity->charity_date_end?->format('d M Y') }}</div>
                            </td>

                            <td style="padding: 14px 10px; font-weight: 700;">
                                Rp {{ number_format($charity->charity_target_fund, 0, ',', '.') }}
                            </td>

                            <td style="padding: 14px 10px;">
                                <div style="display: flex; justify-content: center; gap: 8px;">

                                    <a href="{{ route('admin.charities.edit', $charity->charity_id) }}"
                                       class="btn-secondary-outline"
                                       style="padding: 7px 11px; text-decoration: none; font-size: 12px;">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.charities.destroy', $charity->charity_id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this charity?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-secondary-outline"
                                                style="padding: 7px 11px; color: #DC2626; border-color: #DC2626; font-size: 12px;">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 32px; text-align: center; color: var(--text-secondary);">
                                No charity campaigns found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
