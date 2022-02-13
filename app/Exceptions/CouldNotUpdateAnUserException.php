<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotUpdateAUserException
 *
 * Error trying to update an user
 * Should be thrown when it can't update an user, mainly after the controller call to the user update.
 *
 * @package App\Exceptions
 */
class CouldNotUpdateAnUserException extends Exception {}
