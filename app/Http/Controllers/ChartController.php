<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Models\PersonnelRequestAssessment;
use App\Models\SelectedService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ChartController extends Controller
{
    public function test()
    {
        if (Auth::check()) {
            return response()->json(['message' => Auth::user()->id]);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }


    public function getAdminAssessmentStatus(Request $request)
    {
        // Get filter input
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $timeLine = $request->input('timeLine', 'month'); // Default to 'month'

        // Ensure startDate and endDate fall within the same year (only for default filtering)
        $startYear = date('Y', strtotime($startDate));
        $endYear = date('Y', strtotime($endDate));

        // Build the query based on the selected timeLine
        $selectRaw = "";
        $groupBy = "";
        $orderBy = "";

        if ($timeLine == 'month') {
            $selectRaw = "DATE_FORMAT(service_requests.updated_at, '%Y, %b') as time_unit"; // Format as 'YYYY, Month'
            $groupBy = "DATE_FORMAT(service_requests.updated_at, '%Y, %b')";
            $orderBy = "DATE_FORMAT(service_requests.updated_at, '%Y, %b')";
        } elseif ($timeLine == 'day') {
            $selectRaw = "DATE_FORMAT(service_requests.updated_at, '%Y %b, %d') as time_unit"; // Format as 'YYYY-MM-DD'
            $groupBy = "DATE_FORMAT(service_requests.updated_at, '%Y %b, %d')";
            $orderBy = "DATE_FORMAT(service_requests.updated_at, '%Y %b, %d')";
        } elseif ($timeLine == 'year') {
            $selectRaw = "YEAR(service_requests.updated_at) as time_unit"; // Format as 'YYYY'
            $groupBy = "YEAR(service_requests.updated_at)";
            $orderBy = "YEAR(service_requests.updated_at)";
        }
        // Query to get the data
        $counts = ServiceRequest::selectRaw("
                $selectRaw,
                COUNT(CASE WHEN status = 'approved' THEN 1 END) as approved_count,
                COUNT(CASE WHEN status = 'disapproved' THEN 1 END) as disapproved_count,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count
            ")
            ->whereBetween('service_requests.updated_at', [$startDate, $endDate]);

        // Add filtering for requester users
        if (Auth::check() && Auth::user()->user_type === 'requester') {
            $counts->where('user_id', Auth::user()->id);
        }

        // Execute the query
        $counts = $counts->groupByRaw($groupBy)
            ->orderByRaw($orderBy)
            ->get();

        // Prepare chart data
        $chartData = [];
        foreach ($counts as $count) {
            $chartData[] = [
                'time_unit' => $count->time_unit,
                'approved_count' => $count->approved_count,
                'disapproved_count' => $count->disapproved_count,
                'pending_count' => $count->pending_count,
            ];
        }

        // Prepare data for ApexCharts
        $response = [
            'time_units' => array_column($chartData, 'time_unit'),
            'approved' => array_column($chartData, 'approved_count'),
            'disapproved' => array_column($chartData, 'disapproved_count'),
            'pending' => array_column($chartData, 'pending_count'),
            'approved_count' => array_sum(array_column($chartData, 'approved_count')),
            'disapproved_count' => array_sum(array_column($chartData, 'disapproved_count')),
            'pending_count' => array_sum(array_column($chartData, 'pending_count')),
        ];

        return response()->json($response);
    }


    public function getAssessmentData()
    {
        $assessments = PersonnelRequestAssessment::where('status', 'completedwork');

        if (Auth::check() && Auth::user()->user_type === 'requester') {
            $assessments->whereHas('adminRequestAssessment.serviceRequest', function ($query) {
                $query->where('user_id', Auth::user()->id);
            });
        }else if(Auth::check() && Auth::user()->user_type === 'personnel'){
            $assessments->whereHas('adminRequestAssessment.serviceRequest', function ($query) {
                $query->where('personnel_id', Auth::user()->id);
            });
        }

        $assessments = $assessments->get(); // Execute query to get results

        $chartData = [
            'early' => ['count' => 0, 'percentage' => 0],
            'ontime' => ['count' => 0, 'percentage' => 0],
            'late' => ['count' => 0, 'percentage' => 0],
        ];

        foreach ($assessments as $assessment) {
            $end_date = \Carbon\Carbon::parse($assessment->end_date)->startOfDay(); // Use end_date from PersonnelRequestAssessment
            $completed_date = \Carbon\Carbon::parse($assessment->updated_at)->startOfDay(); // Compare only date component

            if ($completed_date->lt($end_date)) {
                $chartData['early']['count']++;
            } elseif ($completed_date->eq($end_date)) {
                $chartData['ontime']['count']++;
            } else {
                $chartData['late']['count']++;
            }
        }

        $totals = $chartData['early']['count'] + $chartData['ontime']['count'] + $chartData['late']['count'];

        // Calculate percentages
        if ($totals > 0) {
            foreach ($chartData as $key => $data) {
                $chartData[$key]['percentage'] = ($data['count'] / $totals) * 100;
            }
        }

        return response()->json([
            'categories' => ['Early', 'On Time', 'Late'],
            'series' => [
                [
                    'name' => 'Completed Work',
                    'data' => [
                        $chartData['early']['percentage'],
                        $chartData['ontime']['percentage'],
                        $chartData['late']['percentage'],
                    ],
                ],
            ],
            'counts' => [
                'early' => $chartData['early']['count'],
                'ontime' => $chartData['ontime']['count'],
                'late' => $chartData['late']['count'],
                'totals' => $totals,
            ],
        ]);
    }


    public function accountsCounts(Request $request)
    {
        // Query to get the data
        $counts = DB::table('users')
            ->select(
                'user_type',
                DB::raw("SUM(CASE WHEN status = 'accept' THEN 1 ELSE 0 END) AS accept_count"),
                DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count")
            )
            ->whereIn('user_type', ['admin', 'staff', 'personnel', 'requester']) // Filter for specific user types
            ->groupBy('user_type')
            ->get();

        // Initialize the categories with default values
        $chartData = [
            'admin' => ['accept' => 0, 'pending' => 0],
            'staff' => ['accept' => 0, 'pending' => 0],
            'personnel' => ['accept' => 0, 'pending' => 0],
            'requester' => ['accept' => 0, 'pending' => 0],
        ];

        // Populate the data based on the query results
        foreach ($counts as $count) {
            $chartData[$count->user_type]['accept'] = $count->accept_count;
            $chartData[$count->user_type]['pending'] = $count->pending_count;
        }

        // Format data for ApexCharts
        $response = [
            'user_types' => array_keys($chartData),
            'accept' => array_column($chartData, 'accept'),
            'pending' => array_column($chartData, 'pending'),
        ];

        return response()->json($response);
    }

    public function getPesonnelAssessmentStatus(Request $request)
    {
        // Get filter input
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $timeLine = $request->input('timeLine'); // day, month, or year

        // Ensure dates are properly formatted
        $startDate = date('Y-m-d 00:00:00', strtotime($startDate));
        $endDate = date('Y-m-d 23:59:59', strtotime($endDate));

        // Build the query based on the selected timeLine
        $selectRaw = "";
        $groupBy = "";
        $orderBy = "";

        if ($timeLine == 'month') {
            $selectRaw = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m') as time_unit";
            $groupBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m')";
            $orderBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m')";
        } elseif ($timeLine == 'day') {
            $selectRaw = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m-%d') as time_unit";
            $groupBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m-%d')";
            $orderBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m-%d')";
        } elseif ($timeLine == 'year') {
            $selectRaw = "YEAR(personnel_request_assessments.updated_at) as time_unit";
            $groupBy = "YEAR(personnel_request_assessments.updated_at)";
            $orderBy = "YEAR(personnel_request_assessments.updated_at)";
        } else {
            // Fallback to 'month'
            $selectRaw = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m') as time_unit";
            $groupBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m')";
            $orderBy = "DATE_FORMAT(personnel_request_assessments.updated_at, '%Y-%m')";
        }

        // Query to get the data
        $counts = PersonnelRequestAssessment::selectRaw("
        $selectRaw,
            COUNT(CASE WHEN personnel_request_assessments.status = 'inprogresswork' THEN 1 END) as inprogresswork_count,
            COUNT(CASE WHEN personnel_request_assessments.status = 'pendingwork' THEN 1 END) as pendingwork_count,
            COUNT(CASE WHEN personnel_request_assessments.status = 'closedwork' THEN 1 END) as closedwork_count,
            COUNT(CASE WHEN personnel_request_assessments.status = 'majorwork' THEN 1 END) as majorwork_count
        ")->whereBetween('personnel_request_assessments.updated_at', [$startDate, $endDate]);

        // Apply user-based filtering
        if (Auth::check()) {
            $counts->whereHas('adminRequestAssessment.serviceRequest', function ($query) {
                if (Auth::user()->user_type === 'personnel') {
                    $query->where('personnel_id', Auth::user()->id);
                } elseif (Auth::user()->user_type === 'requester') {
                    $query->where('user_id', Auth::user()->id);
                }
            });
        }

        // Apply grouping and ordering
        $counts = $counts->groupByRaw($groupBy)
            ->orderByRaw($orderBy)
            ->get();

        $chartData = [];
        foreach ($counts as $count) {
            $chartData[] = [
                'time_unit' => $count->time_unit,
                'inprogresswork_count' => $count->inprogresswork_count,
                'pendingwork_count' => $count->pendingwork_count,
                'closedwork_count' => $count->closedwork_count,
                'majorwork_count' => $count->majorwork_count,
            ];
        }

        // Prepare data for ApexCharts
        $response = [
            'time_units' => array_column($chartData, 'time_unit'),
            'inprogresswork' => array_column($chartData, 'inprogresswork_count'),
            'pendingwork' => array_column($chartData, 'pendingwork_count'),
            'closedwork' => array_column($chartData, 'closedwork_count'),
            'majorwork' => array_column($chartData, 'majorwork_count'),
            'inprogresswork_count' => array_sum(array_column($chartData, 'inprogresswork_count')),
            'pendingwork_count' => array_sum(array_column($chartData, 'pendingwork_count')),
            'closedwork_count' => array_sum(array_column($chartData, 'closedwork_count')),
            'majorwork_count' => array_sum(array_column($chartData, 'majorwork_count')),
        ];

        return response()->json($response);
    }


    public function displaySelectedServices()
    {
        try {
            // Query to aggregate services by name and count
            $query = SelectedService::query()
                ->join('service_details', 'selected_services.service_detail_id', '=', 'service_details.id')
                ->join('service_requests', 'selected_services.service_request_id', '=', 'service_requests.id') // Add this join
                ->select('service_details.service_name', DB::raw('COUNT(selected_services.id) as count'));

            if (Auth::user()->user_type === 'requester') {
                $query->where('service_requests.user_id', Auth::user()->id);
            }

            $query = $query->groupBy('service_details.service_name')
                ->orderBy('count', 'desc');


            // Use Yajra DataTables to handle the query and return the data
            return DataTables::of($query)
                ->make(true);
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error fetching service counts.', ['error' => $e->getMessage()]);

            // Return error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch service counts.',
            ], 500);
        }
    }

    public function fetchEvaluationCounts()
    {
        // Get the currently authenticated user's ID
        $personnelId = Auth::user()->id;

        // Query to calculate evaluated and unevaluated counts
        $result = DB::table('admin_request_assessments as ara')
            ->leftJoin('personnel_request_assessments as pra', 'ara.id', '=', 'pra.ara_id')
            ->selectRaw("
                COUNT(CASE WHEN pra.ara_id IS NOT NULL THEN 1 END) AS evaluated,
                COUNT(CASE WHEN pra.ara_id IS NULL THEN 1 END) AS unevaluated
            ")
            ->where('ara.personnel_id', $personnelId)
            ->first();

        // Return the counts as a response
        return response()->json([
            'evaluated_count' => $result->evaluated,
            'unevaluated_count' => $result->unevaluated,
        ]);
    }


}
