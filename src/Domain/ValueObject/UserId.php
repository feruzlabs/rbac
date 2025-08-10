<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Domain\ValueObject;

/**
 * User identifier value object
 * 
 * Represents a unique identifier for users in the RBAC system.
 * Ensures type safety and prevents mixing up different entity IDs.
 */
final class UserId extends AbstractUuid
{
} 