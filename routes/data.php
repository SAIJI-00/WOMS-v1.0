<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CustomizationController;
use App\Http\Controllers\SoftDeletes;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\personnelRequestAssessmentController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\WorkReviewStatusController;

Route::middleware('auth')->group(function () {
    Route::get('/fetch-data/{userType}/{tble_type}', [DataController::class, 'account'])->name('data.get');
    Route::match(['get', 'post'],'/submit-data/{id}', [AccountController::class, 'store'])->name('data.store');
    Route::get('/account/show/{id}',[AccountController::class, 'show']);

    Route::delete('/delete/{id}/{type}', [SoftDeletes::class, 'softDelete'])->name('data.delete');
    Route::delete('/fetchneed/delete', [SoftDeletes::class, 'deleteneeds']);
    Route::put('/restore/{id}/{type}', [SoftDeletes::class, 'restoreSoftDeleted'])->name('data.restore');

    Route::delete('/materials/delete/{id}/{type}', [SoftDeletes::class, 'softDelete'])->name('materials.delete');
    Route::put('/materials/restore/{id}', [SoftDeletes::class, 'restoreSoftDeleted'])->name('materials.restore');

    Route::get('/archive/{archivetype}', [DataController::class, 'archive'])->name('data.archive');

    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::get('/notifications/mark-as-read', [NotificationController::class, 'markAllNotificationsAsRead'])->name('notifications.markAllAsRead');
    Route::get('/notifications/{id}/redirect', [NotificationController::class, 'redirectToNotification'])->name('notifications.redirect');


    Route::get('/service/data', [DataController::class, 'servicesdetails']);
    Route::get('/customization/data/{category}', [DataController::class, 'customization']);
    Route::get('/servicereq/data/staff/{statusreq}/{fetchdata}', [DataController::class, 'servicesrequest']);
    Route::get('/servicereq/data/admin/{statusreq}/{fetchdata}', [DataController::class, 'servicesrequest']);
    Route::get('/servicereq/data/disapproved', [DataController::class,'servicesrequestDisapproved']);
    Route::get('/servicereq/data/requester/{id}', [DataController::class, 'servicesrequestforRequester']);
    Route::get('/assignedrequest/data', [DataController::class, 'assignedservicerequest']);
    Route::get('/pendingneeds/data', [DataController::class, 'fetchneeds']);
    Route::get('/materials/data', [DataController::class, 'fetchMaterials'])->name('materials.data');
    Route::get('/ipwmaterials/data', [DataController::class, 'fetchipwMaterials'])->name('ipwmaterials.data');
    Route::get('/materials/withdrawn/data', [DataController::class, 'fetchWithdrawnMaterials'])->name('materials.withdrawn.data');
    Route::get('/materials/withdrawn/table', [DataController::class, 'fetchWithdrawMaterialsStaffPersonnel']);


    Route::get('/workinprogress/data/{req_type}', [DataController::class, 'fetchWorkInProgress'])->name('workinprogress.data');
    Route::get('/workinprogress/view/{id}', [DataController::class, 'viewWorkInProgress'])->name('workinprogress.view');

    Route::post('/materials/add-stock', [MaterialController::class, 'addStock'])->name('materials.addStock');
    Route::post('/materials/deduct-stock', [MaterialController::class, 'deductStock'])->name('materials.deductStock'); 
    Route::put('/materials/update/{id}', [MaterialController::class, 'update'])->name('materials.update');
    Route::post('/materials/create', [MaterialController::class, 'create'])->name('materials.create');
    Route::match(['get', 'post'],'/materials/withdraw', [MaterialController::class, 'withdrawnMaterials'])->name('materials.withdraw');

    Route::post('/upload', [FileUploadController::class, 'store'])->name('file.upload');
    Route::get('/images/{pra_id}', [FileUploadController::class, 'fetchImages'])->name('images.fetch');

    Route::match(['post','get'],'/personnel-request-assessment/markcomplete', [personnelRequestAssessmentController::class, 'completeWork']);
    
    Route::match(['get', 'post'],'/customization/create', [CustomizationController::class, 'create']);
    Route::get('/fetch-remarks', [CustomizationController::class, 'fetchRemarks']);

    //fetch work status
    Route::put('/work-review-status/update', [WorkReviewStatusController::class, 'signed'])->name('workreviewstatus.update');
    Route::get('/work-status/{req_type}', [DataController::class, 'fetchWorkStatus'])->name('workstatus.fetch');
    Route::get('/work-review-status/{rev_type}', [DataController::class, 'workReviewStatus'])->name('workreviewstatus.fetch');
    Route::get('/fetch/completework',[DataController::class, 'fetchCompletedWork']);
    Route::post('/disapproved/retrive',[SoftDeletes::class, 'retrive']);

    Route::post('/custom/addservice',[CustomizationController::class, 'addservice']);
    Route::post('/custom/updateservice',[CustomizationController::class, 'updateservice']);
    Route::post('/custom/update',[CustomizationController::class, 'updatecustom']);

    Route::get('/summary/report',[DataController::class, 'summaryReport']);

    Route::get('/fetch/needs/{ara_id}', [DataController::class, 'fetchNeedsTable']);
    Route::get('/fetch/withdrawn/{pra_id}', [DataController::class, 'fetchWithdrawnMaterialsTable']);
    Route::get('/fetch/documentation/image/{pra_id}/{personnel_id}', [FileUploadController::class, 'fetchDocumentationImages']);

    Route::delete('/images/{id}', [SoftDeletes::class, 'deleteImage']);
    Route::get('/notif/fetch/details', [NotificationController::class, 'notifdetailsfetch']);

    Route::post('/oic/update/{auth}',[AccountController::class, 'oicupdate']);
    Route::delete('/materials/withdrawn/delete/{id}', [SoftDeletes::class, 'destroy'])->name('withdrawn.destroy');
});
