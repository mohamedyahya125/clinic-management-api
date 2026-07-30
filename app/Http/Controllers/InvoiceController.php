<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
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
            'invoice' => $invoice
        ], 201);
    }
    public function index()
    {
        $invoice = Invoice::with('appointment')->get();
        return response()->json([
            'invoice' => $invoice
        ], 200);
    }
    public function show($id)
    {
        $invoice = Invoice::with('appointment')->find($id);
        if (!$invoice) {
            return response()->json([
                'message' => 'الفاتورة ليس موجوده'
            ], 404);
        }
        return response()->json([
            'invoice' => $invoice
        ], 200);
    }
    public function update(UpdateInvoiceRequest $request, $id)
    {
        $validated = $request->validated();
        $invoice = Invoice::find($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'الفاتورة ليست موجوده'
            ], 404);
        }

        $invoice->update($validated);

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
            'invoice' => $invoice
        ], 200);
    }
    public function destroy($id)
    {
        $invoice = Invoice::find($id);
        if (!$invoice) {
            return response()->json([
                'message' => 'الفاتورة ليست موجوده'
            ], 404);
        }
        $invoice->delete();
        return response()->json([
            'message' => 'تم الحذف با نجاح'
        ], 200);
    }
}
