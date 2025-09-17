<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Models\User;
use App\Models\ServiceDetails;
use App\Models\Materials;
use App\Models\NeedMaterialsOrSkilledPersonnels;
use App\Models\AdminRequestAssessment;
use App\Models\ServiceRequest;
use App\Models\DocumentationImage;
use App\Models\WithdrawnMaterials;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Notifications\NewCancelledRequest;
use Illuminate\Support\Facades\Notification;

class SoftDeletes extends Controller
{
    public function softDelete($id, $type)
    {
        $model = null;

        if ($type === 'users') {
            $model = User::find($id);
        } else if ($type === 'services') {
            $model = ServiceDetails::find($id);
        } else if ($type === 'materials') {
            $model = Materials::find($id);
        } else if ($type === 'customization') {
            $model = Customization::find($id);
        } else if ($type === 'cancelation') {
            $model = ServiceRequest::find($id);
        }

        if (!$model) {
            return response()->json(['message' => ucfirst($type) . ' not found'], 404);
        }
        if ($type === 'cancelation') {
            $user = User::nonPending()
            ->where(function ($query) {
                $query->where('user_type', 'admin')
                    ->orWhere('user_type', 'staff');
            }) ->get();
            Notification::send($user,new NewCancelledRequest($model));
        }
        $model->delete();
        return response()->json(['success' => true, 'message' => ucfirst($type) . ' deleted successfully'], 200);
    }

    public function restoreSoftDeleted($id, $type)
    {
        $model = null;

        if ($type === 'users') {
            $model = User::withTrashed()->find($id);
        } else if ($type === 'materials') {
            $model = Materials::withTrashed()->find($id);
        } else if ($type === 'services') {
            $model = ServiceDetails::withTrashed()->find($id);
        } else if ($type === 'customization') {
            $model = Customization::withTrashed()->find($id);
        } else if ($type === 'cancelation') {
            $model = ServiceRequest::withTrashed()->find($id);
        }

        if (!$model) {
            return response()->json(['message' => ucfirst($type) . ' not found'], 404);
        }

        $model->restore();

        return response()->json(['success' => true, 'message' => ucfirst($type) . ' restored successfully'], 200);
    }

    public function deleteneeds(Request $request)
    {

        // Attempt to delete the record
        $deleted = NeedMaterialsOrSkilledPersonnels::where('id', $request->id)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Record deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete the record.',
        ]);
    }

    public function retrive(Request $request)
    {
        AdminRequestAssessment::where('service_request_id', $request->service_request_id)->delete();
        ServiceRequest::where('id', $request->service_request_id)->update([
            'status' => 'pending',
            'is_admin_approved' => 0,
        ]);
        return redirect()->back()->with('success', 'Assessment processed successfully.');
    }

    public function deleteImage($id)
    {
        try {
            $image = DocumentationImage::findOrFail($id);

            // Get stored file path directly
            $filePath = $image->image_path;
            $absolutePath = storage_path('public/' . $filePath); // Adjusted path

            // Log::info('Image Path from DB: ' . $filePath);
            // Log::info('Checking file at: ' . $absolutePath);

            if (Storage::disk('public')->exists($filePath)) {
                Log::info('Deleting file from storage: ' . $filePath);
                Storage::disk('public')->delete($filePath);
            } elseif (file_exists($absolutePath)) {
                Log::info('Deleting file using file_exists: ' . $absolutePath);
                unlink($absolutePath);
            } else {
                Log::info('File NOT FOUND: ' . $absolutePath);
            }

            // Get pra_id before deleting
            $pra_id = $image->pra_id;

            // Delete record from the database
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully',
                'pra_id' => $pra_id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
{
    $withdrawn = WithdrawnMaterials::findOrFail($id); // hard delete, so we need to get the full record
    $material = Materials::findOrFail($withdrawn->material_id);

    // Add back the deducted stock
    $material->material_stocks += $withdrawn->material_deducted_stocks;
    $material->save();

    // Hard delete the withdrawn record
    $withdrawn->delete();

    return response()->json(['message' => 'Withdrawn material deleted and stock restored.']);
}
}
