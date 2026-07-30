<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\Notification;

class PatientController extends Controller
{
    public function store(StorePatientRequest $request)
    {
        $validated = $request->validated();
        $patient = Patient::create($validated);
        Notification::notify($request->user()->id, 'new_patient', 'مريض جديد', 'تم تسجيل مريض جديد: ' . $patient->name);
        return response()->json([
            'message' => 'تم الانشاء يا نجاح',
            'patient' => $patient
        ], 201);
    }
    public function index()
    {
        $patient =  Patient::all();
        return response()->json([
            'patient' => $patient,

        ], 200);
    }
    public function show($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json([
                'message' => 'المريض ليس موجود'
            ], 404);
        }
        return response()->json([
            'patient' => $patient
        ], 200);
    }
    public function update(UpdatePatientRequest $request, $id)
    {
        $validated = $request->validated();
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json([
                'message' => 'المريض ليس موجود'
            ], 404);
        };
        $patient->update($validated);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'patient' => $patient
        ]);
    }
    public function destroy($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json([
                'message' => "المريض ليس موجود"
            ], 404);
        }
        $patient->delete();
        return response()->json([
            'message' => "تم الحذف با نجاح",
        ], 200);
    }
}
