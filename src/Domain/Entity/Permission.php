<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;
use Feruzlabs\Rbac\Domain\ValueObject\PermissionId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;

/**
 * Permission entity representing a permission in the RBAC system
 * 
 * Permissions define specific actions that can be performed on resources.
 * They are the atomic units of authorization in the system.
 */
final class Permission
{
    public function __construct(
        public readonly PermissionId $id,
        public readonly ResourceId $resourceId,
        public readonly ActionId $actionId,
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly DateTimeInterface $createdAt,
    ) {
    }

    /**
     * Create a new permission with generated ID
     */
    public static function create(
        ResourceId $resourceId,
        ActionId $actionId,
        string $name,
        ?string $description = null,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: PermissionId::generate(),
            resourceId: $resourceId,
            actionId: $actionId,
            name: $name,
            description: $description,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create permission with updated information
     */
    public function withUpdatedInfo(
        ?string $name = null,
        ?string $description = null,
    ): self {
        return new self(
            id: $this->id,
            resourceId: $this->resourceId,
            actionId: $this->actionId,
            name: $name ?? $this->name,
            description: $description ?? $this->description,
            createdAt: $this->createdAt,
        );
    }

    /**
     * Get permission identifier in format "resource:action"
     */
    public function getIdentifier(): string
    {
        return $this->name;
    }
} 