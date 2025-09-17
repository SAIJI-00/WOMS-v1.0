<?php

namespace App\Http\Controllers;

use App\Models\ServiceDetails;
use App\Models\ServiceRequest;
use App\Models\AdminRequestAssessment;
use App\Models\PersonnelRequestAssessment;
use App\Models\Customization;
use App\Models\Materials;
use App\Models\User;
use App\Models\NeedMaterialsOrSkilledPersonnels;
use App\Models\WithdrawnMaterials;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DataController extends Controller
{
    public function account(Request $request, $userType, $tble_type)
    {
        // Validate table type
        if (!in_array($tble_type, ['pendingacc', 'activeacc'])) {
            abort(404, 'Invalid table type');
        }

        // Determine status based on table type
        $status = $tble_type === 'pendingacc' ? 'pending' : 'accept';

        // Query the data
        $data = User::select('users.*', 'profiles.*')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->where('users.user_type', '=', $userType)
            ->where('users.status', '=', $status)
            ->whereNull('users.deleted_at')
            ->get();

        // Return AJAX response
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('name', function ($row) {
                    $midInitial = $row->midname ? substr($row->midname, 0, 1) . '.' : '';
                    return $row->fname . ' ' . $midInitial . ' ' . $row->lname . ', ' . $row->prefix;
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
                })
                ->make(true);
        }

        // Return the accounts view
        return view('accounts');
    }

    public function archive(Request $request, $archivetype)
    {
        if (!in_array($archivetype, ['users', 'materials', 'services', 'customization', 'servicerequest'])) {
            abort(404, 'Invalid type');
        }

        switch ($archivetype) {
            case 'users':
                $data = User::select('users.*', 'profiles.*')
                    ->join('profiles', 'users.id', '=', 'profiles.user_id')
                    ->onlyTrashed()
                    ->get();
                break;

            case 'materials':
                $data = Materials::onlyTrashed()->get();
                break;

            case 'services':
                $data = ServiceDetails::onlyTrashed()->get();
                break;

            case 'customization':
                $data = Customization::onlyTrashed()->get();
                break;

            case 'servicerequest':
                $data = ServiceRequest::onlyTrashed()
                    ->with([
                        'user.profile',
                        'selectedServices.serviceDetail',
                        'adminRequestAssessment'
                    ])
                    ->get()
                    ->map(function ($request) {
                        $profile = $request->user->profile;
                        $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

                        $dateNeed = $request->date_need ? Carbon::parse($request->date_need)->format('M d, Y') : 'N/A';
                        $timeNeed = $request->time_need ? Carbon::parse($request->time_need)->format('h:i A') : 'N/A';
                        $createdAt = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';
                        // $deletedAt = $request->deleted_at ? Carbon::parse($request->deleted_at)->format('M d, Y') : 'N/A';

                        $selectedServices = $request->selectedServices->map(function ($service) {
                            if ($service->serviceDetail) {
                                return $service->serviceDetail->service_name;
                            } elseif (!empty($service->other_service)) {
                                return $service->other_service;
                            }
                            return 'N/A';
                        })->implode('/ ');

                        return [
                            'id' => $request->id,
                            'control_num' => $request->control_num,
                            'date_need' => $dateNeed,
                            'time_need' => $timeNeed,
                            'description' => $request->description,
                            'location' => $request->location,
                            'status' => $request->status,
                            'created_at' => $createdAt,
                            'deleted_at' => $request->deleted_at,
                            'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                            'num' => $profile->num,
                            'department' => $profile->department,
                            'selected_services' => $selectedServices,
                            'personnel_id' => optional($request->adminRequestAssessment)->personnel_id,
                            'priority_level' => optional($request->adminRequestAssessment)->priority_level,
                            'work_complexity' => optional($request->adminRequestAssessment)->work_complexity,
                            'aremarks' => optional($request->adminRequestAssessment)->remarks,
                        ];
                    });
                break;
        }

        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('deleted_at', function ($row) {
                    return isset($row['deleted_at']) && $row['deleted_at']
                        ? \Carbon\Carbon::parse($row['deleted_at'])->format('M d, Y')
                        : 'N/A';
                })
                ->make(true);
        }

        // Uncomment for debugging if needed
        // dd($data);

        return view('archive');
    }


    public function servicesdetails(Request $request)
    {
        // Query the data
        $data = ServiceDetails::whereNull('deleted_at')->get();
        // Return AJAX response
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
                })
                ->make(true);
        }
        return view('customazation.addService');
    }

    public function customization(Request $request, $category)
    {
        // Query the data
        $data = Customization::whereNull('deleted_at')
            ->where('category', $category)
            ->get();
        // Return AJAX response
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
                })
                ->make(true);
        }
        return view('customazation.requestForm');
    }

    public function servicesrequest(Request $request, $statusreq, $fetchdata)
    {
        $user = Auth::user();

        if (
            ($user->user_type === 'admin' && $user->id === 1) ||
            ($user->user_type === 'staff' && $fetchdata)
        ) {
            $data = ServiceRequest::with(['user.profile', 'selectedServices.serviceDetail', 'selectedServices.serviceDetail', 'adminRequestAssessment'])
                ->where('status', $statusreq)
                ->where('is_admin_approved', 0)
                ->get()
                ->map(function ($request) {
                    $profile = $request->user->profile;
                    $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';


                    $dateNeed = $request->date_need ? Carbon::parse($request->date_need)->format('M d, Y') : 'N/A';
                    $timeNeed = $request->time_need ? Carbon::parse($request->time_need)->format('h:i A') : 'N/A';
                    $createdAt = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';

                    $selectedServices = $request->selectedServices->map(function ($service) {
                        // Check if service has a predefined service or custom 'other_service'
                        if ($service->serviceDetail) {
                            $serviceName = $service->serviceDetail->service_name;
                        } elseif (!empty($service->other_service)) {
                            $serviceName = $service->other_service;
                        } else {
                            $serviceName = 'N/A'; // Fallback for unexpected cases
                        }
                        return $serviceName;
                    })->implode('/ ');

                    return [
                        'id' => $request->id,
                        'control_num' => $request->control_num,
                        'date_need' => $dateNeed,
                        'time_need' => $timeNeed,
                        'description' => $request->description,
                        'location' => $request->location,
                        'status' => $request->status,
                        'created_at' => $createdAt,
                        'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                        'num' => $profile->num,
                        'department' => $profile->department,
                        'selected_services' => $selectedServices,
                        //admin assessment
                        'personnel_id' => $request->adminRequestAssessment->personnel_id,
                        'priority_level' => $request->adminRequestAssessment->priority_level,
                        'work_complexity' => $request->adminRequestAssessment->work_complexity,
                        'aremarks' => $request->adminRequestAssessment->remarks,
                    ];
                });
        } else {
            $data = ServiceRequest::with(['user.profile', 'selectedServices.serviceDetail', 'selectedServices.serviceDetail'])
                ->where('status', $statusreq)
                ->where('is_admin_approved', 0)
                ->get()
                ->map(function ($request) {
                    $profile = $request->user->profile;
                    $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';


                    $dateNeed = $request->date_need ? Carbon::parse($request->date_need)->format('M d, Y') : 'N/A';
                    $timeNeed = $request->time_need ? Carbon::parse($request->time_need)->format('h:i A') : 'N/A';
                    $createdAt = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';

                    $selectedServices = $request->selectedServices->map(function ($service) {
                        // Check if service has a predefined service or custom 'other_service'
                        if ($service->serviceDetail) {
                            $serviceName = $service->serviceDetail->service_name;
                        } elseif (!empty($service->other_service)) {
                            $serviceName = $service->other_service;
                        } else {
                            $serviceName = 'N/A'; // Fallback for unexpected cases
                        }
                        return $serviceName;
                    })->implode('/ ');

                    return [
                        'id' => $request->id,
                        'control_num' => $request->control_num,
                        'date_need' => $dateNeed,
                        'time_need' => $timeNeed,
                        'description' => $request->description,
                        'location' => $request->location,
                        'created_at' => $createdAt,
                        'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                        'num' => $profile->num,
                        'department' => $profile->department,
                        'selected_services' => $selectedServices,
                    ];
                });
        }


        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.admin.pendingReq');
    }

    public function servicesrequestDisapproved(Request $request)
    {
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail', // Load selectedServices and their related serviceDetail
            'serviceRequest.adminRequestAssessment', // Load related AdminRequestAssessments for ServiceRequest
            'user.profile', // Load user profile (assuming the 'user' relationship exists)
        ])
            ->whereHas('serviceRequest', function ($query) {
                $query->where('status', 'disapproved')
                    ->where('is_admin_approved', 1);
                if (Auth::user()->user_type === 'requester') {
                    $query->where('user_id', Auth::user()->id);
                }
            })
            ->where('is_personnel_assess', '0') // assuming personnel_id references the user table
            ->get()
            ->map(function ($request) {
                $profile = $request->serviceRequest->user->profile; // Accessing the profile related to the user
                $serviceRequest = $request->serviceRequest;
                $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $dateNeed = $serviceRequest->date_need ? Carbon::parse($serviceRequest->date_need)->format('M d, Y') : 'N/A';
                $timeNeed = $serviceRequest->time_need ? Carbon::parse($serviceRequest->time_need)->format('h:i A') : 'N/A';
                $requestOn = $request->serviceRequest->created_at ? Carbon::parse($request->serviceRequest->created_at)->format('M d, Y') : 'N/A';
                $assesson = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';

                // Map selected services from the serviceRequest
                $selectedServices = $request->serviceRequest->selectedServices->map(function ($service) {
                    // Check if service has a predefined service or custom 'other_service'
                    if ($service->serviceDetail) {
                        $serviceName = $service->serviceDetail->service_name;
                    } elseif (!empty($service->other_service)) {
                        $serviceName = $service->other_service;
                    } else {
                        $serviceName = 'N/A'; // Fallback for unexpected cases
                    }
                    return $serviceName;
                })->implode('/ ');

                return [
                    'service_request_id' => $serviceRequest->id,
                    'requeston' => $requestOn,
                    'control_num' => $serviceRequest->control_num,
                    'date_need' => $dateNeed,
                    'time_need' => $timeNeed,
                    'selected_services' => $selectedServices,
                    'description' => $serviceRequest->description,
                    'location' => $serviceRequest->location,
                    'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                    'num' => $profile->num,
                    'department' => $profile->department,
                    //disapproved remarks
                    'id' => $request->id,
                    'assesson' => $assesson,
                    'remarks' => $request->remarks,
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('requestStatus.disapproved');
    }

    public function servicesrequestforRequester(Request $request, $id)
    {
        $data = ServiceRequest::with(['user.profile', 'selectedServices.serviceDetail', 'selectedServices.serviceDetail'])
            ->where('status', 'pending')
            ->where('user_id', $id)
            ->get()
            ->map(function ($request) {
                $profile = $request->user->profile;
                $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $dateNeed = $request->date_need ? Carbon::parse($request->date_need)->format('M d, Y') : 'N/A';
                $timeNeed = $request->time_need ? Carbon::parse($request->time_need)->format('h:i A') : 'N/A';
                $createdAt = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';

                $selectedServices = $request->selectedServices->map(function ($service) {
                    // Check if service has a predefined service or custom 'other_service'
                    if ($service->serviceDetail) {
                        $serviceName = $service->serviceDetail->service_name;
                    } elseif (!empty($service->other_service)) {
                        $serviceName = $service->other_service;
                    } else {
                        $serviceName = 'N/A'; // Fallback for unexpected cases
                    }
                    return $serviceName;
                })->implode('/ ');

                return [
                    'id' => $request->id,
                    'control_num' => $request->control_num,
                    'date_need' => $dateNeed,
                    'time_need' => $timeNeed,
                    'description' => $request->description,
                    'location' => $request->location,
                    'created_at' => $createdAt,
                    'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                    'num' => $profile->num,
                    'department' => $profile->department,
                    'selected_services' => $selectedServices,
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.task');
    }
    public function assignedservicerequest(Request $request)
    {
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail', // Load selectedServices and their related serviceDetail
            'serviceRequest.adminRequestAssessment', // Load related AdminRequestAssessments for ServiceRequest
            'user.profile', // Load user profile (assuming the 'user' relationship exists)
        ])
            ->whereHas('serviceRequest', function ($query) {
                $query->where('status', 'approved')
                    ->where('is_admin_approved', '1');
            })
            ->whereHas('serviceRequest', function ($query) {
                if (Auth::user()->user_type === 'requester') {
                    $query->where('user_id', Auth::user()->id);
                }
            })
            ->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
                $query->where('personnel_id', Auth::id());
            })
            ->where('is_personnel_assess', '0') // assuming personnel_id references the user table
            ->get()
            ->map(function ($request) {
                $profile = $request->serviceRequest->user->profile; // Accessing the profile related to the user
                $serviceRequest = $request->serviceRequest;
                $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $personnel = $request->user->profile;
                $midInitialp = $personnel?->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $dateNeed = $serviceRequest->date_need ? Carbon::parse($serviceRequest->date_need)->format('M d, Y') : 'N/A';
                $timeNeed = $serviceRequest->time_need ? Carbon::parse($serviceRequest->time_need)->format('h:i A') : 'N/A';
                $requestOn = $serviceRequest->created_at ? Carbon::parse($serviceRequest->created_at)->format('M d, Y') : 'Test';

                $assignedOn = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';

                // Map selected services from the serviceRequest
                $selectedServices = $request->serviceRequest->selectedServices->map(function ($service) {
                    // Check if service has a predefined service or custom 'other_service'
                    if ($service->serviceDetail) {
                        $serviceName = $service->serviceDetail->service_name;
                    } elseif (!empty($service->other_service)) {
                        $serviceName = $service->other_service;
                    } else {
                        $serviceName = 'N/A'; // Fallback for unexpected cases
                    }
                    return $serviceName;
                })->implode('/ ');

                return [
                    'id' => $request->id,
                    'service_request_id' => $serviceRequest->id,
                    'requester_id' => $serviceRequest->user_id,
                    'control_num' => $serviceRequest->control_num,
                    'date_need' => $dateNeed,
                    'time_need' => $timeNeed,
                    'description' => $serviceRequest->description,
                    'location' => $serviceRequest->location,
                    'requeston' => $requestOn,
                    'assignedOn' => $assignedOn,
                    'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                    'num' => $profile->num,
                    'department' => $profile->department,
                    'personnel_name' => $personnel
                        ? $personnel->prefix . ' ' . $personnel->fname . ' ' . $midInitialp . ' ' . $personnel->lname
                        : 'N/A',
                    //personnel assessment
                    'selected_services' => $selectedServices,
                    'priority_level' => $request->priority_level,
                    'work_complexity' => $request->work_complexity,
                    'aremarks' => $request->remarks,
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.personnel.assignedWork');
    }

    public function fetchneeds(Request $request)
    {
        $data = NeedMaterialsOrSkilledPersonnels::where('ara_id', $request->ara_id)->where('need_type', $request->need_type)->get();
        if ($request->ajax()) {
            return response()->json($data);
        }
    }


    public function fetchMaterials(Request $request)
    {
        $data = Materials::all();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
                })
                ->make(true);
        }
    }

    public function fetchWorkInProgress(Request $request, $req_type)
    {
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail',
            'serviceRequest.adminRequestAssessment',
            'user.profile',
            'personnelRequestAssessment.adminRequestAssessment',
        ])->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
            $query->where('personnel_id', Auth::id());
        })
            ->whereHas('personnelRequestAssessment', function ($query) use ($req_type) {
                $query->where('status', $req_type);
            })
            ->get()
            ->map(function ($request) {
                $profile = $request->serviceRequest->user->profile;
                $serviceRequest = $request->serviceRequest;
                $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $personnel = $request->user->profile;
                $midInitialp = $personnel?->midname ? substr($profile->midname, 0, 1) . '.' : '';

                $dateNeed = $serviceRequest->date_need ? Carbon::parse($serviceRequest->date_need)->format('M d, Y') : 'N/A';
                $timeNeed = $serviceRequest->time_need ? Carbon::parse($serviceRequest->time_need)->format('h:i A') : 'N/A';
                $requestOn = $request->serviceRequest->created_at ? Carbon::parse($request->serviceRequest->created_at)->format('M d, Y') : 'N/A';
                $assignedOn = $request->created_at ? Carbon::parse($request->created_at)->format('M d, Y') : 'N/A';
                $personnelassesment = $request->personnelRequestAssessment->created_at ? Carbon::parse($request->personnelRequestAssessment->created_at)->format('M d, Y') : 'N/A';
                $start_date = $request->personnelRequestAssessment->start_date ? Carbon::parse($request->personnelRequestAssessment->start_date)->format('M d, Y') : 'N/A';
                $end_date = $request->personnelRequestAssessment->end_date ? Carbon::parse($request->personnelRequestAssessment->end_date)->format('M d, Y') : 'N/A';

                // Map selected services from the serviceRequest
                $selectedServices = $request->serviceRequest->selectedServices->map(function ($service) {
                    // Check if service has a predefined service or custom 'other_service'
                    if ($service->serviceDetail) {
                        $serviceName = $service->serviceDetail->service_name;
                    } elseif (!empty($service->other_service)) {
                        $serviceName = $service->other_service;
                    } else {
                        $serviceName = 'N/A'; // Fallback for unexpected cases
                    }
                    return $serviceName;
                })->implode('/ ');

                return [
                    //service request
                    'id' => $request->id,
                    'requester_id' => $serviceRequest->user_id,
                    'control_num' => $serviceRequest->control_num,
                    'date_need' => $dateNeed,
                    'time_need' => $timeNeed,
                    'description' => $serviceRequest->description,
                    'location' => $serviceRequest->location,
                    'requeston' => $requestOn,
                    'name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                    'num' => $profile->num,
                    'department' => $profile->department,
                    'selected_services' => $selectedServices,
                    // admin assessment
                    'assignedOn' => $assignedOn,
                    'personnel_id' => $request->personnel_id,
                    'personnel_name' => $personnel
                        ? $personnel->prefix . ' ' . $personnel->fname . ' ' . $midInitialp . ' ' . $personnel->lname
                        : 'N/A',
                    'priority_level' => $request->priority_level,
                    'work_complexity' => $request->work_complexity,
                    'aremarks' => $request->remarks,
                    // personnel asessement
                    'pra_id' => $request->personnelRequestAssessment->id,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'premarks' => $request->personnelRequestAssessment->remarks,
                    'assessment_date' => $personnelassesment,
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.task');
    }

    public function viewWorkInProgress($id)
    {
        $data = ServiceRequest::with(['adminRequestAssessment', 'adminRequestAssessment.personnelRequestAssessment'])
            ->findOrFail($id);

        return response()->json($data);
    }

    public function fetchipwMaterials(Request $request)
    {
        $data = Materials::all()
            ->where('material_stocks', '>', 0);
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
                })
                ->make(true);
        }
    }

    public function fetchWithdrawnMaterials(Request $request)
    {
        $data = WithdrawnMaterials::with('materials')
            ->where('pra_id', $request->pra_id)
            ->get();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addColumn('material_name', function ($row) {
                    return $row->materials->material_name ?? 'N/A';
                })
                ->make(true);
        }
    }

    public function fetchWithdrawMaterialsStaffPersonnel(Request $request)
    {
        $data = WithdrawnMaterials::with([
            'personnelRequestAssessment.adminRequestAssessment.user.profile',
            'materials',
            ])
            ->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
                $query->whereHas('personnelRequestAssessment.adminRequestAssessment', function ($querys) {
                    $querys->where('personnel_id', Auth::id());
                });
            })
            ->get()
            ->map(function ($request) {
                //personnel name
                $profile = $request->personnelRequestAssessment->adminRequestAssessment->user->profile;
                $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';
                $materialname = $request->materials?->material_name?? 'N/A';
                //date formater
                $withdrawAt = $request->created_at
                    ? Carbon::parse($request->created_at)->format('M d, Y')
                    : 'N/A';
                $formatDate = fn($date) => $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';

                return [
                    'personnel_name' => $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname,
                    'material_name' => $materialname,
                    'stocks_deducted' => $request->material_deducted_stocks,
                    'material_unit' => $request->materials->material_unit,
                    'withdraw_at' => $withdrawAt,
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('manageMaterials.materials-log');
    }

    public function fetchWorkStatus(Request $request, $req_type)
    {
        $users = User::with('profile')->whereIn('id', [1, 2])->get()->keyBy('id');
        // Fetch the data with necessary relationships
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail', // Load selectedServices and related serviceDetail
            'serviceRequest.adminRequestAssessment', // Load related AdminRequestAssessments
            'user.profile', // Load user profile
            'personnelRequestAssessment.adminRequestAssessment',
            'personnelRequestAssessment.workReviewStatus', // Load PersonnelRequestAssessment relations',
        ])
            ->whereHas('personnelRequestAssessment', function ($query) use ($req_type) {
                $query->where('status', $req_type)
                    ->where('pending_start', '0');
            })
            ->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
                $query->where('personnel_id', Auth::id());
            })
            ->when(Auth::check() && Auth::user()->user_type === 'requester', function ($query) {
                $query->whereHas('serviceRequest', function ($subQuery) {
                    $subQuery->where('user_id', Auth::id());
                });
            })->get()
            ->map(function ($request) use ($users) {

                $adminProfile = $users[1]->profile ?? null;
                $gsuProfile = $users[2]->profile ?? null;

                $formatName = function ($profile) {
                    if (!$profile) return 'N/A';
                    $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';
                    $prefix = $profile->prefix ? rtrim($profile->prefix, '.') . '.' : '';
                    return trim("{$prefix} {$profile->fname} {$midInitial} {$profile->lname}");
                };

                $profile = $request->serviceRequest->user->profile;
                $personnel = $request->user->profile;
                $serviceRequest = $request->serviceRequest;
                $needs = $request->needMaterialsOrSkilledPersonnels;
                $withdrawnMaterials = $request->personnelRequestAssessment->withdrawnMaterials;

                $midInitial = $profile?->midname ? substr($profile->midname, 0, 1) . '.' : '';
                $midInitialp = $personnel?->midname ? substr($profile->midname, 0, 1) . '.' : '';

                // Safely format date fields
                $formatDate = fn($date) => $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';
                $formatTime = fn($time) => $time ? Carbon::parse($time)->format('h:i A') : 'N/A';

                $dateNeed = $serviceRequest?->date_need
                    ? Carbon::parse($serviceRequest->date_need)->format('M d, Y')
                    : 'N/A';
                $timeNeed = $serviceRequest?->time_need
                    ? Carbon::parse($serviceRequest->time_need)->format('h:i A')
                    : 'N/A';
                $requestOn = $serviceRequest?->created_at
                    ? Carbon::parse($serviceRequest->created_at)->format('M d, Y')
                    : 'N/A';
                $assignedOn = $request->created_at
                    ? Carbon::parse($request->created_at)->format('M d, Y')
                    : 'N/A';
                $completedOn = $request->personnelRequestAssessment->updated_at
                    ? Carbon::parse($request->personnelRequestAssessment->updated_at)->format('M d, Y')
                    : 'N/A';

                $personnelAssessment = $request->personnelRequestAssessment;
                $personnelAssessmentDate = $personnelAssessment?->created_at
                    ? Carbon::parse($personnelAssessment->created_at)->format('M d, Y')
                    : 'N/A';
                $startDate = $personnelAssessment?->start_date
                    ? Carbon::parse($personnelAssessment->start_date)->format('M d, Y')
                    : 'N/A';
                $endDate = $personnelAssessment?->end_date
                    ? Carbon::parse($personnelAssessment->end_date)->format('M d, Y')
                    : 'N/A';

                $workReviewStatus = $request->personnelRequestAssessment->workReviewStatus;
                // Map selected services
                $selectedServices = $serviceRequest?->selectedServices->map(function ($service) {
                    if ($service->serviceDetail) {
                        return $service->serviceDetail->service_name;
                    }
                    return $service->other_service ?: 'N/A';
                })->implode('/ ');
                return [
                    'id' => $request->id,
                    'requester_id' => $serviceRequest?->user_id,
                    'control_num' => $serviceRequest?->control_num,
                    'date_need' => $dateNeed,
                    'time_need' => $timeNeed,
                    'description' => $serviceRequest?->description,
                    'location' => $serviceRequest?->location,
                    'requeston' => $requestOn,
                    'name' => $profile
                        ? $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname
                        : 'N/A',
                    'requester_signature' => $profile->e_signature,
                    'num' => $profile?->num ?? 'N/A',
                    'department' => $profile?->department ?? 'N/A',
                    'selected_services' => $selectedServices,
                    // Admin assessment
                    'assignedon' => $assignedOn,
                    'personnel_id' => $request->personnel_id,
                    'priority_level' => $request->priority_level,
                    'work_complexity' => $request->work_complexity,
                    'aremarks' => $request->remarks,
                    // Personnel assessment
                    'pra_id' => $personnelAssessment?->id,
                    'status' => $personnelAssessment?->status,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'complete_date' => $completedOn,
                    'premarks' => $personnelAssessment?->remarks ?? 'N/A',
                    'assessment_date' => $personnelAssessmentDate,
                    'personnel_name' => $personnel
                        ? $personnel->prefix . ' ' . $personnel->fname . ' ' . $midInitialp . ' ' . $personnel->lname
                        : 'N/A',
                    'personnel_signature' => $personnel->e_signature,
                    //Work Status
                    'reviewed_date' => $formatDate($workReviewStatus?->date_reviewed),
                    'noted_date' => $formatDate($workReviewStatus?->date_noted),
                    'verified_date' => $formatDate($workReviewStatus?->date_verified),
                    //Admin and gsuhead names
                    'admin_name' => $formatName($adminProfile),
                    'gsu_name' => $formatName($gsuProfile),
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.task');
    }

    public function workReviewStatus(Request $request, $rev_type)
    {
        // Fetch the data with necessary relationships
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail',
            'serviceRequest.adminRequestAssessment',
            'user.profile',
            'personnelRequestAssessment.adminRequestAssessment',
            'personnelRequestAssessment.workReviewStatus',
        ])
            ->when(Auth::check() && Auth::user()->user_type === 'requester', function ($query) {
                $query->whereHas('serviceRequest', function ($subQuery) {
                    $subQuery->where('user_id', Auth::id());
                });
            })
            ->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
                $query->where('personnel_id', Auth::id());
            })
            ->whereHas('personnelRequestAssessment', function ($query) use ($rev_type) {
                $query->where('status', '!=', 'pendingwork') // Filtering 'status' here
                    ->whereHas('workReviewStatus', function ($subQuery) use ($rev_type) {
                        $subQuery->whereNull('date_' . $rev_type); // Filtering 'date_$rev_type' here
                    });
            })
            ->get()
            ->map(function ($request) {
                $profile = $request->serviceRequest->user->profile;
                $serviceRequest = $request->serviceRequest;

                // Safely format date fields
                $formatDate = fn($date) => $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';
                $formatTime = fn($time) => $time ? Carbon::parse($time)->format('h:i A') : 'N/A';

                $midInitial = $profile?->midname ? substr($profile->midname, 0, 1) . '.' : '';

                return [
                    'id' => $request->id,
                    'control_num' => $serviceRequest?->control_num ?? 'N/A',
                    'date_need' => $formatDate($serviceRequest?->date_need),
                    'time_need' => $formatTime($serviceRequest?->time_need),
                    'description' => $serviceRequest?->description ?? 'N/A',
                    'location' => $serviceRequest?->location ?? 'N/A',
                    'requeston' => $formatDate($serviceRequest?->created_at),
                    'name' => $profile
                        ? $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname
                        : 'N/A',
                    'num' => $profile?->num ?? 'N/A',
                    'department' => $profile?->department ?? 'N/A',
                    'selected_services' => $serviceRequest?->selectedServices->map(
                        fn($service) =>
                        $service->serviceDetail->service_name ?? $service->other_service ?? 'N/A'
                    )->implode('/ '),
                    // Admin assessment
                    'assignedOn' => $formatDate($request->created_at),
                    'priority_level' => $request->priority_level ?? 'N/A',
                    'work_complexity' => $request->work_complexity ?? 'N/A',
                    'aremarks' => $request->remarks ?? 'N/A',
                    // Personnel assessment
                    'pra_id' => $request->personnelRequestAssessment?->id ?? 'N/A',
                    'start_date' => $formatDate($request->personnelRequestAssessment?->start_date),
                    'end_date' => $formatDate($request->personnelRequestAssessment?->end_date),
                    'status' => $request->personnelRequestAssessment?->status ?? 'N/A',
                    'premarks' => $request->personnelRequestAssessment?->remarks ?? 'N/A',
                    'assessment_date' => $formatDate($request->personnelRequestAssessment?->created_at),
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.task');
    }

    public function fetchCompletedWork(Request $request)
    {
        $users = User::with('profile')->whereIn('id', [1, 2])->get()->keyBy('id');
        // Fetch the data with necessary relationships
        $data = AdminRequestAssessment::with([
            'serviceRequest.selectedServices.serviceDetail',
            'serviceRequest.adminRequestAssessment',
            'user.profile',
            'personnelRequestAssessment.adminRequestAssessment',
            'personnelRequestAssessment.workReviewStatus',
        ])
            ->when(Auth::check() && Auth::user()->user_type === 'requester', function ($query) {
                $query->whereHas('serviceRequest', function ($subQuery) {
                    $subQuery->where('user_id', Auth::id());
                });
            })
            ->when(Auth::check() && Auth::user()->user_type === 'personnel', function ($query) {
                $query->where('personnel_id', Auth::id());
            })
            ->whereHas('personnelRequestAssessment', function ($query) {
                $query->where('status', 'completedwork');
            })
            ->get()
            ->map(function ($request) use ($users) {
                $adminProfile = $users[1]->profile ?? null;
                $gsuProfile = $users[2]->profile ?? null;

                $formatName = function ($profile) {
                    if (!$profile) return 'N/A';
                    $midInitial = $profile->midname ? substr($profile->midname, 0, 1) . '.' : '';
                    $prefix = $profile->prefix ? rtrim($profile->prefix, '.') . '.' : '';
                    return trim("{$prefix} {$profile->fname} {$midInitial} {$profile->lname}");
                };
                $profile = $request->serviceRequest->user->profile;
                $serviceRequest = $request->serviceRequest;
                $personnel = $request->user->profile;

                // Safely format date fields
                $formatDate = fn($date) => $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';
                $formatTime = fn($time) => $time ? Carbon::parse($time)->format('h:i A') : 'N/A';

                $workReviewStatus = $request->personnelRequestAssessment->workReviewStatus;

                $midInitial = $profile?->midname ? substr($profile->midname, 0, 1) . '.' : '';
                $midInitialp = $personnel?->midname ? substr($profile->midname, 0, 1) . '.' : '';

                Log::error('Error fetching service counts. ' . optional($request->personnelRequestAssessment)->updated_at);

                return [
                    'id' => $request->id,
                    'requester_id' => $serviceRequest?->user_id,
                    'control_num' => $serviceRequest?->control_num ?? 'N/A',
                    'date_need' => $formatDate($serviceRequest?->date_need),
                    'time_need' => $formatTime($serviceRequest?->time_need),
                    'description' => $serviceRequest?->description ?? 'N/A',
                    'location' => $serviceRequest?->location ?? 'N/A',
                    'requeston' => $formatDate($serviceRequest?->created_at),
                    'name' => $profile
                        ? $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname
                        : 'N/A',
                    'requester_signature' => $profile->e_signature,
                    'num' => $profile?->num ?? 'N/A',
                    'department' => $profile?->department ?? 'N/A',
                    'selected_services' => $serviceRequest?->selectedServices->map(
                        fn($service) =>
                        $service->serviceDetail->service_name ?? $service->other_service ?? 'N/A'
                    )->implode('/ '),
                    // Admin assessment
                    'assignedon' => $formatDate($request->created_at),
                    'personnel_id' => $request->personnel_id,
                    'priority_level' => $request->priority_level ?? 'N/A',
                    'work_complexity' => $request->work_complexity ?? 'N/A',
                    'aremarks' => $request->remarks ?? 'N/A',
                    'personnel_name' => $personnel
                        ? $personnel->prefix . ' ' . $personnel->fname . ' ' . $midInitialp . ' ' . $personnel->lname
                        : 'N/A',
                    // Personnel assessment
                    'pra_id' => $request->personnelRequestAssessment?->id ?? 'N/A',
                    'start_date' => $formatDate($request->personnelRequestAssessment?->start_date),
                    'end_date' => $formatDate($request->personnelRequestAssessment?->end_date),
                    'status' => $request->personnelRequestAssessment?->status ?? 'N/A',
                    'premarks' => $request->personnelRequestAssessment?->remarks ?? 'N/A',
                    'assessment_date' => $formatDate($request->personnelRequestAssessment?->created_at) ?? 'N/A',
                    'personnel_signature' => $personnel->e_signature,
                    'complete_date' => $formatDate($request->personnelRequestAssessment?->updated_at) ?? 'N/A',
                    //Work Status
                    'reviewed_date' => $formatDate($workReviewStatus?->date_reviewed),
                    'noted_date' => $formatDate($workReviewStatus?->date_noted),
                    'verified_date' => $formatDate($workReviewStatus?->date_verified),
                    //Admin and gsuhead names
                    'admin_name' => $formatName($adminProfile),
                    'gsu_name' => $formatName($gsuProfile),
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('task.task');
    }
    public function summaryReport(Request $request)
    {
        $filters = [
            'month' => $request->get('month'),
            'department' => $request->get('department'),
            'personnel' => $request->get('personnel'),
            'serviceType' => $request->get('serviceType'),
            'assessmentMonth' => $request->get('assessmentMonth'),
            'workStatus' => $request->get('workStatus'),
            'completedStatus' => $request->get('completedStatus'),
        ];

        $query = PersonnelRequestAssessment::with([
            'adminRequestAssessment.serviceRequest.selectedServices.serviceDetail',
            'adminRequestAssessment.serviceRequest.adminRequestAssessment',
            'adminRequestAssessment.user.profile',
            'workReviewStatus',
        ]);

        // Apply filters based on the parameters
        if (!empty($filters['month'])) {
            $dateParts = explode('-', $filters['month']); // Ensure format is YYYY-MM
            if (count($dateParts) === 2) {
                $query->whereHas('adminRequestAssessment', function ($query) use ($dateParts) {
                    $query->whereYear('created_at', $dateParts[0])
                        ->whereMonth('created_at', $dateParts[1]);
                });
            }
        }
        if ($filters['department']) {
            $query->whereHas('adminRequestAssessment.user.profile', function ($query) use ($filters) {
                $query->where('department', '=', $filters['department']);
            });
        }
        if ($filters['personnel']) {
            $query->whereHas('adminRequestAssessment', function ($query) use ($filters) {
                $query->where('personnel_id', '=', $filters['personnel']);
            });
        }
        if ($filters['serviceType']) {
            $query->whereHas('adminRequestAssessment.serviceRequest.selectedServices.serviceDetail', function ($query) use ($filters) {
                $query->where('id', '=', $filters['serviceType']);
            });
        }
        if (!empty($filters['assessmentMonth'])) {
            $dateParts = explode('-', $filters['assessmentMonth']); // Ensure format is YYYY-MM
            if (count($dateParts) === 2) {
                $query->whereHas('adminRequestAssessment', function ($query) use ($dateParts) {
                    $query->whereYear('created_at', $dateParts[0])
                        ->whereMonth('created_at', $dateParts[1]);
                });
            }
        }
        if ($filters['workStatus']) {
            if ($filters['workStatus'] == 'inprogresswork') {
                $query->where('status', '=', 'inprogresswork');
            } elseif ($filters['workStatus'] == 'complete') {
                $query->where('status', '=', 'completedwork');
            } else {
                $query->where('status', '=', $filters['workStatus']);
            }
        }
        if (!empty($filters['completedStatus'])) {
            $dateParts = explode('-', $filters['completedStatus']); // Ensure format is YYYY-MM
            if (count($dateParts) === 2) {
                $query->whereYear('updated_at', $dateParts[0])
                    ->whereMonth('updated_at', $dateParts[1]);
            }
        }
        $data = $query->get()
            ->map(function ($request) {
                $profile = $request->adminRequestAssessment->serviceRequest->user->profile;
                $serviceRequest = $request->adminRequestAssessment->serviceRequest;
                $personnel = $request->adminRequestAssessment->user->profile;

                // Safely format date fields
                $formatDate = fn($date) => $date ? Carbon::parse($date)->format('M d, Y') : 'N/A';
                $formatTime = fn($time) => $time ? Carbon::parse($time)->format('h:i A') : 'N/A';

                $midInitial = $profile?->midname ? substr($profile->midname, 0, 1) . '.' : '';
                $midInitialp = $personnel?->midname ? substr($profile->midname, 0, 1) . '.' : '';
                return [
                    'control_num' => $serviceRequest?->control_num ?? 'N/A',
                    'date_need' => $formatDate($serviceRequest?->date_need),
                    'time_need' => $formatTime($serviceRequest?->time_need),
                    'description' => $serviceRequest?->description ?? 'N/A',
                    'location' => $serviceRequest?->location ?? 'N/A',
                    'requeston' => $formatDate($serviceRequest?->created_at),
                    'name' => $profile
                        ? $profile->prefix . ' ' . $profile->fname . ' ' . $midInitial . ' ' . $profile->lname
                        : 'N/A',
                    'num' => $profile?->num ?? 'N/A',
                    'department' => $profile?->department ?? 'N/A',
                    'selected_services' => $serviceRequest?->selectedServices->map(
                        fn($service) =>
                        $service->serviceDetail->service_name ?? $service->other_service ?? 'N/A'
                    )->implode('/ '),
                    // Admin assessment
                    'assignedon' => $formatDate($request->adminRequestAssessment->created_at),
                    'priority_level' => $request->adminRequestAssessment->priority_level ?? 'N/A',
                    'work_complexity' => $request->adminRequestAssessment->work_complexity ?? 'N/A',
                    'aremarks' => $request->adminRequestAssessment->remarks ?? 'N/A',
                    'personnel_name' => $personnel
                        ? $personnel->prefix . ' ' . $personnel->fname . ' ' . $midInitialp . ' ' . $personnel->lname
                        : 'N/A',
                    //Personnel assessment
                    'pra_id' => $request?->id ?? 'N/A',
                    'start_date' => $formatDate($request?->start_date),
                    'end_date' => $formatDate($request?->end_date),
                    'status' => $request?->status ?? 'N/A',
                    'premarks' => $request?->remarks ?? 'N/A',
                    'assessment_date' => $formatDate($request?->created_at),
                    'complete_date' => $formatDate($request?->updated_at),
                ];
            });

        return $request->ajax()
            ? DataTables::of($data)->make(true)
            : view('summary-report');
    }

    public function fetchNeedsTable($ara_id)
    {
        // Fetch needs data based on ara_id
        $materials = NeedMaterialsOrSkilledPersonnels::where('ara_id', $ara_id)
            ->where('need_type', 'materials')
            ->get();

        $personnels = NeedMaterialsOrSkilledPersonnels::where('ara_id', $ara_id)
            ->where('need_type', 'skilledpersonnels')
            ->get();

        // Default empty table content
        $emptyTable = '
        <tr class="border-2 border-black">
            <td class="border-2 border-black text-center text-white"></td>
            <td class="border-2 border-black text-center"></td>
            <td class="border-2 border-black text-center"></td>
        </tr>
        <tr class="border-2 border-black">
            <td class="border-2 border-black text-center text-white"></td>
            <td class="border-2 border-black text-center"></td>
            <td class="border-2 border-black text-center"></td>
        </tr>
        <tr class="border-2 border-black">
            <td class="border-2 border-black text-center text-white"></td>
            <td class="border-2 border-black text-center"></td>
            <td class="border-2 border-black text-center"></td>
        </tr>
        <tr class="border-2 border-black">
            <td class="border-2 border-black text-center text-white"></td>
            <td class="border-2 border-black text-center"></td>
            <td class="border-2 border-black text-center"></td>
        </tr>
        <tr class="border-2 border-black">
            <td class="border-2 border-black text-center text-white"></td>
            <td class="border-2 border-black text-center"></td>
            <td class="border-2 border-black text-center"></td>
        </tr>
    ';

        // Generate HTML table for materials
        $materialsTable = '<table class="w-full border-2 border-black p-1 materialsneed">
        <thead>
            <th class="w-1/5 border-2 border-black p-1">Quantity</th>
            <th class="w-1/12 border-2 border-black p-1">Unit</th>
            <th class="w-full border-2 border-black p-1">Description</th>
        </thead>
        <tbody>';

        if ($materials->isEmpty()) {
            $materialsTable .= $emptyTable;
        } else {
            foreach ($materials as $material) {
                $materialsTable .= '<tr class="border-2 border-black">
                <td class="border-2 border-black text-center">' . htmlspecialchars($material->quantity) . '</td>
                <td class="border-2 border-black text-center">' . htmlspecialchars($material->unit) . '</td>
                <td class="border-2 border-black text-center">' . htmlspecialchars($material->description) . '</td>
            </tr>';
            }
        }

        $materialsTable .= '</tbody></table>';

        // Generate HTML table for skilled personnels
        $personnelsTable = '<table class="w-full border-2 border-black p-1 personnelneed">
        <thead>
            <th class="w-1/5 border-2 border-black p-1">Quantity</th>
            <th class="w-1/12 border-2 border-black p-1">Unit</th>
            <th class="w-full border-2 border-black p-1">Description</th>
        </thead>
        <tbody>';

        if ($personnels->isEmpty()) {
            $personnelsTable .= $emptyTable;
        } else {
            foreach ($personnels as $personnel) {
                $personnelsTable .= '<tr class="border-2 border-black">
                <td class="border-2 border-black text-center">' . htmlspecialchars($personnel->quantity) . '</td>
                <td class="border-2 border-black text-center">' . htmlspecialchars($personnel->unit) . '</td>
                <td class="border-2 border-black text-center">' . htmlspecialchars($personnel->description) . '</td>
            </tr>';
            }
        }

        $personnelsTable .= '</tbody></table>';

        return response()->json([
            'materialsTable' => $materialsTable,
            'personnelsTable' => $personnelsTable,
        ]);
    }

    public function fetchWithdrawnMaterialsTable($pra_id)
    {
        $withdrawnMaterials = WithdrawnMaterials::where('pra_id', $pra_id)
            ->with('materials') // Assuming a relationship with the `materials` table
            ->get();

        // Generate HTML Table
        $materialsTable = '
        <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <th class="w-1/5 border-2 border-black p-1">Quantity</th>
                    <th class="w-1/12 border-2 border-black p-1">Unit</th>
                    <th class="w-full border-2 border-black p-1">Description</th>
                </thead>
            <tbody>';

        if ($withdrawnMaterials->isEmpty()) {
            $materialsTable .= '
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                ';
        } else {
            foreach ($withdrawnMaterials as $material) {
                $materialsTable .= '
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center">' . $material->material_deducted_stocks . '</td>
                    <td class="border-2 border-black text-center">' . ($material->material_deducted_unit ?? 'N/A') . '</td>
                    <td class="border-2 border-black text-center">' . ($material->materials->material_name ?? 'N/A') . '</td>
                </tr>';
            }
        }
        $materialsTable .= '</tbody></table>';
        $personnelsTable = '
        <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <th class="w-1/5 border-2 border-black p-1">Quantity</th>
                    <th class="w-1/12 border-2 border-black p-1">Unit</th>
                    <th class="w-full border-2 border-black p-1">Description</th>
                </thead>
            <tbody>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                <tr class="border-2 border-black">
                    <td class="border-2 border-black text-center text-white"></td>
                    <td class="border-2 border-black text-center"></td>
                    <td class="border-2 border-black text-center"></td>
                </tr>
                </tbody>
            </table>
                ';

        return response()->json([
            'materialsTable' => $materialsTable,
            'personnelsTable' => $personnelsTable,
        ]);
    }
}
