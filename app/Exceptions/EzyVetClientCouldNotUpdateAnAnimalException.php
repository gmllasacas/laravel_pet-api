<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotUpdateAnAnimalException
 *
 * Error trying to create an EzyVet animal from their API
 * Should be thrown when it doesn't get the data about the animal updated from
 * the animal EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotUpdateAnAnimalException extends Exception {}
