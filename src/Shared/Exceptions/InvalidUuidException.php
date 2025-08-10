<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Shared\Exceptions;

/**
 * Exception thrown when an invalid UUID is provided
 */
class InvalidUuidException extends DomainException
{
    public static function forValue(string $value): self
    {
        return new self("Invalid UUID format: '{$value}'");
    }
} 