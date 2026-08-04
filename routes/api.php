<?php

use App\Http\Controllers\AllergyController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ChronicDiseaseController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\InsuranceInfoController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SurgeryController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\FamilyHistoryController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// مسار تجريبي مفتوح للاختبار المباشر من المتصفح
Route::get('/ping', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Clinic Management API routes are loaded successfully!'
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::apiResource('patients', PatientController::class);
    Route::apiResource('appointments', AppointmentController::class);
    Route::apiResource('invoices', InvoiceController::class);
    Route::apiResource('emergency-contacts', EmergencyContactController::class);
    Route::apiResource('insurance-infos', InsuranceInfoController::class);
    Route::apiResource('chronic-diseases', ChronicDiseaseController::class);
    Route::apiResource('allergies', AllergyController::class);
    Route::apiResource('medications', MedicationController::class);
    Route::apiResource('surgeries', SurgeryController::class);
    Route::apiResource('family-histories', FamilyHistoryController::class);
    Route::apiResource('visits', VisitController::class);
    Route::apiResource('attachments', AttachmentController::class);
    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('certificates', CertificateController::class);
});
