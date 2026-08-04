<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChronicDiseaseRequest;
use App\Http\Requests\UpdateChronicDiseaseRequest;
use App\Http\Resources\ChronicDiseaseResource;
use App\Models\ChronicDisease;
use App\Models\Patient;
use Illuminate\Http\Request;

class ChronicDiseaseController extends Controller
{
    public function index()
    {
        $chronic = ChronicDisease::with('patient')->get();
        return response()->json([
            'chronic' => ChronicDiseaseResource::collection($chronic)
        ], 200);
    }
    public function store(StoreChronicDiseaseRequest $request)
    {
        $validate = $request->validated();
        $create = ChronicDisease::create($validate);
        $create->load('patient');
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => new ChronicDiseaseResource($create)
        ], 201);
    }

    public function update(UpdateChronicDiseaseRequest $request, ChronicDisease $chronicDisease)
    {
        $validatedDate = $request->validated();

        $chronicDisease->update($validatedDate);
        $chronicDisease->load('patient');
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'chroincD' => new ChronicDiseaseResource($chronicDisease)
        ], 200);
    }

    public function destroy(ChronicDisease $chronicDisease)
    {

        $chronicDisease->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show(ChronicDisease $chronicDisease)
    {
        $chronicDisease->load('patient');
        return response()->json([
            'chroshow' => new ChronicDiseaseResource($chronicDisease)
        ], 200);
    }
}
