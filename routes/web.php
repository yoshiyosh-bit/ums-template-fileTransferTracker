<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Accounting\FeesManagementController;
use App\Http\Controllers\Enrollment\SubjectManagerController;
use App\Http\Controllers\Enrollment\CurriculumManagementController;
use App\Http\Controllers\Enrollment\AssessmentController;
use App\Http\Controllers\UmsModules\FileTransferTrackerController;
use App\Http\Controllers\createRequestController;

use App\Http\Controllers\Enrollment\SubjectListingController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return app(DashboardController::class)->index();
    }

    return view('login');
})->name('root');

Auth::routes();

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Enrollment Routes
    Route::prefix('enrollment/')->group(function () {
        Route::prefix('subjectmanager')->group(function () {
            Route::get('/', [SubjectManagerController::class, 'index'])->name('enrollment.subjectmanager.index');
            Route::post('/store', [SubjectManagerController::class, 'store'])->name('enrollment.subjectmanager.store');
            Route::get('/get-programs/{deptId}', [SubjectManagerController::class, 'getPrograms'])->name('enrollment.subjectmanager.getPrograms');
            Route::post('/update/{id}', [SubjectManagerController::class, 'update'])->name('enrollment.subjectmanager.update');
            Route::delete('/delete/{id}', [SubjectManagerController::class, 'destroy']) ->name('enrollment.subjectmanager.destroy');
        });
        Route::prefix('curriculum')->group(function () {
            Route::get('/', [CurriculumManagementController::class, 'index'])->name('enrollment.curriculum.index');
            Route::get('/get-programs/{deptId}', [CurriculumManagementController::class, 'getPrograms'])->name('enrollment.curriculum.getPrograms');
            Route::post('/store', [CurriculumManagementController::class, 'store'])->name('enrollment.curriculum.store');
            Route::post('/update', [CurriculumManagementController::class, 'update'])->name('enrollment.curriculum.update');
            Route::get('/manage/{program}/{curriculumyear}', [CurriculumManagementController::class, 'manage'])->name('enrollment.curriculum.manage');
            Route::post('/manageStore', [CurriculumManagementController::class, 'manageStore'])->name('enrollment.curriculum.manageStore');
            Route::delete('/delete/{id}', [CurriculumManagementController::class, 'destroy']) ->name('enrollment.curriculum.destroy');
        });
    });

    //File Transfer Tracker Routes
    Route::prefix('fileTransferTracker/')->group(function () {
        Route::prefix('creator')->group(function () {
            Route::get('/createTransferRequest', [FileTransferTrackerController::class, 'create'])->name('fileTransferTracker.createTransferRequest');

        });
        Route::prefix('viewer')->group(function () {
            Route::get('/viewRequest', [FileTransferTrackerController::class, 'viewRequest'])->name('fileTransferTracker.viewRequest');
            Route::put('requests/{id}/update-status',[createRequestController::class, 'updateStatus'])->name('requests.updateStatus');
            Route::get('/depheadview',[FileTransferTrackerController::class, 'depheadview'])->name("fileTransferTracker.depheadview");
        });
        
    });
    Route::post('/createRequest', [createRequestController::class, 'store']);
    Route::view('/upload-ui', 'ui.upload');
});
