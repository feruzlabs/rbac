<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\GroupId;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;

/**
 * Group entity representing a group in the RBAC system
 * 
 * Groups allow organizing users and assigning roles collectively.
 * Groups belong to organizations and can have multiple roles assigned.
 */
final class Group
{
    public function __construct(
        public readonly GroupId $id,
        public readonly OrganizationId $organizationId,
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new group with generated ID
     */
    public static function create(
        OrganizationId $organizationId,
        string $name,
        ?string $description = null,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: GroupId::generate(),
            organizationId: $organizationId,
            name: $name,
            description: $description,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create group with updated information
     */
    public function withUpdatedInfo(
        ?string $name = null,
        ?string $description = null,
    ): self {
        return new self(
            id: $this->id,
            organizationId: $this->organizationId,
            name: $name ?? $this->name,
            description: $description ?? $this->description,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Check if group belongs to organization
     */
    public function belongsToOrganization(OrganizationId $organizationId): bool
    {
        return $this->organizationId->equals($organizationId);
    }
} 