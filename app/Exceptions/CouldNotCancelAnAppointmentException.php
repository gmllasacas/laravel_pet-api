<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotCancelAnAppointmentException
 *
 * Error trying to cancel an appointment
 * Should be thrown when it can't cancel an appointment, mainly after the controller call to the appointment cancellation.
 *
 * @package App\Exceptions
 */
class CouldNotCancelAnAppointmentException extends Exception {}
