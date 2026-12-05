<?php

namespace App\Http\Controllers;

use App\Models\Charity;
use Illuminate\Http\Request;

class CharityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $charities = Charity::with([
            'organization',
            'contributors.student'
        ])->get();
        return response()->json($charities);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|integer|exists:organizations,organization_id',
            'charity_name' => 'required|string|max:255',
            'charity_type' => 'required|string|max:255',
            'charity_website' => 'nullable|url|max:255',
            'charity_desc' => 'nullable|string',
            'charity_date_start' => 'required|date_format:Y-m-d',
            'charity_date_end' => 'required|date_format:Y-m-d',
            'charity_hero' => 'nullable|string|max:255',
            'charity_target_fund' => 'required|numeric|min:0|max:9999999999999.99|decimal:0,2',
        ]);

        $validated['charity_total_fund'] = 0;

        $charity = Charity::create($validated);

        return response()->json($charity, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $charity = Charity::with([
            'organization',
            'contributors.student'
        ])->findOrFail($id);
        return response()->json($charity);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $charity = Charity::findOrFail($id);

        $validated = $request->validate([
            'organization_id' => 'sometimes|required|integer|exists:organizations,organization_id',
            'charity_name' => 'sometimes|required|string|max:255',
            'charity_type' => 'sometimes|required|string|max:255',
            'charity_website' => 'sometimes|nullable|url|max:255',
            'charity_desc' => 'sometimes|nullable|string',
            'charity_date_start' => 'sometimes|required|date_format:Y-m-d',
            'charity_date_end' => 'sometimes|required|date_format:Y-m-d',
            'charity_hero' => 'sometimes|nullable|string|max:255',
            'charity_target_fund' => 'sometimes|required|numeric|min:0|max:9999999999999.99|decimal:0,2',
        ]);

        $charity->update($validated);

        return response()->json($charity);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $charity = Charity::findOrFail($id);

        if ($charity->contributors()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a charity with existing contributions.'
            ], 409);
        }

        $charity->delete();

        return response()->json([
            'message' => 'Charity deleted successfully'
        ]);
    }

    // Display the charity dashboard (also handles the search bar)
    public function dashboard(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $charities = Charity::with('organization')
            ->when($keyword !== '', function ($query) use ($keyword) {

                $query->where(function ($q) use ($keyword) {
                    $q->where('charity_name', 'LIKE', "%{$keyword}%")
                      ->orWhere('charity_desc', 'LIKE', "%{$keyword}%")
                      ->orWhere('charity_type', 'LIKE', "%{$keyword}%")
                      ->orWhereHas('organization', function ($org) use ($keyword) {
                          $org->where('organization_name', 'LIKE', "%{$keyword}%");
                      });
                });
            })->latest()->get();

        $breadcrumbs = [];

        return view('Dashboard', compact('charities', 'breadcrumbs', 'keyword'));
    }

    // display individual charity details page
    public function details(string $id){
        $charity = Charity::with([
            'organization',
            'contributors.student'
        ])->findOrFail($id);

        $breadcrumbs = [
            [
                'label' => $charity->charity_name,
                'url' => route('charities.details', $charity->charity_id)
            ]
        ];

        return view('CharityDetails', compact('charity', 'breadcrumbs'));
    }
}
