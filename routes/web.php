<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\personnelRequestAssessmentController;
use App\Models\ServiceDetails;
use App\Http\Controllers\AdminRequestAssessmentController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

require __DIR__ . '/auth.php';
require __DIR__ . '/data.php';
require __DIR__. '/chart.php';
Route::get('/', function () {
    return view('welcome');
});

Route::get('test', function () {
    return view('test');
})->name('test');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::patch('/profile/image', [ProfileController::class, 'updateProfileImage'])->name('profile.image.update');
Route::patch('/profile/signature', [ProfileController::class, 'updateSignature'])->name('signature.update');

//sidebar navigation
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/{status}-requests', function ($status) {
        $views = [
            // request status
            'approved' => 'requestStatus.approved',
            'disapproved' => 'requestStatus.disapproved',
        ];

        if (!array_key_exists($status, $views)) {
            abort(404); // Handle invalid status
        }

        return view($views[$status]);
    })->name('status.requests');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/{status}', function ($status) {
        $views = [
            // request status
            'completedwork' => 'completedWork',
            // service request
            'servicerequest' => 'requestStatus.pendingRequest',
            // accounts
            'accounts' => 'accounts',
            // add service
            'addservice' => 'customazation.addService',
            // summary report
            'summaryreport' => 'summary-report',
            // manage materials
            'addmaterials' => 'manageMaterials.add-materials',
            'materialslog' => 'manageMaterials.materials-log',
            'materiallist' => 'manageMaterials.material-list',
            // work status
            'workstatus' => 'workStatus',
            // archive
            'archive' => 'archive',
            // service request form
            'requestform' => 'service_request_form',
            // task personnel
            'task' => 'task.task',
            // customization
            'customize-request-form'=>'customazation.requestForm',
            'customize-remarks'=>'customazation.requestRemarks',
            // Settings
            'settings' => 'settings',
            // OIC
            'adminoic' => 'oic.oicAdmin',
            'gsuoic' => 'oic.oicGsuhead',
        ];

        if (!array_key_exists($status, $views)) {
            abort(404); // Handle invalid status
        }
        return view($views[$status]);
    })->name('status');
});

// Route to serve e-signature
Route::get('signature/{filename}', [ProfileController::class, 'showSignature'])->name('signature.show');

// Route to serve profile image
Route::get('profile-image/{filename}', [ProfileController::class, 'showProfileImage'])->name('profile.image.show');


Route::get('logo/{filename}', function ($filename) {
    $path = public_path('logo/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});

Route::get('signature/{personnel_id}/{requester_id}', [FileUploadController::class, 'fetchSignatures']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/service_requests', [ServiceRequestController::class, 'store'])->name('service_requests.store');
    Route::post('/admin-request-assessment', [AdminRequestAssessmentController::class, 'store'])->name('admin-request-assessment.store');
    Route::post('/personnel-request-assessment', [personnelRequestAssessmentController::class, 'store'])->name('personnel-request-assessment.store');
    Route::post('/pending-materials-need', [PersonnelRequestAssessmentController::class, 'pendingMaterialsNeed'])->name('pending-materials-need.store');
    Route::post('/upload-evaluate-image', [personnelRequestAssessmentController::class, 'uploadEvaluateImage'])->name('upload.evaluate.image');
});

Route::post('/notifications/{id}/read', function ($id) {
    $notification = Auth::user()->notifications->find($id);
    if ($notification) {
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false], 404);
})->name('notifications.markAsRead');

Route::get('/notifications/read-all', function () {
    Auth::user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.markAllAsRead');