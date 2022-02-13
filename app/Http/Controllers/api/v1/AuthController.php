<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Requests\RecoverPasswordRequest;
use App\Http\Requests\RegisterAuthRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends UserController
{
    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getToken(Request $request): JsonResponse
    {
        try {
            $login = $request->validate([
                'email' => 'required|string',
                'password' => 'required|string',
            ]);

            if (!Auth::attempt($login)) {
                return response()->json(['message' => 'Your email or password are incorrect.'], 403);
            }

            $user = Auth::user();

            $access_token = $user->createToken('authToken', $user->getScopes())->accessToken;

            return response()->json(
                [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'access_token' => $access_token,
                ],
                200
            );

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Your email or password are incorrect.'], 403);
        }
    }

    /**
     * Register a new user
     *
     * @param RegisterAuthRequest $request
     *
     * @return JsonResponse
     */
    public function register(RegisterAuthRequest $request): JsonResponse
    {
        try {
            $this->user_repository->create([
                'role' => 'pet_parent',
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'accepts_legal' => $request->accepts_legal,
                'accepts_sms' => $request->accepts_sms
            ]);

            return response()->json(['message' => 'Your account has been created.'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Send a recovery password email
     *
     * @param RecoverPasswordRequest $request
     *
     * @return JsonResponse
     */
    public function recoverPassword(RecoverPasswordRequest $request): JsonResponse
    {
        try {
            $this->user_repository->setUser(User::where('email', $request->email)->first());
            $this->user_repository->sendRecoverPasswordEmail();

            return response()->json(['message' => 'Password recovery mail sent successfully'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Reset password for a specific user
     *
     * Update password for the new password sent to the user linked to the
     * used token.
     *
     * @param ResetPasswordRequest $request
     *
     * @return JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $request->user()->password = Hash::make($request->new_password);
            $request->user()->save();

            $request->user()->removeTokens();

            return response()->json(['message' => 'Your password has been reset.'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
