<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VolunteerResource;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VolunteerController extends Controller
{
    /**
     * Display a listing of volunteers (protected).
     */
    public function index()
    {
        $volunteers = Volunteer::latest()->get();
        return response()->json([
            'success' => true,
            'data' => VolunteerResource::collection($volunteers)
        ]);
    }

    /**
     * Store a newly created volunteer (public).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email',
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $volunteer = Volunteer::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Volunteer registered successfully',
            'data' => new VolunteerResource($volunteer)
        ], 201);
    }

    /**
     * Display the specified volunteer (protected).
     */
    public function show(Volunteer $volunteer)
    {
        return response()->json([
            'success' => true,
            'data' => new VolunteerResource($volunteer)
        ]);
    }

    /**
     * Update the specified volunteer (protected).
     */
    public function update(Request $request, Volunteer $volunteer)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email,' . $volunteer->id,
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $volunteer->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Volunteer updated successfully',
            'data' => new VolunteerResource($volunteer)
        ]);
    }

    /**
     * Remove the specified volunteer (protected).
     */
    public function destroy(Volunteer $volunteer)
    {
        $volunteer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Volunteer deleted successfully'
        ]);
    }
}
