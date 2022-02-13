<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotCreateANewContactException
 *
 * Error trying to create a new EzyVet contact from their API
 * Should be thrown when it doesn't get the data about the new contact after create it from
 * the contact EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotCreateANewContactException extends Exception {}
