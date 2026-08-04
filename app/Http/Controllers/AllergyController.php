<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAllergyRequest;
use App\Http\Requests\UpdateAllergyRequest;
use App\Http\Resources\AllergyResource;
use App\Models\Allergy;
use Illuminate\Http\Request;

class AllergyController extends Controller
{
    public function index()
    {
        $allergy = Allergy::with('patient')->get();
        return response()->json([
            'allergy' => AllergyResource::collection($allergy)
        ], 200);
    }
    public function store(StoreAllergyRequest $request)
    {
        $validate = $request->validated();
        $create = Allergy::create($validate);
        $create->load('patient');
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'allergy' => new AllergyResource($create)
        ], 201);
    }

    public function update(UpdateAllergyRequest $request, Allergy $allergy)
    {
        $validatedDate = $request->validated();
        $allergy->update($validatedDate);
        $allergy->load('patient');

        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'allergy' =>  new AllergyResource($allergy)
        ], 200);
    }
    public function destroy(Allergy $allergy)
    {

        $allergy->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show(Allergy $allergy)
    {
        $allergy->load('patient');

        return response()->json([
            'allergy' => new AllergyResource($allergy)
        ], 200);
    }
}
