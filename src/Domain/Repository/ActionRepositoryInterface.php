<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\Repository;

use Feruzlabs\Rbac\Domain\Entity\Action;
use Feruzlabs\Rbac\Domain\ValueObject\ActionId;

/**
 * Repository interface for Action entity
 */
interface ActionRepositoryInterface
{
    public function save(Action $action): void;
    public function findById(ActionId $id): ?Action;
    public function findByName(string $name): ?Action;
    public function deleteById(ActionId $id): void;
    public function count(): int;
} 