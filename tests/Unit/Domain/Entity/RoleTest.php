<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Domain\Entity;

use DateTimeImmutable;
use Feruzlabs\Rbac\Domain\Entity\Role;
use Feruzlabs\Rbac\Domain\ValueObject\OrganizationId;
use Feruzlabs\Rbac\Domain\ValueObject\RoleId;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for Role entity
 */
class RoleTest extends TestCase
{
    public function testCanCreateRole(): void
    {
        $id = RoleId::generate();
        $organizationId = OrganizationId::generate();
        $createdAt = new DateTimeImmutable();
        
        $role = new Role(
            id: $id,
            organizationId: $organizationId,
            name: 'admin',
            description: 'Administrator role',
            isBuiltin: true,
            createdAt: $createdAt
        );
        
        $this->assertEquals($id, $role->id);
        $this->assertEquals($organizationId, $role->organizationId);
        $this->assertEquals('admin', $role->name);
        $this->assertEquals('Administrator role', $role->description);
        $this->assertTrue($role->isBuiltin);
        $this->assertEquals($createdAt, $role->createdAt);
        $this->assertNull($role->updatedAt);
    }

    public function testCanCreateRoleWithStaticFactory(): void
    {
        $organizationId = OrganizationId::generate();
        
        $role = Role::create(
            name: 'editor',
            organizationId: $organizationId,
            description: 'Editor role',
            isBuiltin: false
        );
        
        $this->assertInstanceOf(RoleId::class, $role->id);
        $this->assertEquals($organizationId, $role->organizationId);
        $this->assertEquals('editor', $role->name);
        $this->assertEquals('Editor role', $role->description);
        $this->assertFalse($role->isBuiltin);
        $this->assertInstanceOf(DateTimeImmutable::class, $role->createdAt);
        $this->assertNull($role->updatedAt);
    }

    public function testCanCreateGlobalRole(): void
    {
        $role = Role::create(
            name: 'global_admin',
            description: 'Global administrator role',
            isBuiltin: true
        );
        
        $this->assertNull($role->organizationId);
        $this->assertTrue($role->isBuiltin);
    }

    public function testCanUpdateRoleInfo(): void
    {
        $role = Role::create(
            name: 'editor',
            description: 'Editor role'
        );
        
        $updatedRole = $role->withUpdatedInfo(
            name: 'senior_editor',
            description: 'Senior editor role'
        );
        
        // Original role should remain unchanged
        $this->assertEquals('editor', $role->name);
        $this->assertEquals('Editor role', $role->description);
        $this->assertNull($role->updatedAt);
        
        // Updated role should have new values
        $this->assertEquals($role->id, $updatedRole->id);
        $this->assertEquals('senior_editor', $updatedRole->name);
        $this->assertEquals('Senior editor role', $updatedRole->description);
        $this->assertInstanceOf(DateTimeImmutable::class, $updatedRole->updatedAt);
    }

    public function testIsBuiltinReturnsCorrectValue(): void
    {
        $builtinRole = Role::create(
            name: 'admin',
            isBuiltin: true
        );
        
        $customRole = Role::create(
            name: 'custom_role',
            isBuiltin: false
        );
        
        $this->assertTrue($builtinRole->isBuiltin());
        $this->assertFalse($customRole->isBuiltin());
    }

    public function testBelongsToOrganizationReturnsCorrectValue(): void
    {
        $orgId1 = OrganizationId::generate();
        $orgId2 = OrganizationId::generate();
        
        $orgRole = Role::create(
            name: 'org_role',
            organizationId: $orgId1
        );
        
        $globalRole = Role::create(
            name: 'global_role'
        );
        
        $this->assertTrue($orgRole->belongsToOrganization($orgId1));
        $this->assertFalse($orgRole->belongsToOrganization($orgId2));
        $this->assertTrue($globalRole->belongsToOrganization(null));
        $this->assertFalse($globalRole->belongsToOrganization($orgId1));
    }
} 