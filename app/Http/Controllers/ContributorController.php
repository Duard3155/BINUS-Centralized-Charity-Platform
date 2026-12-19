<?php

namespace App\Http\Controllers;

use App\Models\Contributor;
use App\Models\Charity;
use App\Models\Student;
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

    public function paymentPage(string $id)
    {
        $charity = Charity::with('organization')->findOrFail($id);
        $student = request()->user('student');

        $breadcrumbs = [
            [
                'label' => $charity->charity_name,
                'url' => route('charities.details', $charity->charity_id),
            ],
            [
                'label' => 'Payment',
                'url' => route('charities.payment', $charity->charity_id),
            ],
        ];

        return view('Payment', compact('charity', 'student', 'breadcrumbs'));
    }

    public function processPayment(Request $request, string $id)
    {
        $charity = Charity::findOrFail($id);

        $validated = $request->validate([
            'contributed_fund' => 'required|numeric|min:1000|max:9999999999999.99',
            'payment_method' => 'required|in:Bank Transfer,E-Wallet,QRIS',
        ]);

        // Get the authenticated student
        $student = $request->user('student');

        $contributor = DB::transaction(function () use ($validated, $charity, $student) {
            $contributor = Contributor::create([
                'student_id' => $student->student_id,
                'charity_id' => $charity->charity_id,
                'contributed_fund' => $validated['contributed_fund'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid', // Simulated instant payment for demo
            ]);

            $this->updateCharityTotal($charity->charity_id);

            return $contributor;
        });

        return redirect()->route('contributions.receipt', $contributor->contribution_id);
    }

    public function receipt(string $id)
    {
        $contributor = Contributor::with(['student', 'charity.organization'])
            ->where('student_id', request()->user('student')->student_id)
            ->findOrFail($id);

        $breadcrumbs = [
            [
                'label' => $contributor->charity->charity_name,
                'url' => route('charities.details', $contributor->charity->charity_id),
            ],
            [
                'label' => 'Receipt',
                'url' => route('contributions.receipt', $contributor->contribution_id),
            ],
        ];

        return view('PaymentSuccess', compact('contributor', 'breadcrumbs'));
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
