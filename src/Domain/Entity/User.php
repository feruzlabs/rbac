<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Entity;

use DateTimeInterface;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * User entity representing a user in the RBAC system
 * 
 * Immutable entity with readonly properties following DDD principles.
 * Contains user identification and authentication data.
 */
final class User
{
    public function __construct(
        public readonly UserId $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly ?string $fullName = null,
        public readonly bool $isActive = true,
        public readonly DateTimeInterface $createdAt,
        public readonly ?DateTimeInterface $updatedAt = null,
    ) {
    }

    /**
     * Create a new user with generated ID
     */
    public static function create(
        string $username,
        string $email,
        string $passwordHash,
        ?string $fullName = null,
        bool $isActive = true,
        ?DateTimeInterface $createdAt = null,
    ): self {
        return new self(
            id: UserId::generate(),
            username: $username,
            email: $email,
            passwordHash: $passwordHash,
            fullName: $fullName,
            isActive: $isActive,
            createdAt: $createdAt ?? new \DateTimeImmutable(),
        );
    }

    /**
     * Create user with updated information
     */
    public function withUpdatedInfo(
        ?string $username = null,
        ?string $email = null,
        ?string $fullName = null,
        ?bool $isActive = null,
    ): self {
        return new self(
            id: $this->id,
            username: $username ?? $this->username,
            email: $email ?? $this->email,
            passwordHash: $this->passwordHash,
            fullName: $fullName ?? $this->fullName,
            isActive: $isActive ?? $this->isActive,
            createdAt: $this->createdAt,
            updatedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->isActive;
    }

    /**
     * Get user's display name (full name or username)
     */
    public function getDisplayName(): string
    {
        return $this->fullName ?? $this->username;
    }
} 