<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Resource;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\ResourceId;

/**
 * Repository interface for Resource entity
 */
interface ResourceRepositoryInterface
{
    public function save(Resource $resource): void;
    public function findById(ResourceId $id): ?Resource;
    public function findByName(string $name, ?OrganizationId $organizationId = null): ?Resource;
    public function findByOrganization(?OrganizationId $organizationId = null): array;
    public function findByType(string $type): array;
    public function deleteById(ResourceId $id): void;
    public function count(): int;
} 