<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Http\Resources\VisitResource;
use App\Models\Visit;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index()
    {
        $visit = Visit::all();
        return response()->json([
            'visit' => VisitResource::collection($visit)
        ], 200);
    }
    public function store(StoreVisitRequest $request)
    {
        $validated = $request->validated();
        $existingVisit  = Visit::where('appointment_id', $validated['appointment_id'])->first();
        if ($existingVisit) {
            return response()->json([
                'message' => 'يوجد زيارة في هذا الموعد'
            ], 409);
        }
        $visit = Visit::create($validated);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'visit' => new VisitResource($visit)
        ], 201);
    }
    public function show(Visit $visit)
    {

        return response()->json([
            'visit' => new VisitResource($visit)

        ], 200);
    }
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $validated = $request->validated();

        $visit->update($validated);
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'visit' => new VisitResource($visit)
        ], 200);
    }
    public function destroy(Visit $visit)
    {

        $visit->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
