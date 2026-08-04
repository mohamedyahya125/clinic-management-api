<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicationRequest;
use App\Http\Requests\UpdateMedicationRequest;
use App\Http\Resources\MedicationResource;
use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index()
    {
        $medication = Medication::all();
        return response()->json([
            'medication' => MedicationResource::collection($medication)
        ], 200);
    }
    public function store(StoreMedicationRequest $request)
    {
        $validate = $request->validated();
        $create = Medication::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => new MedicationResource($create)
        ], 201);
    }
    public function update(UpdateMedicationRequest $request, Medication $medication)
    {
        $validatedDate = $request->validated();

        $medication->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'medication' => new MedicationResource($medication)
        ], 200);
    }
    public function destroy(Medication $medication)
    {

        $medication->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show(Medication $medication)
    {

        return response()->json([
            'medication' => new MedicationResource($medication)
        ], 200);
    }
}
