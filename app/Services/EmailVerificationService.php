<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Events\Verified;

class EmailVerificationService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Verify user email with hash
     */
    public function verify(int $userId, string $hash): array
    {
        $user = $this->userRepository->findById($userId);

        if (! $user) {
            return [
                'success' => false,
                'message' => 'User not found',
                'status' => 404,
            ];
        }

        if (! hash_equals($hash, sha1($user->getEmailForVerification()))) {
            return [
                'success' => false,
                'message' => 'Invalid verification link',
                'status' => 403,
            ];
        }

        if ($user->hasVerifiedEmail()) {
            return [
                'success' => true,
                'message' => 'Email already verified',
                'status' => 200,
            ];
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return [
            'success' => true,
            'message' => 'Email verified successfully',
            'status' => 200,
        ];
    }

    /**
     * Resend verification email to authenticated user
     */
    public function resend(User $user): array
    {
        if ($user->hasVerifiedEmail()) {
            return [
                'success' => true,
                'message' => 'Email already verified',
                'status' => 200,
            ];
        }

        $user->sendEmailVerificationNotification();

        return [
            'success' => true,
            'message' => 'Verification email resent',
            'status' => 200,
        ];
    }

    /**
     * Resend verification email by email address (no auth required)
     */
    public function resendByEmail(string $email): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            return [
                'success' => false,
                'message' => 'User not found',
                'status' => 404,
            ];
        }

        if ($user->hasVerifiedEmail()) {
            return [
                'success' => true,
                'message' => 'Email already verified',
                'status' => 200,
            ];
        }

        $user->sendEmailVerificationNotification();

        return [
            'success' => true,
            'message' => 'Verification email resent',
            'status' => 200,
        ];
    }
}
