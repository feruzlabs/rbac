<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Organization;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;

/**
 * Repository interface for Organization entity
 */
interface OrganizationRepositoryInterface
{
    public function save(Organization $organization): void;
    public function findById(OrganizationId $id): ?Organization;
    public function findByName(string $name): ?Organization;
    public function deleteById(OrganizationId $id): void;
    public function count(): int;
} 