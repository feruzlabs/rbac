<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\User;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * Repository interface for User entity
 * 
 * Defines the contract for user data persistence operations
 * following Repository pattern from DDD.
 */
interface UserRepositoryInterface
{
    /**
     * Save a user entity
     */
    public function save(User $user): void;

    /**
     * Find user by ID
     */
    public function findById(UserId $id): ?User;

    /**
     * Find user by username
     */
    public function findByUsername(string $username): ?User;

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?User;

    /**
     * Find all active users
     * 
     * @return User[]
     */
    public function findActiveUsers(): array;

    /**
     * Find users by IDs
     * 
     * @param UserId[] $userIds
     * @return User[]
     */
    public function findByIds(array $userIds): array;

    /**
     * Check if username exists
     */
    public function usernameExists(string $username): bool;

    /**
     * Check if email exists
     */
    public function emailExists(string $email): bool;

    /**
     * Delete user by ID
     */
    public function deleteById(UserId $id): void;

    /**
     * Get total count of users
     */
    public function count(): int;
} 