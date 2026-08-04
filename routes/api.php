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
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Attachment;
use App\Models\Surgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\DB;

Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        return response()->json([
            'status' => 'success',
            'message' => 'Successfully connected to Aiven MySQL database!',
            'database' => $dbName
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to connect to the database.',
            'details' => $e->getMessage()
        ], 500);
    }
});
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients', [PatientController::class, 'index']);
    Route::get('/patients/{patient}', [PatientController::class, 'show']);
    Route::put('/patients/{patient}', [PatientController::class, 'update']);
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show']);
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);
    Route::post('/invoices', [InvoiceController::class, 'store']);
    Route::get('/invoices', [InvoiceController::class, 'index']);
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy']);
    Route::post('/emergency-contacts', [EmergencyContactController::class, 'store']);
    Route::get('/emergency-contacts', [EmergencyContactController::class, 'index']);
    Route::get('/emergency-contacts/{emergencycontact}', [EmergencyContactController::class, 'show']);
    Route::put('/emergency-contacts/{emergencycontact}', [EmergencyContactController::class, 'update']);
    Route::delete('/emergency-contacts/{emergencycontact}', [EmergencyContactController::class, 'destroy']);
    Route::post('/insurance-infos', [InsuranceInfoController::class, 'store']);
    Route::get('/insurance-infos', [InsuranceInfoController::class, 'index']);
    Route::get('/insurance-infos/{insuranceinfo}', [InsuranceInfoController::class, 'show']);
    Route::put('/insurance-infos/{insuranceinfo}', [InsuranceInfoController::class, 'update']);
    Route::delete('/insurance-infos/{insuranceinfo}', [InsuranceInfoController::class, 'destroy']);
    Route::post('/chronic-diseases', [ChronicDiseaseController::class, 'store']);
    Route::get('/chronic-diseases', [ChronicDiseaseController::class, 'index']);
    Route::get('/chronic-diseases/{chronicdisease}', [ChronicDiseaseController::class, 'show']);
    Route::put('/chronic-diseases/{chronicdisease}', [ChronicDiseaseController::class, 'update']);
    Route::delete('/chronic-diseases/{chronicdisease}', [ChronicDiseaseController::class, 'destroy']);
    Route::post('/allergies', [AllergyController::class, 'store']);
    Route::get('/allergies', [AllergyController::class, 'index']);
    Route::get('/allergies/{allergie}', [AllergyController::class, 'show']);
    Route::put('/allergies/{allergie}', [AllergyController::class, 'update']);
    Route::delete('/allergies/{allergie}', [AllergyController::class, 'destroy']);
    Route::post('/medications', [MedicationController::class, 'store']);
    Route::get('/medications', [MedicationController::class, 'index']);
    Route::get('/medications/{medication}', [MedicationController::class, 'show']);
    Route::put('/medications/{medication}', [MedicationController::class, 'update']);
    Route::delete('/medications/{medication}', [MedicationController::class, 'destroy']);
    Route::post('/surgeries', [SurgeryController::class, 'store']);
    Route::get('/surgeries', [SurgeryController::class, 'index']);
    Route::get('/surgeries/{surgerie}', [SurgeryController::class, 'show']);
    Route::put('/surgeries/{surgerie}', [SurgeryController::class, 'update']);
    Route::delete('/surgeries/{surgerie}', [SurgeryController::class, 'destroy']);
    Route::post('/family-histories', [FamilyHistoryController::class, 'store']);
    Route::get('/family-histories', [FamilyHistoryController::class, 'index']);
    Route::get('/family-histories/{familyhistorie}', [FamilyHistoryController::class, 'show']);
    Route::put('/family-histories/{familyhistorie}', [FamilyHistoryController::class, 'update']);
    Route::delete('/family-histories/{familyhistorie}', [FamilyHistoryController::class, 'destroy']);
    Route::post('/visits', [VisitController::class, 'store']);
    Route::get('/visits', [VisitController::class, 'index']);
    Route::get('/visits/{visit}', [VisitController::class, 'show']);
    Route::put('/visits/{visit}', [VisitController::class, 'update']);
    Route::delete('/visits/{visit}', [VisitController::class, 'destroy']);
    Route::post('/attachments', [AttachmentController::class, 'store']);
    Route::get('/attachments', [AttachmentController::class, 'index']);
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show']);
    Route::put('/attachments/{attachment}', [AttachmentController::class, 'update']);
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy']);
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{payment}', [PaymentController::class, 'show']);
    Route::put('/payments/{payment}', [PaymentController::class, 'update']);
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy']);
    Route::post('/certificates', [CertificateController::class, 'store']);
    Route::get('/certificates', [CertificateController::class, 'index']);
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show']);
    Route::put('/certificates/{certificate}', [CertificateController::class, 'update']);
    Route::delete('/certificates/{certificate}', [CertificateController::class, 'destroy']);
});
