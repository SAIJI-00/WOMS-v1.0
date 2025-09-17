<?php

namespace App\Http\Controllers;

use App\Models\WorkReviewStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WorkReviewStatusController extends Controller
{
    public function signed(Request $request)
    {
        Log::info($request->all());
        // Validate the request data
        $request->validate([
            'signed_type' => 'required|in:verified,reviewed,noted',
            'pra_id' => 'required|exists:personnel_request_assessments,id', // Assuming 'id' is passed to identify the record
        ]);

        // Find the WorkReviewStatus record
        $workReviewStatus = WorkReviewStatus::where("pra_id", $request->pra_id);

        // Update the specific date field based on the signed_type
        switch ($request->signed_type) {
            case 'verified':
                $workReviewStatus->update(['date_verified' => now()]);
                break;
            case 'reviewed':
                $workReviewStatus->update(['date_reviewed' => now()]);
                break;
            case 'noted':
                $workReviewStatus->update(['date_noted' => now()]);
                break;
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid signed type.',
                ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully.',
        ]);
    }
}
