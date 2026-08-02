<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $valditedate = Payment::all();
        return response()->json([
            'valdit' => $valditedate
        ], 200);
    }
    public function store(StorePaymentRequest $request)
    {
        $valdited = $request->validated();
        $create = Payment::create($valdited);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'create' => $create
        ], 201);
    }
    public function show($id)
    {
        $show = Payment::find($id);
        if (!$show) {
            return response()->json([
                'message' => 'هذه الفاتورة ليست موجوده'

            ], 404);
        }
        return response()->json([
            'show' => $show
        ], 200);
    }
    public function update(UpdatePaymentRequest $request, $id)
    {
        $valditedate = $request->validated();
        $payment  = Payment::find($id);
        if (!$payment) {
            return response()->json([
                'message' => 'حدث خطا اثناء التعديل'
            ], 404);
        }
        $payment->update($valditedate);
        return response()->json([
            'message' =>  'تم التعديل با نجاح',
            'payment' =>  $payment
        ], 200);
    }
    public function destroy($id)
    {
        $payment  = Payment::find($id);
        if (!$payment) {
            return response()->json([
                'message' => 'حدث خطا اثناء الحذف'
            ], 404);
        }
        $payment->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
