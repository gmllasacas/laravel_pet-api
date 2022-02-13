<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotSendRecoveryPasswordEmailException
 *
 * Error trying to send a recovery email
 * Should be thrown when it can't send a recovery email.
 *
 * @package App\Exceptions
 */
class CouldNotSendRecoveryPasswordEmailException extends Exception {}
