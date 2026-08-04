<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $valditedate = Payment::all();
        return response()->json([
            'payment' => PaymentResource::collection($valditedate)
        ], 200);
    }
    public function store(StorePaymentRequest $request)
    {
        $valdited = $request->validated();
        $create = Payment::create($valdited);
        return response()->json([
            'message' => 'تم الانشاء با نجاح',
            'payment' => new PaymentResource($create)
        ], 201);
    }
    public function show(Payment $payment)
    {

        return response()->json([
            'payment' => new PaymentResource($payment)
        ], 200);
    }
    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        $valditedate = $request->validated();

        $payment->update($valditedate);
        return response()->json([
            'message' =>  'تم التعديل با نجاح',
            'payment' =>  new PaymentResource($payment)
        ], 200);
    }
    public function destroy(Payment $payment)
    {

        $payment->delete();
        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }
}
