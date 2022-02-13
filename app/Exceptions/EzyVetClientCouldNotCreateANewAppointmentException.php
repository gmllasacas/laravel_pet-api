<?php

namespace App\Exceptions;

use Exception;

/**
 * Class EzyVetClientCouldNotCreateANewAppointmentException
 *
 * Error trying to create a new EzyVet appointment from their API
 * Should be thrown when it doesn't get the data about the new appointment after create it from
 * the appointment EzyVet endpoint
 *
 * @package App\Exceptions
 */
class EzyVetClientCouldNotCreateANewAppointmentException extends Exception {}
