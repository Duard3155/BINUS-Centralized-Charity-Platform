
@extends('layouts.master')

@section('title', 'Edit Organization - Charity Hub')

@section('content')
<div class="pay-wrapper">

    <div class="dashboard-heading" style="margin-bottom: 24px;">
        <h2>Edit Organization</h2>
        <p>Update the information for {{ $organization->organization_name }}.</p>
    </div>

    @if($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 8px; background: #FEE2E2; color: #B91C1C; font-size: 13px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="pay-card">

        <form action="{{ route('admin.organizations.update', $organization->organization_id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="pay-form-group">
                <label class="pay-label" for="organization_name">Organization Name</label>
                <input type="text"
                       name="organization_name"
                       id="organization_name"
                       value="{{ old('organization_name', $organization->organization_name) }}"
                       class="pay-input" required>
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="organization_desc">Description</label>
                <textarea name="organization_desc"
                          id="organization_desc"
                          class="pay-input"
                          rows="5"
                          style="resize: vertical;">{{ old('organization_desc', $organization->organization_desc) }}</textarea>
            </div>

            {{-- CURRENT LOGO --}}
            <div class="pay-form-group">
                <label class="pay-label">Current Organization Logo</label>

                @if($organization->organization_logo)
                    <div style="padding: 12px; display: inline-flex; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px;">
                        <img
                            src="{{ asset('storage/' . $organization->organization_logo) }}"
                            alt="{{ $organization->organization_name }}"
                            style="width: 120px; height: 120px; object-fit: contain;"
                        >
                    </div>
                @else
                    <p style="font-size: 13px; color: var(--text-secondary);">
                        No logo uploaded.
                    </p>
                @endif
            </div>

            <div class="pay-form-group">
                <label class="pay-label" for="organization_logo_file">Upload New Logo</label>
                <input type="file"
                       name="organization_logo_file"
                       id="organization_logo_file"
                       accept="image/*"
                       class="pay-input">

                <p style="font-size: 12px; color: var(--text-secondary); margin-top: 5px;">
                    Leave empty to keep the current logo.
                </p>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px;">

                <button type="submit" class="btn-primary-blue">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>

                <a href="{{ route('admin.organizations.index') }}"
                   class="btn-secondary-outline"
                   style="text-decoration: none;">
                    Cancel
                </a>

            </div>

        </form>

    </div>
</div>
@endsection
