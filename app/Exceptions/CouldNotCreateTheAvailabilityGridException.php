<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotCreateTheAvailabilityGridException
 *
 * Error trying to generate an availability grid
 * Should be thrown when it can't generate an availability grid, mainly after the controller call
 * to get the availability for a specific resource in a specific date.
 *
 * @package App\Exceptions
 */
class CouldNotCreateTheAvailabilityGridException extends Exception {}
