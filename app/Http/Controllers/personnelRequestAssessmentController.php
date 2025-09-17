<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PersonnelRequestAssessment;
use App\Models\AdminRequestAssessment;
use App\Models\NeedMaterialsOrSkilledPersonnels;
use Illuminate\Support\Facades\Storage;
use App\Models\DocumentationImage;
use App\Models\WorkReviewStatus;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Notifications\NewCompletedWork;
use App\Notifications\NewWorkStatus;

class personnelRequestAssessmentController extends Controller
{
    public function store(Request $request)
{
    if ($request->startpending === '1') {
        PersonnelRequestAssessment::where('ara_id', $request->ara_id)
            ->update([
                'status' => 'inprogresswork',
                'start_date' => $request->start_date ?? null,
                'end_date' => $request->end_date ?? null,
                'remarks' => $request->remarks ?? null,
            ]);
    } else {
        // Create the PersonnelRequestAssessment record
        $personnelRequestAssessment = PersonnelRequestAssessment::create($request->all());

        // Update the AdminRequestAssessment record
        AdminRequestAssessment::where('id', $request->ara_id)
            ->update(['is_personnel_assess' => true]);

        if ($request->input('markstartpending') === '1') {
            PersonnelRequestAssessment::where('id', $request->ara_id)
                ->where('status', 'pendingwork')
                ->update(['pending_start' => true]);
        }

        // Create WorkReviewStatus only if status is not 'inprogresswork'
        if ($request->input('status') !== 'inprogresswork' || $request->input('status') !== 'pendingwork') {
            WorkReviewStatus::create([
                'pra_id' => $personnelRequestAssessment->id,
            ]);
        }

        // Fetch AdminRequestAssessment
        $adminRequestAssessment = AdminRequestAssessment::find($request->ara_id);
        if (!$adminRequestAssessment) {
            return redirect()->back()->with('error', 'Admin request assessment not found.');
        }

        // Fetch relevant users
        $users = User::nonPending()
            ->where(function ($query) use ($adminRequestAssessment, $request) {
                $query->whereIn('user_type', ['admin', 'staff'])
                    ->orWhere('id', $adminRequestAssessment->personnel_id)
                    ->orWhere('id', $request->sr_id);
            })
            ->get()
            ->unique('id');

        // Send notification if personnel request assessment exists
        if ($personnelRequestAssessment) {
            Notification::send($users, new NewWorkStatus($personnelRequestAssessment));
        }
    }

    return redirect()->back()->with('success', 'Assessment processed successfully.');
}



    public function pendingMaterialsNeed(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'ara_id' => 'required|integer|exists:admin_request_assessments,id',
            'need_type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
        ]);

        // Create the record in the database
        NeedMaterialsOrSkilledPersonnels::create([
            'ara_id' => $validatedData['ara_id'],
            'need_type' => $validatedData['need_type'],
            'description' => $validatedData['description'],
            'quantity' => $validatedData['quantity'],
            'unit' => $validatedData['unit'],
        ]);

        // Return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Need added successfully.',
        ]);
    }

    public function uploadEvaluateImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'pra_id' => 'required|integer|exists:personnel_request_assessments,id',
            'remarks' => 'required|string|in:before,after',
        ]);

        $image = $request->file('image');
        $path = $image->store('public/evaluate_images');

        $documentationImage = DocumentationImage::firstOrNew(['pra_id' => $request->pra_id]);

        if ($request->remarks === 'before') {
            $beforeImages = json_decode($documentationImage->before_image_path, true) ?? [];
            $beforeImages[] = $path;
            $documentationImage->before_image_path = json_encode($beforeImages);
        } else if ($request->remarks === 'after') {
            $afterImages = json_decode($documentationImage->after_image_path, true) ?? [];
            $afterImages[] = $path;
            $documentationImage->after_image_path = json_encode($afterImages);
        }

        $documentationImage->save();

        return response()->json(['path' => Storage::url($path)]);
    }

    public function completeWork(Request $request)
    {
        // Validate that pra_id exists and is an integer.
        $request->validate([
            'pra_id' => 'required|integer|exists:personnel_request_assessments,id',
            'sr_id' => 'required|integer|exists:users,id',
            'personnel_id' => 'required|integer|exists:users,id',
        ]);

        // Update the 'is_completed' field to true for the given pra_id
        $update = PersonnelRequestAssessment::where('id', $request->pra_id)
            ->update([
                'status' => 'completedwork',
                'remarks' => $request->complete_remarks,
                'end_date' => $request->end_date,
            ]);
        $create = WorkReviewStatus::create([
            'pra_id' => $request->pra_id,
        ]);
        // If update is successful, return a JSON response
        if ($update && $create) {
            // Fetch all relevant users
            $personnelRequestAssessment = PersonnelRequestAssessment::find($request->pra_id);
            $users = User::nonPending()
                ->where(function ($query) use ($request) {
                    $query->whereIn('user_type', ['admin', 'staff'])
                        ->orWhere('id', $request->personnel_id)
                        ->orWhere('id', $request->sr_id);
                })
                ->get()
                ->unique('id');
            // Send notification
            Notification::send($users, new NewCompletedWork($personnelRequestAssessment));

            return response()->json([
                'success' => true,
                'message' => 'Work completed successfully.',
            ]);
        } else {
            // In case something goes wrong (e.g., no row found)
            return response()->json([
                'success' => false,
                'message' => 'Failed to update the work status.',
            ], 500);
        }
    }
}
