<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttachmentRequest;
use App\Http\Requests\UpdateAttachmentRequest;
use App\Http\Resources\AttachmentResource;
use App\Http\Resources\PatientResource;
use App\Models\Attachment;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function index()
    {
        $attachment = Attachment::with('patient')->get();
        return response()->json([
            'attachment' => AttachmentResource::collection($attachment)
        ], 200);
    }
    public function store(StoreAttachmentRequest $requset)
    {
        $valdiatedate = $requset->validated();
        $path = $requset->file('file')->store('attachments', 'public');
        $valdiatedate['file_path'] = $path;
        $file =  Attachment::create($valdiatedate);
        $file->load('patient');
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'attachment' => new AttachmentResource($file)
        ], 201);
    }
    public function show(Attachment $attachment)
    {
        $attachment->load('patient');
        return response()->json([
            'show' => new AttachmentResource($attachment)
        ], 200);
    }
    public function update(UpdateAttachmentRequest $requset, Attachment $attachment)
    {
        $validatedDate = $requset->validated();

        $attachment->update($validatedDate);
        $attachment->load('patient');
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'attachment' => new AttachmentResource($attachment)
        ], 200);
    }
    public function destroy(Attachment $attachment)
    {

        $attachment->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
