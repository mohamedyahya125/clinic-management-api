<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAllergyRequest;
use App\Http\Requests\UpdateAllergyRequest;
use App\Models\Allergy;
use Illuminate\Http\Request;

class AllergyController extends Controller
{
    public function index()
    {
        $allergy = Allergy::all();
        return response()->json([
            'allergy' => $allergy
        ], 200);
    }
    public function store(StoreAllergyRequest $request)
    {
        $validate = $request->validated();
        $create = Allergy::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => $create
        ], 201);
    }

    public function update(UpdateAllergyRequest $request, $id)
    {
        $validatedDate = $request->validated();
        $allergy = Allergy::find($id);
        if (!$allergy) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $allergy->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'chroincD' => $allergy
        ], 200);
    }
    public function destroy($id)
    {
        $allergy = Allergy::find($id);
        if (!$allergy) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $allergy->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show($id)
    {
        $allergy = Allergy::find($id);
        if (!$allergy) {
            return response()->json([
                'message' => 'هذا المريض ليس موجود'

            ], 404);
        }
        return response()->json([
            'allergy' => $allergy
        ], 200);
    }
}
