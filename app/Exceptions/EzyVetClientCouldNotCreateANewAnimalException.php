<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotCreateANewAnimalException
 *
 * Error trying to create a new EzyVet animal from their API
 * Should be thrown when it doesn't get the data about the new animal after create it from
 * the animal EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotCreateANewAnimalException extends Exception {}
