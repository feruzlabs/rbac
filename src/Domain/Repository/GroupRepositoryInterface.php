<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Group;
use Feruzlabs\Rbac\Domain\ValueObject\GroupId;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;

/**
 * Repository interface for Group entity
 */
interface GroupRepositoryInterface
{
    public function save(Group $group): void;
    public function findById(GroupId $id): ?Group;
    public function findByName(string $name, OrganizationId $organizationId): ?Group;
    public function findByOrganization(OrganizationId $organizationId): array;
    public function findGroupsByUserId(UserId $userId): array;
    public function deleteById(GroupId $id): void;
    public function count(): int;
} 