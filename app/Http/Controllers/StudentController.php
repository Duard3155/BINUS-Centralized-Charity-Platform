<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('contributors.charity')->get();
        return response()->json($students);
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
            'student_name' => 'required|string|max:255',
            'student_profile' => 'nullable|string|max:255',
            'student_email' => 'required|email|max:255|unique:students,student_email',
            'password' => 'required|string|min:8|max:72',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $student = Student::create($validated);

        return response()->json($student, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with('contributors.charity')->findOrFail($id);
        return response()->json($student);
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
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'student_name' => 'sometimes|required|string|max:255',
            'student_profile' => 'sometimes|nullable|string|max:255',
            'student_email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'student_email')
                    ->ignore($student->student_id, 'student_id'),
            ],
            'password' => 'sometimes|required|string|min:8|max:72',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $student->update($validated);

        return response()->json($student);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);

        if ($student->contributors()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a student with existing contributions.'
            ], 409);
        }

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }

    /**
     * Show the student profile page.
     * There is no login yet, so the active student is picked with the demo switcher.
     */
    public function profile(Request $request)
    {
        $students = Student::orderBy('student_id')->get();

        $activeId = $request->query(
            'student_id',
            session('active_student_id', $students->first()?->student_id)
        );

        if ($request->filled('student_id')) {
            session(['active_student_id' => $activeId]);
        }

        $student = Student::with([
            'contributors' => fn ($query) => $query->latest(),
            'contributors.charity',
        ])->findOrFail($activeId);

        $totalPaid = $student->contributors
            ->where('payment_status', 'paid')
            ->sum('contributed_fund');

        $breadcrumbs = [
            [
                'label' => 'Profile',
            ],
        ];

        return view('UserProfile', compact('student', 'students', 'totalPaid', 'breadcrumbs'));
    }

    /**
     * Save changes made on the profile page.
     */
    public function updateProfile(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'student_email')->ignore($student->student_id, 'student_id'),
            ],
            'student_profile_file' => 'nullable|image|max:2048',
        ]);

        $photo = $student->student_profile;

        if ($request->hasFile('student_profile_file')) {
            $photo = $request->file('student_profile_file')->store('profiles', 'public');
        }

        $student->update([
            'student_name' => $validated['student_name'],
            'student_email' => $validated['student_email'],
            'student_profile' => $photo,
        ]);

        return redirect()
            ->route('profile', ['student_id' => $student->student_id])
            ->with('success', 'Profile updated successfully!');
    }
}
