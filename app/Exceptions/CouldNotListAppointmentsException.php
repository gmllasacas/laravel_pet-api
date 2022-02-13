<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotListAppointmentsException
 *
 * Error trying to list appointments
 * Should be thrown when it can't list appointments, mainly after the controller call to the list appointments.
 *
 * @package App\Exceptions
 */
class CouldNotListAppointmentsException extends Exception {}
