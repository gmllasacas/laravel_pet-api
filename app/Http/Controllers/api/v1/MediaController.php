<?php

namespace App\Http\Controllers\api\v1;

use App\Classes\Media\PetProfilePicture;
use App\Classes\Media\UserProfilePicture;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadProfileImageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * Upload an user profile picture
     *
     * @param UploadProfileImageRequest $request
     *
     * @return JsonResponse
     */
    public function uploadUserProfileImage(UploadProfileImageRequest $request): JsonResponse
    {
        try {
            $user_profile_picture = new UserProfilePicture($request->image);
            $user_profile_picture->setFileName($request->user()->id . time());
            $result = $user_profile_picture->save();

            return response()->json(['data' => $result]  , 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Upload a pet profile picture
     *
     * @param UploadProfileImageRequest $request
     *
     * @return JsonResponse
     */
    public function uploadPetProfileImage(UploadProfileImageRequest $request): JsonResponse
    {
        try {
            $pet_profile_picture = new PetProfilePicture($request->image);
            $pet_profile_picture->setFileName($request->user()->id . time());
            $result = $pet_profile_picture->save();

            return response()->json(['data' => $result]  , 200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
