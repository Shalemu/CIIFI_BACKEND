<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DonationController extends Controller
{
    /**
     * Display a listing of the donations.
     */
    public function index()
    {
        $donations = Donation::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Donation list retrieved successfully.',
            'data' => $donations
        ], 200);
    }

    /**
     * Store a newly created donation in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'amount'          => 'required|numeric|min:1',
            'payment_method'  => 'required|string|in:Cash,Bank Transfer,Mobile Money',
            'message'         => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $donation = Donation::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Donation created successfully.',
            'data' => $donation
        ], 201);
    }

    /**
     * Display the specified donation.
     */
    public function show($id)
    {
        $donation = Donation::find($id);

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Donation not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $donation
        ], 200);
    }

    /**
     * Update the specified donation.
     */
    public function update(Request $request, $id)
    {
        $donation = Donation::find($id);

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Donation not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'            => 'sometimes|required|string|max:255',
            'amount'          => 'sometimes|required|numeric|min:1',
            'payment_method'  => 'sometimes|required|string|in:Cash,Bank Transfer,Mobile Money',
            'message'         => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $donation->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Donation updated successfully.',
            'data' => $donation
        ], 200);
    }

    /**
     * Remove the specified donation.
     */
    public function destroy($id)
    {
        $donation = Donation::find($id);

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Donation not found.'
            ], 404);
        }

        $donation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Donation deleted successfully.'
        ], 200);
    }
}
