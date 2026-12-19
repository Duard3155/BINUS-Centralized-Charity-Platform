
@extends('layouts.master')

@section('title', 'Edit Charity - Charity Hub')

@section('content')
<div class="pay-wrapper">

    <div class="dashboard-heading" style="margin-bottom: 24px;">
        <h2>Edit Charity</h2>
        <p>Update the information for {{ $charity->charity_name }}.</p>
    </div>

    @if($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="pay-card">

        <form action="{{ route('admin.charities.update', $charity->charity_id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="pay-form-group">
                <label class="pay-label" for="charity_name">Charity Name</label>
                <input type="text" name="charity_name" id="charity_name"
                       value="{{ old('charity_name', $charity->charity_name) }}"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="organization_id">Organization</label>
                <select name="organization_id" id="organization_id"
                        class="pay-input" required>

                    @foreach($organizations as $organization)
                        <option value="{{ $organization->organization_id }}"
                            @selected(old('organization_id', $charity->organization_id) == $organization->organization_id)>
                            {{ $organization->organization_name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_type">Charity Type</label>
                <input type="text" name="charity_type" id="charity_type"
                       value="{{ old('charity_type', $charity->charity_type) }}"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_desc">Description</label>
                <textarea name="charity_desc" id="charity_desc"
                          class="pay-input" rows="5"
                          style="resize: vertical;">{{ old('charity_desc', $charity->charity_desc) }}</textarea>
            </div>

            <div class="pay-grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">

                <div class="pay-form-group">
                    <label class="pay-label" for="charity_date_start">Start Date</label>
                    <input type="date" name="charity_date_start"
                           id="charity_date_start"
                           value="{{ old('charity_date_start', $charity->charity_date_start?->format('Y-m-d')) }}"
                           class="pay-input" required>
                </div>

                <div class="pay-form-group">
                    <label class="pay-label" for="charity_date_end">End Date</label>
                    <input type="date" name="charity_date_end"
                           id="charity_date_end"
                           value="{{ old('charity_date_end', $charity->charity_date_end?->format('Y-m-d')) }}"
                           class="pay-input" required>
                </div>

            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_target_fund">Target Fund (Rp)</label>
                <input type="number" name="charity_target_fund"
                       id="charity_target_fund"
                       value="{{ old('charity_target_fund', $charity->charity_target_fund) }}"
                       min="0" step="0.01"
                       class="pay-input" required>
            </div>

            {{-- CURRENT IMAGE --}}
            <div class="pay-form-group">
                <label class="pay-label">Current Charity Image</label>

                @if($charity->charity_hero)
                    <img
                        src="{{ asset('storage/' . $charity->charity_hero) }}"
                        alt="{{ $charity->charity_name }}"
                        style="width: 180px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);"
                    >
                @else
                    <p style="font-size: 13px; color: var(--text-secondary);">
                        No image uploaded.
                    </p>
                @endif
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="charity_hero_file">Upload New Hero Image</label>
                <input type="file" name="charity_hero_file"
                       id="charity_hero_file"
                       accept="image/*" class="pay-input">
                <p style="font-size: 12px; color: var(--text-secondary); margin-top: 5px;">
                    Leave empty to keep the current image.
                </p>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px;">

                <button type="submit" class="btn-primary-blue">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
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
