<?php


namespace App\Classes\EzyVet;


use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class EzyVetToken
{
    /**
     * EzyVet get token endpoint
     */
    const EZYVET_GET_TOKEN_ENDPOINT = '/oauth/access_token';

    /**
     * @var string
     */
    protected $access_token;

    /**
     * @var DateTime
     */
    protected $access_token_datetime;

    /**
     * @var int
     */
    protected $expires_in;

    /**
     * EzyVetToken constructor.
     */
    public function __construct()
    {
        if (Cache::has('ezyvet_access_token')) {
            $this->access_token = Cache::get('ezyvet_access_token');
        }
    }

    /**
     * Return the current access token
     *
     * @return string
     *
     * @throws \Exception
     */
    public function getAccessToken(): string
    {
        if ($this->access_token) {
            return $this->access_token;
        }

        return $this->getNewAccessToken();
    }

    /**
     * Reset the old access token
     *
     * @return string
     *
     * @throws \Exception
     */
    public function refreshAccessToken(): string
    {
        return $this->getNewAccessToken();
    }

    /**
     * Save and return a new access token
     *
     * @return string
     *
     * @throws \Exception
     */
    private function getNewAccessToken(): string
    {
        try {
            $current_datetime = new \DateTime();

            $response = Http::post(
                Config::get('ezyvet.url') . self::EZYVET_GET_TOKEN_ENDPOINT,
                [
                    'partner_id' => Config::get('ezyvet.partner_id'),
                    'client_id' => Config::get('ezyvet.client_id'),
                    'client_secret' => Config::get('ezyvet.client_secret'),
                    'grant_type' => Config::get('ezyvet.grant_type'),
                    'scope' => Config::get('ezyvet.scope')
                ]
            );

            $response_http_code = $response->status();

            $response_body = json_decode($response->body(), true);

            if ($response_http_code !== 200) {
                throw new EzyVetTokenCouldNotGetANewTokenException(json_encode($response_body));
            }

            $this->access_token = $response_body['access_token'];
            $this->access_token_datetime = $current_datetime;
            $this->expires_in = $response_body['expires_in'];

            Cache::put(
                'ezyvet_access_token',
                $response_body['access_token'],
                now()->addMinutes(Config::get('ezyvet.token_refresh_time_minutes'))
            );

            return $this->access_token;

        } catch (\Throwable $e) {
            throw new EzyVetTokenCouldNotGetANewTokenException(
                'EzyVetToken: Error getting a new token, ' . $e->getMessage()
            );
        }
    }
}
