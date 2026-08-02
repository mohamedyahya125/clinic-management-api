<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInsuranceInfoRequest;
use App\Http\Requests\UpdateInsuranceInfoRequest;
use App\Models\EmergencyContact;
use App\Models\InsuranceInfo;
use Illuminate\Http\Request;

class InsuranceInfoController extends Controller
{
    public function index()
    {
        $insurance = InsuranceInfo::all();
        return response()->json([
            'insurance' => $insurance
        ], 200);
    }
    public function store(StoreInsuranceInfoRequest $request)
    {
        $validated  = $request->validated();
        $patient = InsuranceInfo::where('patient_id', $validated['patient_id'])->first();
        if ($patient) {
            return response()->json([
                'message' => " التأمين ده مسجل بالفعل",
            ], 409);
        }
        $create = InsuranceInfo::create($validated);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'patient' => $create
        ], 201);
    }

    public function show($id)
    {
        $insurance = InsuranceInfo::find($id);
        if (!$insurance) {
            return response()->json([
                'message' => 'هذا المريض ليس موجود'

            ], 404);
        }
        return response()->json([
            'insurance' => $insurance
        ], 200);
    }
    public function update(UpdateInsuranceInfoRequest $request, $id)
    {
        $insurance = $request->validated();
        $insur = InsuranceInfo::find($id);
        if (!$insur) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $insur->update($insurance);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'insurance' => $insur
        ], 200);
    }
    public function destroy($id)
    {
        $insurance = InsuranceInfo::find($id);
        if (!$insurance) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $insurance->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
