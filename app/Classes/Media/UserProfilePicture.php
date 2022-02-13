<?php


namespace App\Classes\Media;

use App\Exceptions\CouldNotSaveMediaFileException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Image;


class UserProfilePicture extends Media
{
    /**
     * Save user profile pictures into azure
     *
     * @return array
     *
     * @throws CouldNotSaveMediaFileException
     */
    public function save(): array
    {
        try {
            $result = [];

            $img_file = Image::make($this->file->getRealPath());
            $img_file->encode('jpg', 75);

            Storage::disk('azure')->put(
                Config::get('files.user_profile_picture.location') . '/' . $this->file_name . '.jpg',
                (string)$img_file
            );

            $result['image'] =
                Config::get('filesystems.disks.azure.url') . '/' .
                Config::get('filesystems.disks.azure.container') . '/' .
                Config::get('files.user_profile_picture.location') . '/' .
                $this->file_name . '.jpg';

            foreach (Config::get('files.user_profile_picture.sizes') as $key => $size) {
                $img_file = Image::make($this->file->getRealPath())->fit(intval($size['width']), intval($size['height']));
                $img_file->encode('jpg', 75);

                Storage::disk('azure')->put(
                    Config::get('files.user_profile_picture.location') . '/' . $this->file_name . $size['name'] . '.jpg',
                    (string)$img_file
                );

                $result['image' . $size['name']] =
                    Config::get('filesystems.disks.azure.url') . '/' .
                    Config::get('filesystems.disks.azure.container') . '/' .
                    Config::get('files.user_profile_picture.location') . '/' .
                    $this->file_name . $size['name'] . '.jpg';
            }

            return $result;

        } catch (\Throwable $e) {
            throw new CouldNotSaveMediaFileException(
                'UserProfilePicture, error: ' . $e->getMessage()
            );
        }
    }
}
