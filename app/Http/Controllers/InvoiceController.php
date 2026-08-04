<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Notification;

class InvoiceController extends Controller
{
    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();
        $invoice = Invoice::create($validated);

        return response()->json([
            'message' => 'تم الانشاء يا نجاح',
            'invoice' => new InvoiceResource($invoice)
        ], 201);
    }
    public function index()
    {
        $invoice = Invoice::with('appointment')->get();
        return response()->json([
            'invoice' => InvoiceResource::collection($invoice)
        ], 200);
    }
    public function show(Invoice $invoice)
    {
        $invoice->load('appointment');
        return response()->json([
            'invoice' => new InvoiceResource($invoice)
        ], 200);
    }
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();

        $invoice->update($validated);
        $invoice->load('appointment');
        if (isset($validated['status']) && $validated['status'] === 'paid') {
            Notification::notify(
                $invoice->appointment->doctor_id,
                'invoice_paid',
                'فاتورة مدفوعة',
                'تم دفع فاتورة بقيمة ' . $invoice->amount . ' جنيه'
            );
        }

        return response()->json([
            'message' => 'تم التعديل بنجاح',
            'invoice' => new InvoiceResource($invoice)
        ], 200);
    }
    public function destroy(Invoice $invoice)
    {

        $invoice->delete();
        return response()->json([
            'message' => 'تم الحذف با نجاح'
        ], 200);
    }
}
