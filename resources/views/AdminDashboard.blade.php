
@extends('layouts.master')

@section('title', 'Admin Dashboard - Charity Hub')

@section('content')
<div class="pay-wrapper">

    {{-- HEADER --}}
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">

        <div class="dashboard-heading" style="margin-bottom: 0;">
            <h2>Admin Dashboard</h2>
            <p>Welcome back, {{ auth('admin')->user()->admin_name }}. Manage your charity platform here.</p>
        </div>

        {{-- LOGOUT BUTTON --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="btn-secondary-outline"
                style="color: #DC2626; border-color: #DC2626;"
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>
        </form>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #DCFCE7; color: #15803D; font-size: 14px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 14px; font-weight: 600;">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="pay-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 24px;">

        {{-- TOTAL CHARITIES --}}
        <div class="pay-card">
            <div style="display: flex; align-items: center; gap: 14px;">

                <div style="width: 48px; height: 48px; flex-shrink: 0; border-radius: 12px; background: rgba(37, 99, 235, 0.12); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>

                <div>
                    <p style="font-size: 13px; color: var(--text-secondary);">
                        Total Charities
                    </p>

                    <h2 style="font-size: 26px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                        {{ $charityCount }}
                    </h2>
                </div>

            </div>

            <a href="{{ route('admin.charities.index') }}"
               style="display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding-top: 14px; border-top: 1px solid var(--border-color); color: #2563EB; font-size: 13px; font-weight: 600; text-decoration: none;">

                Manage Charities
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        {{-- TOTAL ORGANIZATIONS --}}
        <div class="pay-card">
            <div style="display: flex; align-items: center; gap: 14px;">

                <div style="width: 48px; height: 48px; flex-shrink: 0; border-radius: 12px; background: rgba(22, 163, 74, 0.12); color: #16A34A; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div>
                    <p style="font-size: 13px; color: var(--text-secondary);">
                        Total Organizations
                    </p>

                    <h2 style="font-size: 26px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                        {{ $organizationCount }}
                    </h2>
                </div>

            </div>

            <a href="{{ route('admin.organizations.index') }}"
               style="display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding-top: 14px; border-top: 1px solid var(--border-color); color: #16A34A; font-size: 13px; font-weight: 600; text-decoration: none;">

                Manage Organizations
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>

    {{-- MANAGEMENT SECTION --}}
    <div class="dashboard-heading" style="margin-bottom: 16px;">
        <h2>Platform Management</h2>
        <p>Manage the charities and organizations available on Charity Hub.</p>
    </div>

    <div class="pay-grid" style="grid-template-columns: 1fr 1fr;">

        {{-- CHARITY MANAGEMENT --}}
        <div class="pay-card">

            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">

                <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(37, 99, 235, 0.12); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div>
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--text-primary);">
                        Charity Management
                    </h3>

                    <p style="font-size: 12px; color: var(--text-secondary);">
                        Manage charity campaigns
                    </p>
                </div>

            </div>

            <p style="font-size: 13px; line-height: 1.6; color: var(--text-secondary); margin-bottom: 20px;">
                Create new charity campaigns, update existing information,
                and remove campaigns when necessary.
            </p>

            <div style="display: flex; flex-wrap: wrap; gap: 10px;">

                <a href="{{ route('admin.charities.index') }}"
                   class="btn-primary-blue"
                   style="flex: 1; text-align: center; text-decoration: none;">

                    <i class="fa-solid fa-list"></i>
                    View Charities
                </a>

                <a href="{{ route('admin.charities.create') }}"
                   class="btn-secondary-outline"
                   style="flex: 1; text-align: center; text-decoration: none;">

                    <i class="fa-solid fa-plus"></i>
                    Add Charity
                </a>

            </div>

        </div>

        {{-- ORGANIZATION MANAGEMENT --}}
        <div class="pay-card">

            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">

                <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(22, 163, 74, 0.12); color: #16A34A; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div>
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--text-primary);">
                        Organization Management
                    </h3>

                    <p style="font-size: 12px; color: var(--text-secondary);">
                        Manage registered organizations
                    </p>
                </div>

            </div>

            <p style="font-size: 13px; line-height: 1.6; color: var(--text-secondary); margin-bottom: 20px;">
                Add organizations, update their details and logos,
                and manage their association with charity campaigns.
            </p>

            <div style="display: flex; flex-wrap: wrap; gap: 10px;">

                <a href="{{ route('admin.organizations.index') }}"
                   class="btn-primary-blue"
                   style="flex: 1; text-align: center; text-decoration: none;">

                    <i class="fa-solid fa-list"></i>
                    View Organizations
                </a>

                <a href="{{ route('admin.organizations.create') }}"
                   class="btn-secondary-outline"
                   style="flex: 1; text-align: center; text-decoration: none;">

                    <i class="fa-solid fa-plus"></i>
                    Add Organization
                </a>

            </div>

        </div>

    </div>

</div>
@endsection
