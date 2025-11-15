<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VolunteerResource;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    /**
     * Display a listing of volunteers.
     */
    public function index()
    {
        $volunteers = Volunteer::latest()->get();
        return VolunteerResource::collection($volunteers);
    }

    /**
     * Store a newly created volunteer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email',
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $volunteer = Volunteer::create($request->only(['name', 'email', 'phone_number', 'description']));

        return new VolunteerResource($volunteer);
    }

    /**
     * Display the specified volunteer.
     */
    public function show(Volunteer $volunteer)
    {
        return new VolunteerResource($volunteer);
    }

    /**
     * Update the specified volunteer.
     */
    public function update(Request $request, Volunteer $volunteer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email,' . $volunteer->id,
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $volunteer->update($request->only(['name', 'email', 'phone_number', 'description']));

        return new VolunteerResource($volunteer);
    }

    /**
     * Remove the specified volunteer.
     */
    public function destroy(Volunteer $volunteer)
    {
        $volunteer->delete();

        return response()->json([
            'message' => 'Volunteer deleted successfully.'
        ]);
    }
}
