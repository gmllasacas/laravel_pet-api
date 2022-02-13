<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdateProfileIconRequest;
use App\Http\Resources\ProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends UserController
{
    /**
     * Register a new user
     *
     * @param StoreProfileRequest $request
     *
     * @return JsonResponse
     */
    public function store(StoreProfileRequest $request): JsonResponse
    {
        try {
            $this->user_repository->create([
                'role' => $request->role,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'accepts_legal' => $request->accepts_legal,
                'accepts_sms' => $request->accepts_sms
            ]);

            return response()->json(['message' => 'Account has been created.'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Return a specific user data
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        return (new ProfileResource($request->user()))->response()->setStatusCode(200);
    }

    /**
     * Update a specific user
     *
     * @param UpdateProfileRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        try {
            $this->user_repository->setUser($request->user());

            $this->user_repository->update($request->input());

            return response()->json(['message' => 'Profile updated successfully'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Update password for the current user
     *
     * @param UpdatePasswordRequest $request
     *
     * @return JsonResponse
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        try {
            $new_password= Hash::make($request->new_password);

            if (!Hash::check($request->current_password, $request->user()->password)) {
                return response()->json(['message' => "Your current password is incorrect."], 403);
            }

            $request->user()->password = $new_password;
            $request->user()->save();

            return response()->json(['message' => 'Password updated successfully'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Update a specific user
     *
     * @param UpdateProfileIconRequest $request
     *
     * @return JsonResponse
     */
    public function updateIcon(UpdateProfileIconRequest $request): JsonResponse
    {
        try {
            $this->user_repository->setUser($request->user());

            $this->user_repository->update($request->input());

            return response()->json(['message' => 'Profile icon updated successfully'], 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
