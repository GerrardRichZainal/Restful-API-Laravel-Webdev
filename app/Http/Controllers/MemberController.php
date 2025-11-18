<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource (GET /api/members).
     */
    public function index()
    {
        return response()->json(Member::all(), 200);
    }

    /**
     * Store a newly created resource in storage (POST /api/members).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:members|max:50',
            'name'       => 'required|max:255',
            'email'      => 'required|email|unique:members|max:255',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Member added successfully',
            'data'    => $member,
        ], 201);
    }

    /**
     * Display the specified resource (GET /api/members/{id}).
     * Laravel Route Model Binding → otomatis 404 jika tidak ada.
     */
    public function show(Member $member)
    {
        return response()->json($member, 200);
    }

    /**
     * Update the specified resource in storage (PATCH /api/members/{id}).
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'student_id' => [
                'sometimes',
                'max:50',
                Rule::unique('members')->ignore($member->id),
            ],
            'name'  => 'sometimes|max:255',
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('members')->ignore($member->id),
            ],
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Member updated successfully',
            'data'    => $member,
        ], 200);
    }

    /**
     * Remove the specified resource from storage (DELETE /api/members/{id}).
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return response()->json(null, 204);
    }
}
