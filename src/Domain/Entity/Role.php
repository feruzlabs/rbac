<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;

/**
 * Role entity representing a role in the RBAC system
 * 
 * Roles define sets of permissions that can be assigned to users
 * or groups within an organization context.
 */
final class Role
{
    public function __construct(
        public readonly RoleId $id,
        public readonly ?OrganizationId $organizationId,
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly bool $isBuiltin = false,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new role with generated ID
     */
    public static function create(
        string $name,
        ?OrganizationId $organizationId = null,
        ?string $description = null,
        bool $isBuiltin = false,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: RoleId::generate(),
            organizationId: $organizationId,
            name: $name,
            description: $description,
            isBuiltin: $isBuiltin,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create role with updated information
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
            isBuiltin: $this->isBuiltin,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Check if role is system/built-in role
     */
    public function isBuiltin(): bool
    {
        return $this->isBuiltin;
    }

    /**
     * Check if role belongs to organization
     */
    public function belongsToOrganization(?OrganizationId $organizationId): bool
    {
        if ($this->organizationId === null && $organizationId === null) {
            return true;
        }

        return $this->organizationId?->equals($organizationId) ?? false;
    }
} 