<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Notification;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request)
    {
        $validatedData = $request->validated();
        $data = Appointment::create($validatedData);
        Notification::notify($validatedData['doctor_id'], 'new_appointment', 'موعد جديد', 'تم حجز موعد جديد لك');
        return response()->json([
            'message' => 'تم الانشاء بنجاح',
            'data' => new AppointmentResource($data)
        ], 201);
    }
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->get();
        return response()->json([
            'app' => AppointmentResource::collection($appointments)
        ], 200);
    }
    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);

        return response()->json([
            'message' => 'العرض با نجاح',
            'data' => new AppointmentResource($appointment)
        ], 200);
    }
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $validated = $request->validated();


        $appointment->update($validated);

        if (isset($validated['status']) && $validated['status'] === 'cancelled') {
            Notification::notify(
                $appointment->doctor_id,
                'appointment_cancelled',
                'إلغاء موعد',
                'تم إلغاء موعد بتاريخ ' . $appointment->appointment_date
            );
        }

        return response()->json([
            'message' => 'تم التعديل با نجاح',
            'appointment' => new AppointmentResource($appointment)
        ]);
    }
    public function destroy(Appointment $appointment)
    {

        $appointment->delete();
        return response()->json([
            'message' => "تم الحذف با نجاح",
        ], 200);;
    }
}
