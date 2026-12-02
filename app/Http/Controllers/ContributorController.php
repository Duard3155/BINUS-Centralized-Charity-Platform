<?php

namespace App\Http\Controllers;

use App\Models\Contributor;
use App\Models\Charity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContributorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contributors = Contributor::with([
            'student',
            'charity'
        ])->get();
        return response()->json($contributors);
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
            'student_id' => 'required|integer|exists:students,student_id',
            'charity_id' => 'required|integer|exists:charities,charity_id',
            'contributed_fund' => 'required|numeric|min:0.01|max:9999999999999.99|decimal:0,2',
            'payment_status' => 'sometimes|required|in:pending,paid,failed',
            'payment_method' => 'nullable|string|max:255',
        ]);

        $validated['payment_status'] =
            $validated['payment_status'] ?? 'pending';

        return DB::transaction(function () use ($validated) {
            $contributor = Contributor::create($validated);

            $this->updateCharityTotal($contributor->charity_id);

            return response()->json(
                $contributor->load(['student', 'charity']),
                201
            );
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contributor = Contributor::with([
            'student',
            'charity'
        ])->findOrFail($id);

        return response()->json($contributor);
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
        $validated = $request->validate([
            'student_id' => 'sometimes|required|integer|exists:students,student_id',
            'charity_id' => 'sometimes|required|integer|exists:charities,charity_id',
            'contributed_fund' => 'sometimes|required|numeric|min:0.01|max:9999999999999.99|decimal:0,2',
            'payment_status' => 'sometimes|required|in:pending,paid,failed',
            'payment_method' => 'sometimes|nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $contributor = Contributor::findOrFail($id);

            $oldCharityId = $contributor->charity_id;

            $contributor->update($validated);

            $this->updateCharityTotal($oldCharityId);

            if ($oldCharityId != $contributor->charity_id) {
                $this->updateCharityTotal($contributor->charity_id);
            }

            return response()->json(
                $contributor->load(['student', 'charity'])
            );
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {
            $contributor = Contributor::findOrFail($id);

            $charityId = $contributor->charity_id;

            $contributor->delete();

            $this->updateCharityTotal($charityId);

            return response()->json([
                'message' => 'Contribution deleted successfully'
            ]);
        });
    }

    private function updateCharityTotal(int $charityId)
    {
        $total = Contributor::where('charity_id', $charityId)
            ->where('payment_status', 'paid')
            ->sum('contributed_fund');

        Charity::where('charity_id', $charityId)->update([
            'charity_total_fund' => $total
        ]);
    }
}
