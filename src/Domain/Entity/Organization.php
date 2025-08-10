<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;

/**
 * Organization entity representing an organization in the RBAC system
 * 
 * Organizations serve as the top-level grouping for roles, resources,
 * and permissions in multi-tenant environments.
 */
final class Organization
{
    public function __construct(
        public readonly OrganizationId $id,
        public readonly string $name,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new organization with generated ID
     */
    public static function create(
        string $name,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: OrganizationId::generate(),
            name: $name,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create organization with updated name
     */
    public function withUpdatedName(string $name): self
    {
        return new self(
            id: $this->id,
            name: $name,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }
} 