<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Visit;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index()
    {
        $visit = Visit::all();
        return response()->json([
            'visit' => $visit
        ], 200);
    }
    public function store(StoreVisitRequest $request)
    {
        $validated = $request->validated();
        $visit = Visit::where('appointment_id', $validated['appointment_id'])->first();
        if ($visit) {
            return response()->json([
                'message' => 'يوجد زيارة في هذا الموعد'
            ], 409);
        }
        $visit = Visit::create($validated);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'visit' => $visit
        ], 201);
    }
    public function show($id)
    {
        $visit = Visit::find($id);
        if (!$visit) {
            return response()->json([
                'message' => 'هذا الزيارة ليس موجود'
            ], 404);
        }
        return response()->json([
            'visit' => $visit

        ], 200);
    }
    public function update(UpdateVisitRequest $request, $id)
    {
        $validated = $request->validated();
        $visit = Visit::find($id);
        if (!$visit) {
            return response()->json([
                'message' => 'الزيارة ليس موجود'
            ], 404);
        }
        $visit->update($validated);
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'visit' => $visit
        ], 200);
    }
    public function destroy($id)
    {
        $visit = Visit::find($id);
        if (!$visit) {
            return response()->json([
                'message' => 'لم يتم الحذف بنجاح'
            ], 404);
        }
        $visit->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
