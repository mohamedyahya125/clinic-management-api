<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificateRequest;
use App\Http\Requests\UpdateCertificateRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\CertificatetResource;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $valditedate = Certificate::all();
        return response()->json([
            'certificates' => CertificatetResource::collection($valditedate)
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
            'certificate' => new CertificatetResource($file)
        ], 201);
    }
    public function show(Certificate $certificate)
    {

        return response()->json([
            'certificate' => new CertificatetResource($certificate)
        ], 200);
    }
    public function update(UpdateCertificateRequest $request, Certificate $certificate)
    {
        $valditedate = $request->validated();

        $certificate->update($valditedate);
        return response()->json([
            'message' =>  'تم التعديل با نجاح',
            'certificate' =>  new CertificatetResource($certificate)
        ], 200);
    }
    public function destroy(Certificate $certificate)
    {

        $certificate->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
