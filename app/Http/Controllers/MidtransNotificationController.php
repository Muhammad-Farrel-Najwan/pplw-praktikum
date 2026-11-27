<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request, PaymentService $paymentService): JsonResponse
    {
        try {
            $paymentService->handleNotification($request->all());
        } catch (ValidationException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal error',
            ], 500);
        }

        return response()->json(['status' => 'ok']);
    }
}
