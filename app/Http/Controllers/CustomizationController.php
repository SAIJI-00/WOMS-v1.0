<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Models\ServiceDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CustomizationController extends Controller
{
    public function create(Request $request)
    {
        Log::info($request->all());
        $request->validate([
            'type' => 'required',
            'category' => 'required',
            'content' => 'required|max:115',
        ]);
        Customization::create([
            'type' => $request->type,
            'category' => $request->category,
            'content' => $request->content,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Customization added successfully.',
        ]);
    }

    public function addservice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|unique:service_details,service_name',
            'service_description' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }               
        ServiceDetails::create([
            'service_name' => $request->service_name,
           'service_description' => $request->service_description,
        ]);
        return response()->json([
           'success' => true,
           'message' => 'Service added successfully.',
        ]);
    }

    public function updateservice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:service_details,id',
            'service_name' => 'required|unique:service_details,service_name',
            'service_description' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }  
        $servicedetails = ServiceDetails::find($request->id);
        if ($servicedetails) {
            $servicedetails->service_name = $request->service_name;
            $servicedetails->service_description = $request->service_description;
            $servicedetails->update();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function updatecustom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:customizations,id',
            'content' => 'required|unique:customizations,content',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }  
        $customization = Customization::find($request->id);
        if ($customization) {
            $customization->content = $request->content;
            $customization->update();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function fetchRemarks(Request $request)
    {
        $category = $request->category;

        // Fetch remarks based on category
        $remarks = Customization::where('category', $category)
            ->where('type', 'requestremark')
            ->get();

        // Return the HTML to be injected into the DOM
        if ($remarks->isEmpty()) {
            return response()->json(['remarks' => '<p>No remarks found for this category.</p>']);
        }

        $remarksHtml = '';
        foreach ($remarks as $remark) {
            $remarksHtml .= '<p class="bg-gray-100 p-2 mb-2 rounded-md">' . $remark->content . '</p>';
        }

        return response()->json(['remarks' => $remarksHtml]);
    }
}
