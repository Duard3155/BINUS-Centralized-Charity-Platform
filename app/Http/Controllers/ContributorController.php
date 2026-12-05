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

    /**
     * Show the payment page for one charity.
     */
    public function paymentPage(string $id)
    {
        $charity = Charity::with('organization')->findOrFail($id);

        $breadcrumbs = [
            [
                'label' => $charity->charity_name,
                'url' => route('charities.details', $charity->charity_id),
            ],
            [
                'label' => 'Payment',
            ],
        ];

        return view('Payment', compact('charity', 'breadcrumbs'));
    }

    /**
     * Save a donation made from the payment page.
     */
    public function processPayment(Request $request, string $id)
    {
        $charity = Charity::findOrFail($id);

        $validated = $request->validate([
            'contributed_fund' => 'required|numeric|min:1000|max:1000000000',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'message' => 'nullable|string|max:500',
            'payment_method' => 'required|in:credit_card,gopay',
        ], [
            'contributed_fund.required' => 'Please choose or enter a donation amount.',
            'contributed_fund.min' => 'The minimum donation is Rp1.000.',
            'phone.regex' => 'Please enter a valid phone number.',
            'payment_method.required' => 'Please choose how you will pay.',
        ]);

        // If the email belongs to a registered student, link the donation to them
        $student = Student::where('student_email', $validated['email'])->first();

        $methodNames = [
            'credit_card' => 'Credit/Debit Card',
            'gopay' => 'Gopay',
        ];

        DB::transaction(function () use ($validated, $charity, $student, $methodNames) {

            Contributor::create([
                'student_id' => $student?->student_id,
                'charity_id' => $charity->charity_id,
                'contributed_fund' => $validated['contributed_fund'],
                // No real payment gateway yet, so the donation is recorded as paid
                'payment_status' => 'paid',
                'payment_method' => $methodNames[$validated['payment_method']],
                'donor_first_name' => $validated['first_name'],
                'donor_last_name' => $validated['last_name'],
                'donor_email' => $validated['email'],
                'donor_phone' => $validated['phone'],
                'donor_message' => $validated['message'] ?? null,
            ]);

            $this->updateCharityTotal($charity->charity_id);
        });

        return redirect()
            ->route('charities.details', $charity->charity_id)
            ->with('success', 'Thank you, ' . $validated['first_name'] . '! Your donation has been received.');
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
