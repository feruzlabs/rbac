<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;

/**
 * Action entity representing an action in the RBAC system
 * 
 * Actions define what can be done to resources.
 * Examples: "read", "write", "delete", "create", "approve"
 */
final class Action
{
    public function __construct(
        public readonly ActionId $id,
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new action with generated ID
     */
    public static function create(
        string $name,
        ?string $description = null,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: ActionId::generate(),
            name: $name,
            description: $description,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create action with updated information
     */
    public function withUpdatedInfo(
        ?string $name = null,
        ?string $description = null,
    ): self {
        return new self(
            id: $this->id,
            name: $name ?? $this->name,
            description: $description ?? $this->description,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }
} 