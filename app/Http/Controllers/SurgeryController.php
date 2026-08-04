<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSurgeryRequest;
use App\Http\Requests\UpdateSurgeryRequest;
use App\Http\Resources\SurgeryResource;
use App\Models\Surgery;
use Illuminate\Http\Request;

class SurgeryController extends Controller
{
    public function index()
    {
        $surgery = Surgery::all();
        return response()->json([
            'surgery' => SurgeryResource::collection($surgery)
        ], 200);
    }
    public function store(StoreSurgeryRequest $request)
    {
        $validate = $request->validated();
        $create = Surgery::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => new SurgeryResource($create)
        ], 201);
    }
    public function update(UpdateSurgeryRequest $request, Surgery $surgery)
    {
        $validatedDate = $request->validated();

        $surgery->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'surgery' => new SurgeryResource($surgery)
        ], 200);
    }

    public function destroy(Surgery $surgery)
    {

        $surgery->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show(Surgery $surgery)
    {

        return response()->json([
            'surgery' => new SurgeryResource($surgery)
        ], 200);
    }
}
