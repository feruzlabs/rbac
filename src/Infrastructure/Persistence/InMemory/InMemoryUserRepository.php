<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Infrastructure\Persistence\InMemory;

use Feruzlabs\Rbac\Domain\Entity\User;
use Feruzlabs\Rbac\Domain\Repository\UserRepositoryInterface;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * In-memory implementation of UserRepositoryInterface
 * 
 * Provides a simple in-memory storage for User entities.
 * Primarily used for testing and development purposes.
 */
class InMemoryUserRepository implements UserRepositoryInterface
{
    /**
     * @var array<string, User>
     */
    private array $users = [];

    public function save(User $user): void
    {
        $this->users[$user->id->toString()] = $user;
    }

    public function findById(UserId $id): ?User
    {
        return $this->users[$id->toString()] ?? null;
    }

    public function findByUsername(string $username): ?User
    {
        foreach ($this->users as $user) {
            if ($user->username === $username) {
                return $user;
            }
        }
        return null;
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->users as $user) {
            if ($user->email === $email) {
                return $user;
            }
        }
        return null;
    }

    public function findActiveUsers(): array
    {
        return array_filter(
            $this->users,
            fn(User $user) => $user->isActive()
        );
    }

    public function findByIds(array $userIds): array
    {
        $results = [];
        foreach ($userIds as $userId) {
            $user = $this->findById($userId);
            if ($user !== null) {
                $results[] = $user;
            }
        }
        return $results;
    }

    public function usernameExists(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function deleteById(UserId $id): void
    {
        unset($this->users[$id->toString()]);
    }

    public function count(): int
    {
        return count($this->users);
    }

    /**
     * Clear all users (for testing)
     */
    public function clear(): void
    {
        $this->users = [];
    }

    /**
     * Get all users (for testing)
     * 
     * @return User[]
     */
    public function getAll(): array
    {
        return array_values($this->users);
    }
} 