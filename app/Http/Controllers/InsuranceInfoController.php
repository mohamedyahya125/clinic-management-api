<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInsuranceInfoRequest;
use App\Http\Requests\UpdateInsuranceInfoRequest;
use App\Http\Resources\InsuranceInfoResource;
use App\Models\InsuranceInfo;
use Illuminate\Http\Request;

class InsuranceInfoController extends Controller
{
    public function index()
    {
        $insurance = InsuranceInfo::all();
        return response()->json([
            'insurance' => InsuranceInfoResource::collection($insurance)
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
            'insurance' => new InsuranceInfoResource($create)
        ], 201);
    }

    public function show(InsuranceInfo $insuranceInfo)
    {

        return response()->json([
            'insurance' => new InsuranceInfoResource($insuranceInfo)
        ], 200);
    }
    public function update(UpdateInsuranceInfoRequest $request, InsuranceInfo $insuranceInfo)
    {
        $insurance = $request->validated();

        $insuranceInfo->update($insurance);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'insurance' => new InsuranceInfoResource($insuranceInfo)
        ], 200);
    }
    public function destroy(InsuranceInfo $insuranceInfo)
    {

        $insuranceInfo->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
