<?php

namespace App\Exceptions;

use Exception;

/**
 * Class CouldNotGetInvoiceException
 *
 * Error trying to get invoice
 * Should be thrown when it can't get invoice for the user.
 *
 * @package App\Exceptions
 */
class CouldNotGetInvoiceException extends Exception {}
