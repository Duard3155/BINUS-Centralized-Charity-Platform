
@extends('layouts.master')

@section('title', 'Manage Organizations - Charity Hub')

@section('content')
<div class="pay-wrapper">

    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">

        <div class="dashboard-heading" style="margin-bottom: 0;">
            <h2>Manage Organizations</h2>
            <p>View and manage organizations registered on Charity Hub.</p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.dashboard') }}"
               class="btn-secondary-outline"
               style="text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>

            <a href="{{ route('admin.organizations.create') }}"
               class="btn-primary-blue"
               style="text-decoration: none;">
                <i class="fa-solid fa-plus"></i> Add Organization
            </a>
        </div>

    </div>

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

    <div class="pay-card">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <h3 style="font-size: 18px; font-weight: 700;">Organizations</h3>

            <span style="font-size: 13px; color: var(--text-secondary);">
                {{ $organizations->count() }} organizations
            </span>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 650px; font-size: 13px;">

                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border-color); color: var(--text-secondary);">
                        <th style="padding: 13px 10px;">Organization</th>
                        <th style="padding: 13px 10px;">Description</th>
                        <th style="padding: 13px 10px;">Charities</th>
                        <th style="padding: 13px 10px; text-align: center;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organizations as $organization)
                        <tr style="border-bottom: 1px solid var(--border-color);">

                            <td style="padding: 14px 10px;">
                                <div style="display: flex; align-items: center; gap: 12px;">

                                    @if($organization->organization_logo)
                                        <img
                                            src="{{ asset('storage/' . $organization->organization_logo) }}"
                                            alt="{{ $organization->organization_name }}"
                                            style="width: 48px; height: 48px; object-fit: contain; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color);"
                                        >
                                    @else
                                        <div style="width: 48px; height: 48px; border-radius: 8px; background: var(--bg-secondary); display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                                            <i class="fa-solid fa-building"></i>
                                        </div>
                                    @endif

                                    <span style="font-weight: 700;">
                                        {{ $organization->organization_name }}
                                    </span>

                                </div>
                            </td>

                            <td style="padding: 14px 10px; color: var(--text-secondary); max-width: 280px;">
                                {{ $organization->organization_desc ?: 'No description available.' }}
                            </td>

                            <td style="padding: 14px 10px;">
                                <span style="padding: 4px 10px; border-radius: 999px; background: var(--bg-secondary); font-size: 12px; font-weight: 600;">
                                    {{ $organization->charities_count }}
                                </span>
                            </td>

                            <td style="padding: 14px 10px;">
                                <div style="display: flex; justify-content: center; gap: 8px;">

                                    <a href="{{ route('admin.organizations.edit', $organization->organization_id) }}"
                                       class="btn-secondary-outline"
                                       style="padding: 7px 11px; text-decoration: none; font-size: 12px;">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.organizations.destroy', $organization->organization_id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this organization?');"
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
                            <td colspan="4" style="padding: 32px; text-align: center; color: var(--text-secondary);">
                                No organizations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
