<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetTokenCouldNotGetANewTokenException
 *
 * Error trying to get a new EzyVet access token from their API
 * Should be thrown when it doesn't get a http code 200 from the get_token EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetTokenCouldNotGetANewTokenException extends Exception {}
