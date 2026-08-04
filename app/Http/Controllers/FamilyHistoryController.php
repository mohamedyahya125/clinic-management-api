<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyHistoryRequest;
use App\Http\Requests\UpdateFamilyHistoryRequest;
use App\Http\Resources\FamilyResource;
use App\Models\FamilyHistory;
use Illuminate\Http\Request;

class FamilyHistoryController extends Controller
{
    public function index()
    {
        $family = FamilyHistory::all();
        return response()->json([
            'family' => FamilyResource::collection($family)
        ], 200);
    }

    public function store(StoreFamilyHistoryRequest $request)
    {
        $validated = $request->validated();

        $family = FamilyHistory::create($validated);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'family' => new FamilyResource($family)
        ], 201);
    }
    public function show(FamilyHistory $familyHistory)
    {

        return response()->json([
            'family' => new FamilyResource($familyHistory)

        ], 200);
    }
    public function update(UpdateFamilyHistoryRequest $request, FamilyHistory $familyHistory)
    {
        $validated = $request->validated();

        $familyHistory->update($validated);
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'family' => new FamilyResource($familyHistory)
        ], 200);
    }
    public function destroy(FamilyHistory $familyHistory)
    {

        $familyHistory->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
