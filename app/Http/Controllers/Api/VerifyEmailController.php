<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VerifyEmailController extends Controller
{
    public function __construct(
        protected EmailVerificationService $verificationService
    ) {}

    public function verify(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
            'hash' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid data',
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->verificationService->verify(
            $request->id,
            $request->hash
        );

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }

    /**
     * Resend verification email (requires authentication)
     */
    public function resend(Request $request): JsonResponse
    {
        $result = $this->verificationService->resend($request->user());

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }

    /**
     * Resend verification email by email address (no auth required)
     */
    public function resendByEmail(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->verificationService->resendByEmail($request->email);

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }
}
