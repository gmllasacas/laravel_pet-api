<?php

namespace App\Repositories;

use App\Exceptions\CouldNotCreateANewProfileIconException;
use App\Exceptions\CouldNotListProfileIconsException;
use App\Models\ProfileIcon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Classes\Media\UserProfilePicture;

class ProfileIconRepository
{
    /**
     * @var ProfileIcon
     */
    protected $model;

    /**
     * ProfileIconRepository constructor.
     *
     * @param ProfileIcon $profileicon
     */
    public function __construct(ProfileIcon $profileicon)
    {
        $this->model = $profileicon;
    }

    /**
     * Set a new profileicon model into de model attribute
     *
     * @param ProfileIcon $profileicon
     */
    public function setProfileIcon(ProfileIcon $profileicon)
    {
        $this->model = $profileicon;
    }

    /**
     * Create a new pet profile
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotCreateANewProfileIconException
     */
    public function create(array $data): void
    {
        try {
            DB::beginTransaction();

            $this->model->parent_profile_icon = 0;
            $this->model->user_id = $data['user_id'];
            $this->model->tag = $data['tag'];
            $this->model->image = $data['image'];
            $this->model->save();
            $this->model->refresh();

            DB::commit();

            Log::info(
                'Creating profile icon: Profile Icon(s) created successfully, ' .
                'data: ' . json_encode($data)
            );
        } catch (\Throwable $e) {
            DB::rollback();

            $message = 'Creating profile icon: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewProfileIconException($message);
        }
    }

    /**
     * Return list of the icons from a specific user
     *
     * @param int $user_id
     *
     * @return mixed
     *
     * @throws CouldNotListProfileIconsException
     */
    public function getList(int $user_id)
    {
        try {
            $data = $this->model->where('user_id', $user_id)->get()->toArray();
            $data_grouped = collect($data)->groupBy('parent_profile_icon');
            $return = collect();
            foreach ($data_grouped as $key => $value) {
                $array = [];
                foreach ($value as $key_inner => $value_inner) {
                    $array[$value_inner['tag']] = $value_inner['image'];
                }
                $return->push(array_merge(['id' => $value[0]['id']], $array));
            }
            return $return;
        } catch (\Throwable $e) {
            $message = 'List profile icons: Error listing profile icons, ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotListProfileIconsException($message);
        }
    }
}
