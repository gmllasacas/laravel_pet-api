<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotCreateANewCommunicationException
 *
 * Error trying to create a new EzyVet communication from their API
 * Should be thrown when it doesn't get the data about the new communication after create
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotCreateANewCommunicationException extends Exception {}
