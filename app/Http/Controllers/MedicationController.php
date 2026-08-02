<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicationRequest;
use App\Http\Requests\UpdateMedicationRequest;
use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index()
    {
        $medication = Medication::all();
        return response()->json([
            'medication' => $medication
        ], 200);
    }
    public function store(StoreMedicationRequest $request)
    {
        $validate = $request->validated();
        $create = Medication::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => $create
        ], 201);
    }
    public function update(UpdateMedicationRequest $request, $id)
    {
        $validatedDate = $request->validated();
        $medication = Medication::find($id);
        if (!$medication) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $medication->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'chroincD' => $medication
        ], 200);
    }
    public function destroy($id)
    {
        $medication = Medication::find($id);
        if (!$medication) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $medication->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show($id)
    {
        $medication = Medication::find($id);
        if (!$medication) {
            return response()->json([
                'message' => 'هذا المريض ليس موجود'

            ], 404);
        }
        return response()->json([
            'medication' => $medication
        ], 200);
    }
}
