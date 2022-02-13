<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotUpdateAContactException
 *
 * Error trying to update a EzyVet contact from their API
 * Should be thrown when it doesn't get the data about the a contact after update it from
 * the contact EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotUpdateAContactException extends Exception {}
