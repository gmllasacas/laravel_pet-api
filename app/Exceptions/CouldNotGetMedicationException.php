<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotGetMedicationException
 *
 * Error trying to get medication
 * Should be thrown when it can't get medication for the user.
 *
 * @package App\Exceptions
 */
class CouldNotGetMedicationException extends Exception {}
