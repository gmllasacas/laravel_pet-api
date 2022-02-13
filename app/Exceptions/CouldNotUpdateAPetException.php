<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotUpdateAPetException
 *
 * Error trying to update a pet profile
 * Should be thrown when it can't update a pet profile, mainly after the controller call to the pet update.
 *
 * @package App\Exceptions
 */
class CouldNotUpdateAPetException extends Exception {}
