<?php

namespace App\Classes;

use App\Jobs\SendSMS;
use App\Models\User;
use App\Models\Pet;
use Illuminate\Support\Facades\Config;

/**
 * Class Helpers
 * @package App\Classes
 */
class Helpers
{
    /**
     * @param User $user
     * @param string $text
     * @throws \Twilio\Exceptions\ConfigurationException
     * @throws \Twilio\Exceptions\TwilioException
     */
    public static function sendSMS(User $user, string $text): void
    {
        if ($user->phone_number) {
            $data = [
                'phone_number' => $user->phone_number,
                'text' => $text
            ];

            SendSMS::dispatch($data);
        }
    }

    /**
     * Returns the specific image url with size 390x230
     *
     * If there are not image with that size it returns the original url
     *
     * @param Pet $pet
     *
     * @return mixed|string|string[]
     */
    public static function getPetImageForPdf(Pet $pet) {

        if (!empty($pet->photo_url)) {
            return !empty(Config::get('files.pet_profile_picture.sizes.390x230')) ?
                str_replace('.jpg', '_390x230.jpg', $pet->photo_url) :
                $pet->photo_url;
        }

        return '';
    }
}
