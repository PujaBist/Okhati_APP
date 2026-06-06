<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestockRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestockRequestResponseController extends Controller
{
    /**
     * Get all restock requests for the authenticated patient
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $restockRequests = RestockRequest::where('user_id', $user->id)
            ->with(['pharmacy'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'pharmacy_name' => $request->pharmacy->name ?? 'Unknown Pharmacy',
                    'status' => $request->status,
                    'medicines' => $request->medicines_snapshot,
                    'requested_at' => $request->created_at->format('Y-m-d H:i:s'),
                    'responded_at' => $request->reviewed_at?->format('Y-m-d H:i:s'),
                    'patient_message' => $request->review_notes,
                    'can_respond' => $request->status === 'pending',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $restockRequests,
        ]);
    }

    /**
     * Get a specific restock request
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        
        $restockRequest = RestockRequest::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['pharmacy'])
            ->first();

        if (!$restockRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Restock request not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $restockRequest->id,
                'pharmacy_name' => $restockRequest->pharmacy->name ?? 'Unknown Pharmacy',
                'pharmacy_phone' => $restockRequest->pharmacy->phone ?? null,
                'status' => $restockRequest->status,
                'medicines' => $restockRequest->medicines_snapshot,
                'requested_at' => $restockRequest->created_at->format('Y-m-d H:i:s'),
                'responded_at' => $restockRequest->reviewed_at?->format('Y-m-d H:i:s'),
                'patient_message' => $restockRequest->review_notes,
                'can_respond' => $restockRequest->status === 'pending',
            ],
        ]);
    }

    /**
     * Patient approves the restock request
     */
    public function approve(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        
        $restockRequest = RestockRequest::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$restockRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Restock request not found or already responded',
            ], 404);
        }

        // Approve with optional message
        $restockRequest->approve($request->input('message'));

        return response()->json([
            'success' => true,
            'message' => 'You have approved the restock request. The pharmacy will contact you soon.',
            'data' => [
                'id' => $restockRequest->id,
                'status' => $restockRequest->status,
                'responded_at' => $restockRequest->reviewed_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Patient rejects the restock request
     */
    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        
        $restockRequest = RestockRequest::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$restockRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Restock request not found or already responded',
            ], 404);
        }

        // Reject with optional reason
        $restockRequest->reject($request->input('reason'));

        return response()->json([
            'success' => true,
            'message' => 'You have declined the restock request.',
            'data' => [
                'id' => $restockRequest->id,
                'status' => $restockRequest->status,
                'responded_at' => $restockRequest->reviewed_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
