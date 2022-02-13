<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotUpdateAnAppointmentException
 *
 * Error trying to update an appointment
 * Should be thrown when it can't update an appointment, mainly after the controller call to the appointment update.
 *
 * @package App\Exceptions
 */
class CouldNotUpdateAnAppointmentException extends Exception {}
