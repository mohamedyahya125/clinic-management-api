<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyHistoryRequest;
use App\Http\Requests\UpdateFamilyHistoryRequest;
use App\Models\FamilyHistory;
use Illuminate\Http\Request;

class FamilyHistoryController extends Controller
{
    public function index()
    {
        $family = FamilyHistory::all();
        return response()->json([
            'family' => $family
        ], 200);
    }

    public function store(StoreFamilyHistoryRequest $request)
    {
        $validated = $request->validated();

        $family = FamilyHistory::create($validated);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'family' => $family
        ], 201);
    }
    public function show($id)
    {
        $family = FamilyHistory::find($id);
        if (!$family) {
            return response()->json([
                'message' => 'هذا القريب ليس موجود'
            ], 404);
        }
        return response()->json([
            'family' => $family

        ], 200);
    }
    public function update(UpdateFamilyHistoryRequest $request, $id)
    {
        $validated = $request->validated();
        $family = FamilyHistory::find($id);
        if (!$family) {
            return response()->json([
                'message' => 'المرفق ليس موجود'
            ], 404);
        }
        $family->update($validated);
        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'emerge' => $family
        ], 200);
    }
    public function destroy($id)
    {
        $destory = FamilyHistory::find($id);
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
