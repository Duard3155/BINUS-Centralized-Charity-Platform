
@extends('layouts.master')

@section('title', 'Create Charity - Charity Hub')

@section('content')
<div class="pay-wrapper">

    <div class="dashboard-heading" style="margin-bottom: 24px;">
        <h2>Create Charity</h2>
        <p>Add a new charity campaign to Charity Hub.</p>
    </div>

    @if($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="pay-card">

        <form action="{{ route('admin.charities.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="pay-form-group">
                <label class="pay-label" for="charity_name">Charity Name</label>
                <input type="text" name="charity_name" id="charity_name"
                       value="{{ old('charity_name') }}"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="organization_id">Organization</label>
                <select name="organization_id" id="organization_id"
                        class="pay-input" required>
                    <option value="">Select Organization</option>

                    @foreach($organizations as $organization)
                        <option value="{{ $organization->organization_id }}"
                            @selected(old('organization_id') == $organization->organization_id)>
                            {{ $organization->organization_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_type">Charity Type</label>
                <input type="text" name="charity_type" id="charity_type"
                       value="{{ old('charity_type') }}"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_desc">Description</label>
                <textarea name="charity_desc" id="charity_desc"
                          class="pay-input" rows="5"
                          style="resize: vertical;">{{ old('charity_desc') }}</textarea>
            </div>

            <div class="pay-grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">

                <div class="pay-form-group">
                    <label class="pay-label" for="charity_date_start">Start Date</label>
                    <input type="date" name="charity_date_start"
                           id="charity_date_start"
                           value="{{ old('charity_date_start') }}"
                           class="pay-input" required>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label" for="charity_date_end">End Date</label>
                    <input type="date" name="charity_date_end"
                           id="charity_date_end"
                           value="{{ old('charity_date_end') }}"
                           class="pay-input" required>
                </div>

            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_target_fund">Target Fund (Rp)</label>
                <input type="number" name="charity_target_fund"
                       id="charity_target_fund"
                       value="{{ old('charity_target_fund') }}"
                       min="0" step="0.01"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_hero_file">Charity Hero Image</label>
                <input type="file" name="charity_hero_file"
                       id="charity_hero_file"
                       accept="image/*" class="pay-input">
                <p style="font-size: 12px; color: var(--text-secondary); margin-top: 5px;">
                    Optional. Maximum file size: 2 MB.
                </p>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px;">

                <button type="submit" class="btn-primary-blue">
                    <i class="fa-solid fa-plus"></i> Create Charity
                </button>

                <a href="{{ route('admin.charities.index') }}"
                   class="btn-secondary-outline"
                   style="text-decoration: none;">
                    Cancel
                </a>

            </div>

        </form>

    </div>
</div>
@endsection
