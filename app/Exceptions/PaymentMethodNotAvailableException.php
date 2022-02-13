<?php

namespace App\Exceptions;

use Exception;

/**
 * Class PaymentMethodNotAvailableException
 *
 * Error trying to get a payment method
 * Should be thrown when a process require a pay but there is no payment method.
 *
 * @package App\Exceptions
 */
class PaymentMethodNotAvailableException extends Exception {}
