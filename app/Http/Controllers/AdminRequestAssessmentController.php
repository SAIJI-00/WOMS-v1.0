<?php

namespace App\Http\Controllers;

use App\Models\AdminRequestAssessment;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewAssignedWork;
use App\Notifications\NewDisapprovedRequest;
use App\Notifications\NewGSUEvaluatedRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class AdminRequestAssessmentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_request_id' => 'required|exists:service_requests,id',
            'remarks' => 'required|string',
        ]);

        $serviceRequest = ServiceRequest::find($request->service_request_id);

        if ($request->exetype === 'create') {
            if ($request->type === 'approved') {
                $request->validate([
                    'personnel_id' => 'required|exists:users,id',
                    'priority_level' => 'required|string',
                    'work_complexity' => 'required|string',
                ]);

                // Create AdminRequestAssessment
                $adminRequestAssessment = AdminRequestAssessment::create($request->all());

                // Update status to 'approved'
                $serviceRequest->status = 'approved';
                $serviceRequest->save();

            } elseif ($request->type === 'disapproved') {
                $adminRequestAssessment = AdminRequestAssessment::create([
                    'service_request_id' => $request->service_request_id,
                    'remarks' => $request->remarks,
                ]);

                // Update status to 'disapproved'
                $serviceRequest->status = 'disapproved';
                $serviceRequest->save();
            }
            $user = User::nonPending()
            ->where(function ($query) {
                $query->where('id', 1);
                if(Auth::user()->user_type === 'staff') {
                    $query->orWhere('id', Auth::user()->id);
                }
            }) ->get();
            Notification::send($user,new NewGSUEvaluatedRequest($adminRequestAssessment));
        } else if ($request->exetype === 'update') {
            $adminRequestAssessment = AdminRequestAssessment::where('service_request_id', $request->service_request_id)->first();
            if ($adminRequestAssessment) {
                if ($request->type === 'approved') {
                    $request->validate([
                        'personnel_id' => 'required|exists:users,id',
                        'priority_level' => 'required|string',
                        'work_complexity' => 'required|string',
                    ]);

                    $adminRequestAssessment->update([
                        'personnel_id' => $request->personnel_id,
                        'priority_level' => $request->priority_level,
                        'work_complexity' => $request->work_complexity,
                        'remarks' => $request->remarks,
                    ]);

                    // Fetch users for notification
                    $users = User::nonPending()
                    ->where(function ($query) use ($request, $serviceRequest) {
                        $query->whereIn('user_type', ['admin', 'staff']) // All admins & staff
                            ->orWhere('id', $request->personnel_id) // Assigned personnel
                            ->orWhere('id', $serviceRequest->user_id); // Requester
                    })
                    ->get()
                    ->unique('id');

                    // Send notification
                    Notification::send($users, new NewAssignedWork($adminRequestAssessment));
                } elseif ($request->type === 'disapproved') {
                    $adminRequestAssessment->update([
                        'remarks' => $request->remarks,
                    ]);

                    $users = User::nonPending()
                    ->where(function ($query) use ($serviceRequest) {
                        $query->whereIn('user_type', ['admin', 'staff'])
                            ->orWhere('id', $serviceRequest->user_id);
                    })
                    ->get()
                    ->unique('id');

                    Notification::send($users, new NewDisapprovedRequest($adminRequestAssessment));
                }
            }

            // Update admin approval flag
            $serviceRequest->is_admin_approved = '1';
            $serviceRequest->save();
        }

        return redirect()->back()->with('success', 'Assessment processed successfully.');
    }
}
