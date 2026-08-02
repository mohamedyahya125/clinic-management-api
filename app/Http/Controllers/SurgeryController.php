<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSurgeryRequest;
use App\Http\Requests\UpdateSurgeryRequest;
use App\Models\Surgery;
use Illuminate\Http\Request;

class SurgeryController extends Controller
{
    public function index()
    {
        $surgery = Surgery::all();
        return response()->json([
            'surgery' => $surgery
        ], 200);
    }
    public function store(StoreSurgeryRequest $request)
    {
        $validate = $request->validated();
        $create = Surgery::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => $create
        ], 201);
    }
    public function update(UpdateSurgeryRequest $request, $id)
    {
        $validatedDate = $request->validated();
        $surgery = Surgery::find($id);
        if (!$surgery) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $surgery->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'chroincD' => $surgery
        ], 200);
    }

    public function destroy($id)
    {
        $surgery = Surgery::find($id);
        if (!$surgery) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $surgery->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show($id)
    {
        $surgery = Surgery::find($id);
        if (!$surgery) {
            return response()->json([
                'message' => 'هذا المريض ليس موجود'

            ], 404);
        }
        return response()->json([
            'surgery' => $surgery
        ], 200);
    }
}
