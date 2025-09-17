<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Models\SelectedService;
use App\Models\User;
use App\Notifications\NewServiceRequest;

class ServiceRequestController extends Controller
{
    /**
     * Store a newly created service request in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date_need' => 'required|date',
            'time_need' => 'required|date_format:H:i',
            'description' => 'required|string|max:500',
            'location' => 'required|string|max:500',
            'service_details' => 'nullable|array',
            'service_details.*' => 'exists:service_details,id',
            'other_service' => 'nullable|string|max:255',
        ]);

        $serviceRequest = ServiceRequest::create($request->only(['user_id', 'date_need', 'time_need', 'description', 'location']));

        if ($request->filled('service_details')) {
            foreach ($request->service_details as $serviceDetailId) {
                SelectedService::create([
                    'service_request_id' => $serviceRequest->id,
                    'service_detail_id' => $serviceDetailId,
                ]);
            }
        }

        if ($request->filled('other_service')) {
            SelectedService::create([
                'service_request_id' => $serviceRequest->id,
                'other_service' => $request->other_service,
            ]);
        }

        $user = User::nonPending()
        ->where(function ($query) {
            $query->where('id', 2)
                ->orWhere('user_type', 'staff');
        })
        ->get();
        foreach ($user as $users) {
            $users->notify(new NewServiceRequest($serviceRequest));
        }

        return redirect()->back()->with('success', 'Service request created successfully.');
    }
}
