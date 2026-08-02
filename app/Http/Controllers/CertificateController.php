<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificateRequest;
use App\Http\Requests\UpdateCertificateRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $valditedate = Certificate::all();
        return response()->json([
            'valdit' => $valditedate
        ], 200);
    }
    public function store(StoreCertificateRequest $request)
    {
        $valditedate = $request->validated();
        $path = $request->file('image')->store('certificates', 'public');
        $valditedate['image_path'] = $path;
        $valditedate['user_id'] = $request->user()->id;

        $file = Certificate::create($valditedate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'file' => $file
        ], 200);
    }
    public function show($id)
    {
        $show = Certificate::find($id);
        if (!$show) {
            return response()->json([
                'message' => 'هذه الفاتورة ليست موجوده'

            ], 404);
        }
        return response()->json([
            'show' => $show
        ], 200);
    }
    public function update(UpdateCertificateRequest $request, $id)
    {
        $valditedate = $request->validated();
        $certificate  = Certificate::find($id);
        if (!$certificate) {
            return response()->json([
                'message' => 'حدث خطا اثناء التعديل'
            ], 404);
        }
        $certificate->update($valditedate);
        return response()->json([
            'message' =>  'تم التعديل با نجاح',
            'payment' =>  $certificate
        ], 200);
    }
    public function destroy($id)
    {
        $certificate  = Certificate::find($id);
        if (!$certificate) {
            return response()->json([
                'message' => 'حدث خطا اثناء الحذف'
            ], 404);
        }
        $certificate->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
