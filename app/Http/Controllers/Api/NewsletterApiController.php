<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;

class NewsletterApiController extends Controller
{
    public function store(StoreSubscriberRequest $request): JsonResponse
    {
        // Duplicate emails still get a success response (identical UX, no enumeration).
        Subscriber::firstOrCreate(['email' => $request->validated()['email']]);

        return response()->json([
            'success' => true,
            'message' => 'تم الاشتراك بنجاح',
        ], 201);
    }
}
