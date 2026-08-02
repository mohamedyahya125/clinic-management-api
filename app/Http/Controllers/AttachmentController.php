<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttachmentRequest;
use App\Http\Requests\UpdateAttachmentRequest;
use App\Models\Attachment;
use Attribute;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function index()
    {
        $indexs = Attachment::all();
        return response()->json([
            'indexs' => $indexs
        ], 200);
    }
    public function store(StoreAttachmentRequest $requset)
    {
        $valdiatedate = $requset->validated();
        $path = $requset->file('file')->store('attachments', 'public');
        $valdiatedate['file_path'] = $path;
        $file =  Attachment::create($valdiatedate);
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'path' => $file
        ]);
    }
    public function show($id)
    {
        $show = Attachment::find($id);
        if (!$show) {
            return response()->json([
                'message' => 'هناك خطا'
            ], 404);
        }
        return response()->json([
            'show' => $show
        ], 200);
    }
    public function update(UpdateAttachmentRequest $requset, $id)
    {
        $validatedDate = $requset->validated();
        $attachment = Attachment::find($id);
        if (!$attachment) {
            return response()->json([
                'message' => 'حدث خطا ما '
            ], 404);
        }
        $attachment->update($validatedDate);
        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'attachment' => $attachment
        ], 200);
    }
    public function destroy($id)
    {
        $attac = Attachment::find($id);
        if (!$attac) {
            return response()->json([
                'message' => 'حدث خطا ما اثناء الحذف'
            ], 404);
        }
        $attac->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
