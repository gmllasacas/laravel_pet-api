<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotCreateANewPetException
 *
 * Error trying to create a new pet profile
 * Should be thrown when it can't create a new pet profile, mainly after the controller call to the pet creation.
 *
 * @package App\Exceptions
 */
class CouldNotCreateANewPetException extends Exception {}
