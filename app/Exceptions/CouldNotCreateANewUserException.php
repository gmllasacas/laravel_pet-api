<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotCreateANewUserException
 *
 * Error trying to create a new user
 * Should be thrown when it can't create a new user, mainly after the controller call to the user creation.
 *
 * @package App\Exceptions
 */
class CouldNotCreateANewUserException extends Exception {}
