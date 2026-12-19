<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Charity;
use App\Models\Organization;

class AdminController extends Controller
{
    // ADMIN DASHBOARD

    public function dashboard()
    {
        return view('AdminDashboard', [
            'charityCount' => Charity::count(),
            'organizationCount' => Organization::count(),
        ]);
    }

    // CHARITY MANAGEMENT

    public function charities()
    {
        $charities = Charity::with('organization')
            ->latest()
            ->get();

        return view('admin.Charities', compact('charities'));
    }

    public function createCharity()
    {
        $organizations = Organization::orderBy('organization_name')->get();

        return view('admin.CreateCharity', compact('organizations'));
    }

    public function storeCharity(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,organization_id',
            'charity_name' => 'required|string|max:255',
            'charity_type' => 'required|string|max:255',
            'charity_desc' => 'nullable|string',
            'charity_date_start' => 'required|date',
            'charity_date_end' => 'required|date|after_or_equal:charity_date_start',
            'charity_target_fund' => 'required|numeric|min:0',
            'charity_hero_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('charity_hero_file')) {
            $validated['charity_hero'] = $request->file('charity_hero_file')
                ->store('charities', 'public');
        }

        unset($validated['charity_hero_file']);

        $validated['charity_total_fund'] = 0;

        Charity::create($validated);

        return redirect()
            ->route('admin.charities.index')
            ->with('success', 'Charity created successfully.');
    }

    public function editCharity($id)
    {
        $charity = Charity::findOrFail($id);
        $organizations = Organization::orderBy('organization_name')->get();

        return view('admin.EditCharity', compact('charity', 'organizations'));
    }

    public function updateCharity(Request $request, $id)
    {
        $charity = Charity::findOrFail($id);

        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,organization_id',
            'charity_name' => 'required|string|max:255',
            'charity_type' => 'required|string|max:255',
            'charity_desc' => 'nullable|string',
            'charity_date_start' => 'required|date',
            'charity_date_end' => 'required|date|after_or_equal:charity_date_start',
            'charity_target_fund' => 'required|numeric|min:0',
            'charity_hero_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('charity_hero_file')) {
            $validated['charity_hero'] = $request->file('charity_hero_file')
                ->store('charities', 'public');
        }

        unset($validated['charity_hero_file']);

        // Keep the existing charity_total_fund.
        $charity->update($validated);

        return redirect()
            ->route('admin.charities.index')
            ->with('success', 'Charity updated successfully.');
    }

    public function destroyCharity($id)
    {
        $charity = Charity::findOrFail($id);

        if ($charity->contributors()->exists()) {
            return back()->with(
                'error',
                'This charity cannot be deleted because it has contribution records.'
            );
        }

        $charity->delete();

        return redirect()
            ->route('admin.charities.index')
            ->with('success', 'Charity deleted successfully.');
    }

    // ORGANIZATION MANAGEMENT

    public function organizations()
    {
        $organizations = Organization::withCount('charities')
            ->orderBy('organization_name')
            ->get();

        return view('admin.Organizations', compact('organizations'));
    }

    public function createOrganization()
    {
        return view('admin.CreateOrganization');
    }

    public function storeOrganization(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_desc' => 'nullable|string',
            'organization_logo_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('organization_logo_file')) {
            $validated['organization_logo'] = $request->file('organization_logo_file')
                ->store('organizations', 'public');
        }

        unset($validated['organization_logo_file']);

        Organization::create($validated);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization created successfully.');
    }

    public function editOrganization($id)
    {
        $organization = Organization::findOrFail($id);

        return view('admin.EditOrganization', compact('organization'));
    }

    public function updateOrganization(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_desc' => 'nullable|string',
            'organization_logo_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('organization_logo_file')) {
            $validated['organization_logo'] = $request->file('organization_logo_file')
                ->store('organizations', 'public');
        }

        unset($validated['organization_logo_file']);

        $organization->update($validated);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization updated successfully.');
    }

    public function destroyOrganization($id)
    {
        $organization = Organization::findOrFail($id);

        if ($organization->charities()->exists()) {
            return back()->with(
                'error',
                'This organization cannot be deleted while it still has charities.'
            );
        }

        $organization->delete();

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization deleted successfully.');
    }
}
