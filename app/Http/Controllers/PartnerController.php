<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /**
     * Display all partners.
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return view('partners.index', compact('partners'));
    }

    /**
     * Show form to create new partner.
     */
    public function create()
    {
        return view('partners.create');
    }

    /**
     * Store new partner in database.
     */
   public function store(Request $request)
{
    $request->validate([
        'organization_name' => 'required|string|max:255',
        'contact_or_email' => 'required|string|max:255', // ✅ match form
        'short_description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $data = $request->only(['organization_name', 'contact_or_email', 'short_description']);

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('partners', 'public');
        $data['image'] = $path;
    }

    Partner::create($data);

    return redirect()->route('partners.index')->with('success', 'Partner added successfully.');
}

    /**
     * Show edit form.
     */
    public function edit(Partner $partner)
    {
        return view('partners.edit', compact('partner'));
    }

    /**
     * Update existing partner.
     */
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'contact_or_email' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['organization_name', 'contact', 'short_description']);

        // handle image update
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($partner->image && Storage::disk('public')->exists($partner->image)) {
                Storage::disk('public')->delete($partner->image);
            }

            $path = $request->file('image')->store('partners', 'public');
            $data['image'] = $path;
        }

        $partner->update($data);

        return redirect()->route('partners.index')->with('success', 'Partner updated successfully.');
    }

    /**
     * Delete partner.
     */
    public function destroy(Partner $partner)
    {
        if ($partner->image && Storage::disk('public')->exists($partner->image)) {
            Storage::disk('public')->delete($partner->image);
        }

        $partner->delete();

        return redirect()->route('partners.index')->with('success', 'Partner deleted successfully.');
    }
}
