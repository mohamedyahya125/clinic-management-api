<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmergencyContactRequest;
use App\Http\Requests\UpdateEmergencyContactRequest;
use App\Models\EmergencyContact;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    public function index()
    {
        $emergency = EmergencyContact::all();
        return response()->json([
            'emergency' => $emergency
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
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'emergencys' => $emergencys
        ], 201);
    }
    public function show($id)
    {
        $emerge = EmergencyContact::find($id);
        if (!$emerge) {
            return response()->json([
                'message' => 'هذا القريب ليس موجود'
            ], 404);
        }
        return response()->json([
            'emerge' => $emerge

        ], 200);
    }
    public function update(UpdateEmergencyContactRequest $request, $id)
    {
        $validated = $request->validated();
        $emerge = EmergencyContact::find($id);
        if (!$emerge) {
            return response()->json([
                'message' => 'المرفق ليس موجود'
            ], 404);
        }
        $emerge->update($validated);
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'emerge' => $emerge
        ], 200);
    }
    public function destroy($id)
    {
        $destory = EmergencyContact::find($id);
        if (!$destory) {
            return response()->json([
                'message' => 'لم يتم الحذف بنجاح'
            ], 404);
        }
        $destory->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
