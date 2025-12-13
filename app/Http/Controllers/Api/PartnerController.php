<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PartnerResource;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PartnerController extends Controller
{
    /**
     * Display a listing of partners (protected).
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return response()->json([
            'success' => true,
            'data' => PartnerResource::collection($partners)
        ], 200);
    }

    /**
     * Store a newly created partner (public).
     */
   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'organization_name' => 'required|string|max:255',
        'contact_or_email' => 'required|string|max:255',
        'short_description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

    // Handle image upload
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('partners', 'public'); // stored in storage/app/public/partners
        $data['image'] = $path;
    }

    $partner = Partner::create($data);

    // Return full image URL if exists
    $partnerData = [
        'id' => $partner->id,
        'organization_name' => $partner->organization_name,
        'contact_or_email' => $partner->contact_or_email,
        'short_description' => $partner->short_description,
        'image' => $partner->image ? asset('storage/'.$partner->image) : null,
        'created_at' => $partner->created_at,
        'updated_at' => $partner->updated_at,
    ];

    return response()->json([
        'success' => true,
        'message' => 'Partner registered successfully',
        'data' => $partnerData
    ], 201);
}

    /**
     * Display the specified partner (protected).
     */
    public function show(Partner $partner)
    {
        return response()->json([
            'success' => true,
            'data' => new PartnerResource($partner)
        ], 200);
    }

    /**
     * Update the specified partner (protected).
     */
    public function update(Request $request, Partner $partner)
    {
        $validator = Validator::make($request->all(), [
            'organization_name' => 'required|string|max:255',
            'contact_or_email' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($partner->image && Storage::disk('public')->exists($partner->image)) {
                Storage::disk('public')->delete($partner->image);
            }
            $data['image'] = $request->file('image')->store('partners', 'public');
        }

        $partner->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Partner updated successfully',
            'data' => new PartnerResource($partner)
        ], 200);
    }

    /**
     * Remove the specified partner (protected).
     */
    public function destroy(Partner $partner)
    {
        if ($partner->image && Storage::disk('public')->exists($partner->image)) {
            Storage::disk('public')->delete($partner->image);
        }

        $partner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Partner deleted successfully'
        ], 200);
    }
}
