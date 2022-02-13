<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProfileIconRequest;
use App\Http\Resources\ProfileIconCollection;
use App\Http\Resources\AppointmentResource;
use App\Repositories\ProfileIconRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Classes\Media\UserProfilePicture;
use App\Models\ProfileIcon;

class ProfileIconController extends Controller
{
    /**
     * @var ProfileIconRepository
     */
    protected $profileicon_repository;

    /**
     * ProfileIconController constructor.
     *
     * @param ProfileIconRepository $profileicon_repository
     */
    public function __construct(ProfileIconRepository $profileicon_repository)
    {
        $this->profileicon_repository = $profileicon_repository;
    }

    /**
     * List profile icons by user logged user
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $profileicons = $this->profileicon_repository->getList($request->user()->id);

        return response()->json(['data' => $profileicons->toArray()], 200);
    }

    /**
     * Store a new profile icon
     *
     * @param StoreProfileIconRequest $request
     *
     * @return JsonResponse
     */
    public function store(StoreProfileIconRequest $request): JsonResponse
    {
        try {
            $user_profile_picture = new UserProfilePicture($request->image);
            $user_profile_picture->setFileName($request->user()->id . time());
            $pictures = $user_profile_picture->save();
            $profileicon_id = 0;
            $response = [];

            foreach ($pictures as $size => $image) {
                $profileicon = new ProfileIcon();
                $this->profileicon_repository->setProfileIcon($profileicon);

                $this->profileicon_repository->create(
                    [
                        'user_id' => $request->user()->id,
                        'tag' => $size,
                        'image' => $image,
                    ]
                );
                if ($size == 'image') {
                    $profileicon_id = $profileicon->id;
                    $response['id'] = $profileicon_id;
                }
                $response[$size] = $image;
                $profileicon->update(['parent_profile_icon' => $profileicon_id]);
            }

            return response()->json(['message' => 'Profile icon(s) created successfully', 'data' => $response], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
