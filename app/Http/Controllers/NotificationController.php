<?php

namespace App\Http\Controllers;

use App\Models\AdminRequestAssessment;
use App\Models\User;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function notifdetailsfetch(Request $request)
    {
        if ($request->userid !== 'N/A') {
            $data = $this->fetchUserData($request->userid);
        } elseif ($request->reqid !== 'N/A') {
            $data = $this->fetchServiceRequestData($request->reqid);
        } else {
            $data = $this->fetchAdminRequestData($request);
        }

        return response()->json($data);
    }

    private function fetchUserData($userId)
    {
        return User::with('profile')
            ->where('id', $userId)
            ->get()
            ->map(fn($user) => $this->formatUserData($user));
    }

    private function fetchServiceRequestData($reqid)
    {
        return ServiceRequest::with([
            'user.profile',
            'selectedServices.serviceDetail'])
            ->where('id', $reqid)
            ->withTrashed()
            ->get()
            ->map(fn($servicerequest) => $this->formatServiceRequestData($servicerequest));
    }

    private function fetchAdminRequestData($request)
    {
        return AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail',
            'serviceRequest.adminRequestAssessment',
            'user.profile',
            'personnelRequestAssessment.adminRequestAssessment',
            'personnelRequestAssessment.workReviewStatus',
        ])
            ->where(function ($query) use ($request) {
                if ($request->araid !== 'N/A') {
                    $query->where('id', $request->araid);
                } elseif ($request->praid !== 'N/A') {
                    $query->whereHas('personnelRequestAssessment', fn($subq) => $subq->where('id', $request->praid));
                } elseif ($request->reqid !== 'N/A') {
                    $query->whereHas('serviceRequest', fn($subq) => $subq->where('id', $request->reqid));
                }
            })
            ->get()
            ->map(fn($request) => $this->formatAdminRequestData($request));
    }

    private function formatUserData($user)
    {
        $profile = $user->profile;
        $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

        return [
            'userid' => $user->id,
            'username' => trim("{$profile->prefix} {$profile->fname} {$midInitial} {$profile->lname}"),
            'usernum' => $profile->num,
            'userdepartment' => $profile->department,
            'useremail' => $user->email,
            'usercreated_at' => $this->formatDate($user->created_at),
        ];
    }

    private function formatServiceRequestData($servicerequest)
    {
        $profile = $servicerequest->user->profile ?? null;
        // log::info($servicerequest->selectedServices);
        return [
            'id' => $servicerequest->id,
            'requester_id' => $servicerequest->user_id,
            'control_num' => $servicerequest->control_num ?? 'N/A',
            'date_need' => $this->formatDate($servicerequest->date_need),
            'time_need' => $this->formatTime($servicerequest->time_need),
            'description' => $servicerequest->description ?? 'N/A',
            'location' => $servicerequest->location ?? 'N/A',
            'requeston' => $this->formatDate($servicerequest->created_at),
            'name' => $this->formatName($profile),
            'requester_signature' => $profile?->e_signature ?? 'N/A',
            'num' => $profile?->num ?? 'N/A',
            'department' => $profile?->department ?? 'N/A',
            'selected_services' => $servicerequest->selectedServices
                ->map(fn($service) => $service->serviceDetail->service_name ?? $service->other_service ?? 'N/A')
                ->implode('/ '),
        ];
    }

    private function formatAdminRequestData($request)
    {
        $serviceRequest = $request->serviceRequest;
        $profile = $serviceRequest->user->profile ?? null;
        $personnel = $request->user->profile ?? null;
        $workReviewStatus = $request->personnelRequestAssessment->workReviewStatus ?? null;

        return [
            'id' => $request->id,
            'requester_id' => $serviceRequest?->user_id,
            'control_num' => $serviceRequest?->control_num ?? 'N/A',
            'date_need' => $this->formatDate($serviceRequest?->date_need),
            'time_need' => $this->formatTime($serviceRequest?->time_need),
            'description' => $serviceRequest?->description ?? 'N/A',
            'location' => $serviceRequest?->location ?? 'N/A',
            'requeston' => $this->formatDate($serviceRequest?->created_at),
            'name' => $this->formatName($profile),
            'requester_signature' => $profile?->e_signature ?? 'N/A',
            'num' => $profile?->num ?? 'N/A',
            'department' => $profile?->department ?? 'N/A',
            'selected_services' => $serviceRequest?->selectedServices
                ->map(fn($service) => $service->serviceDetail->service_name ?? $service->other_service ?? 'N/A')
                ->implode('/ '),
            'assignedon' => $this->formatDate($request->created_at),
            'personnel_id' => $request->personnel_id,
            'priority_level' => $request->priority_level ?? 'N/A',
            'work_complexity' => $request->work_complexity ?? 'N/A',
            'aremarks' => $request->remarks ?? 'N/A',
            'personnel_name' => $this->formatName($personnel),
            'pra_id' => $request->personnelRequestAssessment?->id ?? 'N/A',
            'start_date' => $this->formatDate($request->personnelRequestAssessment?->start_date),
            'end_date' => $this->formatDate($request->personnelRequestAssessment?->end_date),
            'status' => $request->personnelRequestAssessment?->status ?? 'N/A',
            'premarks' => $request->personnelRequestAssessment?->remarks ?? 'N/A',
            'assessment_date' => $this->formatDate($request->personnelRequestAssessment?->created_at),
            'personnel_signature' => $personnel?->e_signature ?? 'N/A',
            'complete_date' => $this->formatDate($request->personnelRequestAssessment?->updated_at),
            'reviewed_date' => $this->formatDate($workReviewStatus?->date_reviewed),
            'noted_date' => $this->formatDate($workReviewStatus?->date_noted),
            'verified_date' => $this->formatDate($workReviewStatus?->date_verified),
        ];
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';
    }

    private function formatTime($time)
    {
        return $time ? Carbon::parse($time)->format('h:i A') : 'N/A';
    }

    private function formatName($profile)
    {
        return $profile ? trim("{$profile->prefix} {$profile->fname} " . ($profile->midname ? substr($profile->midname, 0, 1) . '.' : '') . " {$profile->lname}") : 'N/A';
    }
}
