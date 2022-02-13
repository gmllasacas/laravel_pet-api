<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotCreateANewAppointmentException
 *
 * Error trying to create a new appointment
 * Should be thrown when it can't create a new appointment, mainly after the controller call to the appointment creation.
 *
 * @package App\Exceptions
 */
class CouldNotCreateANewAppointmentException extends Exception {}
