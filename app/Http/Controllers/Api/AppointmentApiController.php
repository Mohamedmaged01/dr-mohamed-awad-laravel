<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class AppointmentApiController extends Controller
{
    /** Response shape matches the Next.js /api/appointments route. */
    public function index(): JsonResponse
    {
        $appointments = Appointment::with(['patient', 'branch'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get()
            ->map(fn (Appointment $a) => [
                'id' => $a->id,
                'patientName' => trim($a->patient->first_name_ar . ' ' . $a->patient->last_name_ar),
                'service' => $a->type,
                'date' => $a->appointment_date->toDateString(),
                'time' => substr($a->appointment_time, 0, 5),
                'status' => $a->status->value,
                'branch' => $a->branch->working_hours['short'] ?? $a->branch->name_ar,
            ]);

        return response()->json(['success' => true, 'data' => $appointments]);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Quick-booked visitors are matched/created by phone; they get no file
        // number (registration at the clinic assigns one).
        $nameParts = preg_split('/\s+/', trim($data['name']), 2);
        $patient = Patient::firstOrCreate(
            ['phone' => $data['phone']],
            [
                'first_name_ar' => $nameParts[0],
                'last_name_ar' => $nameParts[1] ?? '',
                'email' => $data['email'] ?? null,
            ]
        );

        $service = Service::find($data['service']);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'branch_id' => $data['branch'],
            'service_id' => $service?->id,
            'appointment_date' => $data['date'],
            'appointment_time' => ($data['time'] ?? null) ?: '09:00',
            'status' => 'pending',
            'type' => $service?->name_ar,
            'patient_notes' => $data['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'data' => $appointment,
            'message' => 'تم حجز الموعد بنجاح',
        ], 201);
    }
}
