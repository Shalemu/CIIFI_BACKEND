<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    // Display all volunteers
    public function index()
    {
        $volunteers = Volunteer::latest()->get();
        return view('volunteers.index', compact('volunteers'));
    }

    // Show form to create new volunteer
    public function create()
    {
        return view('volunteers.create');
    }

    // Store new volunteer
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email',
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        Volunteer::create($request->only(['name', 'email', 'phone_number', 'description']));

        return redirect()->route('volunteers.index')->with('success', 'Volunteer added successfully.');
    }

    // Show form to edit volunteer
    public function edit(Volunteer $volunteer)
    {
        return view('volunteers.edit', compact('volunteer'));
    }

    // Update volunteer
    public function update(Request $request, Volunteer $volunteer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email,' . $volunteer->id,
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $volunteer->update($request->only(['name', 'email', 'phone_number', 'description']));

        return redirect()->route('volunteers.index')->with('success', 'Volunteer updated successfully.');
    }

    // Delete volunteer
    public function destroy(Volunteer $volunteer)
    {
        $volunteer->delete();
        return redirect()->route('volunteers.index')->with('success', 'Volunteer deleted successfully.');
    }
}
