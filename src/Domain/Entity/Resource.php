<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;

/**
 * Resource entity representing a resource in the RBAC system
 * 
 * Resources are the objects or entities that permissions apply to.
 * Examples: "invoice", "project", "server", "user_profile"
 */
final class Resource
{
    public function __construct(
        public readonly ResourceId $id,
        public readonly ?OrganizationId $organizationId,
        public readonly string $name,
        public readonly ?string $type = null,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new resource with generated ID
     */
    public static function create(
        string $name,
        ?OrganizationId $organizationId = null,
        ?string $type = null,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: ResourceId::generate(),
            organizationId: $organizationId,
            name: $name,
            type: $type,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create resource with updated information
     */
    public function withUpdatedInfo(
        ?string $name = null,
        ?string $type = null,
    ): self {
        return new self(
            id: $this->id,
            organizationId: $this->organizationId,
            name: $name ?? $this->name,
            type: $type ?? $this->type,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Check if resource belongs to organization
     */
    public function belongsToOrganization(?OrganizationId $organizationId): bool
    {
        if ($this->organizationId === null && $organizationId === null) {
            return true;
        }

        return $this->organizationId?->equals($organizationId) ?? false;
    }
} 