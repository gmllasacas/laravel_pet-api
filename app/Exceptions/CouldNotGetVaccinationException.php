<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotGetVaccinationException
 *
 * Error trying to get vaccination
 * Should be thrown when it can't get vaccination for the user.
 *
 * @package App\Exceptions
 */
class CouldNotGetVaccinationException extends Exception {}
