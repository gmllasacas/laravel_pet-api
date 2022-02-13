<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotUpdateAnAppointmentException
 *
 * Error trying to update an EzyVet appointment from their API
 * Should be thrown when it doesn't get the data about the appointment updated after update it from
 * the appointment EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotUpdateAnAppointmentException extends Exception {}
