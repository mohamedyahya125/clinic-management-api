<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdateAppointmentRequest;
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
            'data' => $data
        ], 201);
    }
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->get();
        return response()->json([
            'app' => $appointments
        ], 200);
    }
    public function show($id)
    {
        $data = Appointment::with(['patient', 'doctor'])->find($id);
        if (!$data) {
            return response()->json([
                'message' => 'ليس موجود'
            ], 404);
        }
        return response()->json([
            'message' => 'العرض با نجاح',
            'data' => $data
        ], 200);
    }
    public function update(UpdateAppointmentRequest $request, $id)
    {
        $validated = $request->validated();
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'message' => 'التوقيت ليس متوفر'
            ], 404);
        }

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
            'appointment' => $appointment
        ]);
    }
    public function destroy($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json([
                'message' => "التوقيت ليس موجود"
            ], 404);
        }
        $appointment->delete();
        return response()->json([
            'message' => "تم الحذف با نجاح",
        ], 200);;
    }
}
