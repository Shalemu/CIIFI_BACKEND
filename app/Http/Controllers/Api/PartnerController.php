<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PartnerResource;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /**
     * Display a listing of partners.
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return PartnerResource::collection($partners);
    }

    /**
     * Store a newly created partner.
     */
    public function store(Request $request)
    {
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'contact_or_email' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['organization_name', 'contact_or_email', 'short_description']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('partners', 'public');
        }

        $partner = Partner::create($data);

        return new PartnerResource($partner);
    }

    /**
     * Display the specified partner.
     */
    public function show(Partner $partner)
    {
        return new PartnerResource($partner);
    }

    /**
     * Update the specified partner.
     */
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'contact_or_email' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['organization_name', 'contact_or_email', 'short_description']);

        if ($request->hasFile('image')) {
            // delete old image
            if ($partner->image && Storage::disk('public')->exists($partner->image)) {
                Storage::disk('public')->delete($partner->image);
            }
            $data['image'] = $request->file('image')->store('partners', 'public');
        }

        $partner->update($data);

        return new PartnerResource($partner);
    }

    /**
     * Remove the specified partner.
     */
    public function destroy(Partner $partner)
    {
        if ($partner->image && Storage::disk('public')->exists($partner->image)) {
            Storage::disk('public')->delete($partner->image);
        }

        $partner->delete();

        return response()->json([
            'message' => 'Partner deleted successfully.'
        ]);
    }
}
