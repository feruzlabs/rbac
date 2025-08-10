<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Exceptions;

use Exception;

/**
 * Base domain exception for RBAC module
 * 
 * All domain-specific exceptions should extend this class
 * to maintain consistency and enable proper error handling.
 */
class DomainException extends Exception
{
    public function __construct(string $message = '', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 