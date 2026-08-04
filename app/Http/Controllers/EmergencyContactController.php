<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmergencyContactRequest;
use App\Http\Requests\UpdateEmergencyContactRequest;
use App\Http\Resources\EmergencyResource;
use App\Models\EmergencyContact;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    public function index()
    {
        $emergency = EmergencyContact::with('patient')->get();
        return response()->json([
            'emergency' => EmergencyResource::collection($emergency)
        ], 200);
    }

    public function store(StoreEmergencyContactRequest $request)
    {
        $validated = $request->validated();
        $patient = EmergencyContact::where('patient_id', $validated['patient_id'])->first();
        if ($patient) {
            return response()->json([
                'message' => 'المريض لديه جهه اتصال طوارئ'
            ]);
        }
        $emergencys = EmergencyContact::create($validated);
        $emergencys->load('patient');
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'emergencys' => new EmergencyResource($emergencys)
        ], 201);
    }
    public function show(EmergencyContact $emergencyContact)
    {
        $emergencyContact->load('patient');
        return response()->json([
            'emerge' => new EmergencyResource($emergencyContact)

        ], 200);
    }
    public function update(UpdateEmergencyContactRequest $request, EmergencyContact $emergencyContact)
    {
        $validated = $request->validated();
        $emergencyContact->update($validated);
        $emergencyContact->load('patient');
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'emerge' => new EmergencyResource($emergencyContact)
        ], 200);
    }
    public function destroy(EmergencyContact $emergencyContact)
    {

        $emergencyContact->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
