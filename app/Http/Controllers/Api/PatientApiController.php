<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientApiController extends Controller
{
    /** Response shape matches the Next.js /api/patients route. */
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = max(1, (int) $request->query('limit', 10));
        $search = $request->query('search');

        $query = Patient::whereNotNull('file_number')->orderBy('file_number');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name_ar', 'like', "%{$search}%")
                    ->orWhere('last_name_ar', 'like', "%{$search}%")
                    ->orWhere('file_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => collect($paginator->items())->map(fn (Patient $p) => [
                'id' => $p->id,
                'fileNumber' => $p->file_number,
                'firstNameAr' => $p->first_name_ar,
                'lastNameAr' => $p->last_name_ar,
                'phone' => $p->phone,
                'email' => $p->email,
                'dateOfBirth' => $p->date_of_birth?->toDateString(),
                'status' => $p->medical_history['status'] ?? 'active',
            ]),
            'pagination' => [
                'page' => $paginator->currentPage(),
                'limit' => $paginator->perPage(),
                'total' => $paginator->total(),
                'totalPages' => $paginator->lastPage(),
            ],
        ]);
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $data = $request->validated();

        // File number format matches generateFileNumber() in src/lib/utils.ts
        do {
            $fileNumber = 'P' . date('Y') . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        } while (Patient::where('file_number', $fileNumber)->exists());

        $patient = Patient::create([
            'file_number' => $fileNumber,
            'first_name_ar' => $data['firstNameAr'],
            'last_name_ar' => $data['lastNameAr'],
            'phone' => $data['phone'],
            'phone_alt' => $data['phoneAlt'] ?? null,
            'email' => $data['email'] ?? null,
            'date_of_birth' => $data['dateOfBirth'] ?? null,
            'national_id' => $data['nationalId'] ?? null,
            'address' => $data['address'] ?? null,
            'blood_type' => $data['bloodType'] ?? null,
            'emergency_contact' => $data['emergencyContact'] ?? null,
            'medical_history' => ['status' => 'active'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $patient,
            'message' => 'تم إضافة المريضة بنجاح',
        ], 201);
    }
}
