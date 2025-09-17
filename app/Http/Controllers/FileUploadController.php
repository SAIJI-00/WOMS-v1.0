<?php

namespace App\Http\Controllers;

use App\Models\DocumentationImage;
use App\Models\Profile;
use App\Models\PersonnelRequestAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class FileUploadController extends Controller
{


    public function store(Request $request)
    {
        try {
            if (!$request->hasFile('images')) {
                Log::error('No images found in request.', ['request' => $request->all()]);
                return response()->json([
                    'success' => false,
                    'error' => 'No images uploaded.',
                ], 400);
            }

            $uploadedFiles = is_array($request->file('images'))
                ? $request->file('images')
                : [$request->file('images')];

            $storedPaths = [];

            foreach ($uploadedFiles as $file) {
                if (!$file->isValid()) {
                    Log::error('Invalid file uploaded.', [
                        'error' => $file->getErrorMessage(),
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize()
                    ]);

                    return response()->json([
                        'success' => false,
                        'error' => 'Invalid file uploaded: ' . $file->getErrorMessage(),
                    ], 400);
                }

                // Generate file hash
                $fileHash = md5_file($file->getRealPath());

                // Log the generated file hash
                Log::info('Generated file hash.', [
                    'original_name' => $file->getClientOriginalName(),
                    'file_hash' => $fileHash
                ]);

                // Check if file already exists in database
                $existingImage = DocumentationImage::where('image_hash', $fileHash)->first();
                if ($existingImage) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Duplicate image detected. This image has already been uploaded.',
                    ], 400);
                }

                // Generate unique file name
                $fileName = Str::uuid() . '_' . $file->getClientOriginalName();

                // Define storage path
                $destinationPath = storage_path('app/public/documentation_image');

                // Ensure directory exists
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                // Move file manually
                $file->move($destinationPath, $fileName);

                // Verify file existence after move
                if (!file_exists($destinationPath . '/' . $fileName)) {
                    Log::error('File storage failed.', ['file' => $fileName]);
                    return response()->json([
                        'success' => false,
                        'error' => 'File storage failed.',
                    ], 500);
                }

                // Save to database with file hash
                DocumentationImage::create([
                    'pra_id' => $request->pra_id,
                    'work_phase' => $request->work_phase,
                    'image_path' => 'documentation_image/' . $fileName,
                    'image_hash' => $fileHash, // Store the hash in the database
                ]);

                $storedPaths[] = asset('storage/documentation_image/' . $fileName);
            }

            return response()->json([
                'success' => true,
                'file_paths' => $storedPaths,
            ]);
        } catch (\Exception $e) {
            Log::error('File upload failed.', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function fetchImages($pra_id)
    {
        try {
            // Fetch the images based on pra_id and include 'id'
            $images = DocumentationImage::where('pra_id', $pra_id)
                ->get(['id', 'image_path', 'work_phase']); // Include 'id'

            Log::info('Fetched images: ', $images->toArray());

            // Separate images based on work_phase
            $imagesAfter = $images->where('work_phase', 'after')->values();
            $imagesBefore = $images->where('work_phase', 'before')->values();

            $imagesBeforeWithUrls = $imagesBefore->map(function ($image) {
                return [
                    'id' => $image->id, // Ensure ID is included
                    'image_path' => asset('storage/' . $image->image_path),
                ];
            });

            $imagesAfterWithUrls = $imagesAfter->map(function ($image) {
                return [
                    'id' => $image->id, // Ensure ID is included
                    'image_path' => asset('storage/' . $image->image_path),
                ];
            });

            return response()->json([
                'success' => true,
                'images_before' => $imagesBeforeWithUrls,
                'images_after' => $imagesAfterWithUrls,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function fetchSignatures($personnel_id, $requester_id)
    {
        try {
            // Fetch the images based on pra_id and group them by work_phase
            $signatures = Profile::get(['e_signature', 'user_id']);  // Also fetching the work_phase

            Log::info('Fetched images: ', $signatures->toArray());

            // Separate images based on work_phase
            $adminsignature = $signatures->where('user_id', 1)->values();
            $gsusignature = $signatures->where('user_id', 2)->values();
            $personnelsignature = $signatures->where('user_id', $personnel_id)->values();
            $requestersignature = $signatures->where('user_id', $requester_id)->values();

            // Map the image paths to full URLs
            $adminsignatureWithUrls = $adminsignature->map(function ($signatures) {
                return [
                    'e_signature' => url('storage/' . $signatures->e_signature),
                ];
            });

            $gsusignatureWithUrls = $gsusignature->map(function ($signatures) {
                return [
                    'e_signature' => url('storage/' . $signatures->e_signature),
                ];
            });

            $personnelsignatureWithUrls = $personnelsignature->map(function ($signatures) {
                return [
                    'e_signature' => url('storage/' . $signatures->e_signature),
                ];
            });

            $requestersignatureWithUrls = $requestersignature->map(function ($signatures) {
                return [
                    'e_signature' => url('storage/' . $signatures->e_signature),
                ];
            });

            return response()->json([
                'success' => true,
                'admin_signature' => $adminsignatureWithUrls,
                'gsu_signature' => $gsusignatureWithUrls,
                'personnel_signature' => $personnelsignatureWithUrls,
                'requester_signature' => $requestersignatureWithUrls,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function fetchDocumentationImages($pra_id, $personnel_id)
    {
        // Fetch documentation images based on pra_id
        $images = DocumentationImage::where('pra_id', $pra_id)->get();

        // Fetch personnel details from profiles using user_id = personnel_id
        $personnel = \App\Models\Profile::where('user_id', $personnel_id)->first();

        // Get personnel name with middle initial
        $midInitialp = $personnel?->midname ? substr($personnel->midname, 0, 1) . '.' : '';
        $personnelName = $personnel
            ? trim("{$personnel->prefix} {$personnel->fname} {$midInitialp} {$personnel->lname}")
            : 'N/A';

        // Signature path
        $signaturePath = $personnel && $personnel->e_signature
            ? asset("storage/{$personnel->e_signature}")
            : '';

        // Group images by work phase
        $beforeImages = $images->where('work_phase', 'before');
        $afterImages = $images->where('work_phase', 'after');

        // Generate HTML structure
        $html = '<div class="flex flex-col gap-4 p-4">';

        // Before Images Section
        $html .= '<h2 class="text-base font-semibold mb-2">Images Uploaded Before</h2>';
        $html .= '<div class="grid grid-cols-2 p-4 gap-2">';
        foreach ($beforeImages as $image) {
            $html .= "<img src='" . asset("storage/{$image->image_path}") . "' class='w-full h-auto rounded' alt='Before Image'>";
        }
        $html .= '</div>';

        // After Images Section
        $html .= '<h2 class="text-base font-semibold mb-2">Images Uploaded After</h2>';
        $html .= '<div class="grid grid-cols-2 p-4 gap-2">';
        foreach ($afterImages as $image) {
            $html .= "<img src='" . asset("storage/{$image->image_path}") . "' class='w-full h-auto rounded' alt='After Image'>";
        }
        $html .= '</div>';

        $html .= '</div>'; // End grid

        // Signature and Personnel Name Section
        if ($personnel) {
            $html .= '<div class="text-center mt-6">';
            if ($signaturePath) {
                $html .= "
            <div class='p-2 w-fit flex justify-end items-end flex-col'>
                <div class='mt-9 border-b-2 border-black text-md font-bold uppercase flex justify-center items-center relative'>
                    <img src='{$signaturePath}' alt='Signature Image' class='absolute w-36 h-36 top-0 left-1/2 transform -translate-x-9 -translate-y-24'>
                    <p class='text-md font-bold text-center uppercase'>{$personnelName}</p>
                </div>
                <p class='text-center'>Prepared By</p>
            </div>";
            }
            $html .= '</div>';
        }

        return response()->json(['html' => $html]);
    }
}
