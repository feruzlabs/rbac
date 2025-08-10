<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\ValueObject;

use Feruzlabs\Rbac\Shared\Exceptions\InvalidUuidException;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

/**
 * Abstract base class for all UUID value objects
 * 
 * Provides UUID validation and generation using UUIDv7 format
 * through Ramsey UUID library. UUIDv7 is preferred for its
 * time-ordered nature and better database performance.
 */
abstract class AbstractUuid
{
    private readonly UuidInterface $uuid;

    public function __construct(
        string $value
    ) {
        try {
            $this->uuid = Uuid::fromString($value);
        } catch (\Exception $e) {
            throw InvalidUuidException::forValue($value);
        }
    }

    /**
     * Generate a new UUIDv7
     */
    public static function generate(): static
    {
        return new static(Uuid::uuid7()->toString());
    }

    /**
     * Create from existing UUID string
     */
    public static function fromString(string $uuid): static
    {
        try {
            return new static($uuid);
        } catch (InvalidUuidException $e) {
            throw $e;
        }
    }

    /**
     * Get the UUID string value
     */
    public function toString(): string
    {
        return $this->uuid->toString();
    }

    /**
     * Check if two UUIDs are equal
     */
    public function equals(self $other): bool
    {
        return $this->uuid->equals($other->uuid);
    }

    /**
     * String representation
     */
    public function __toString(): string
    {
        return $this->uuid->toString();
    }

    /**
     * Get the underlying Ramsey UUID object
     */
    public function getUuid(): UuidInterface
    {
        return $this->uuid;
    }
} 