<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChronicDiseaseRequest;
use App\Http\Requests\UpdateChronicDiseaseRequest;
use App\Models\ChronicDisease;
use App\Models\Patient;
use Illuminate\Http\Request;

class ChronicDiseaseController extends Controller
{
    public function index()
    {
        $chronic = ChronicDisease::all();
        return response()->json([
            'chronic' => $chronic
        ], 200);
    }
    public function store(StoreChronicDiseaseRequest $request)
    {
        $validate = $request->validated();
        $create = ChronicDisease::create($validate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'create' => $create
        ], 201);
    }

    public function update(UpdateChronicDiseaseRequest $request, $id)
    {
        $validatedDate = $request->validated();
        $chroincD = ChronicDisease::find($id);
        if (!$chroincD) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $chroincD->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'chroincD' => $chroincD
        ], 200);
    }

    public function destroy($id)
    {
        $chrodelete = ChronicDisease::find($id);
        if (!$chrodelete) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $chrodelete->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function show($id)
    {
        $chroshow = ChronicDisease::find($id);
        if (!$chroshow) {
            return response()->json([
                'message' => 'هذا المريض ليس موجود'

            ], 404);
        }
        return response()->json([
            'chroshow' => $chroshow
        ], 200);
    }
}
