<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Message;
use Illuminate\Http\JsonResponse;

class ContactApiController extends Controller
{
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $message = Message::create($request->validated() + [
            'source' => 'website',
            'status' => 'unread',
        ]);

        return response()->json([
            'success' => true,
            'data' => $message,
            'message' => 'تم إرسال رسالتك بنجاح',
        ], 201);
    }
}
