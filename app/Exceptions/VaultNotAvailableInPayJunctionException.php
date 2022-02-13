<?php

namespace App\Exceptions;

use Exception;

/**
 * Class VaultNotAvailableInPayJunctionException
 *
 * Error when the vault (payment method) doesn't exist in PayJunction
 * Should be thrown when a transaction fails because vault invalid in PayJuntion
 *
 * @package App\Exceptions
 */
class VaultNotAvailableInPayJunctionException extends Exception {}
