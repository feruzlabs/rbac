<?php

declare(strict_types=1);

namespace Feruzlabs\Rbac\Tests\Unit\Domain\Entity;

use DateTimeImmutable;
use Feruzlabs\Rbac\Domain\Entity\User;
use Feruzlabs\Rbac\Domain\ValueObject\UserId;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for User entity
 */
class UserTest extends TestCase
{
    public function testCanCreateUser(): void
    {
        $id = UserId::generate();
        $createdAt = new DateTimeImmutable();
        
        $user = new User(
            id: $id,
            username: 'john_doe',
            email: 'john@example.com',
            passwordHash: 'hashed_password',
            fullName: 'John Doe',
            isActive: true,
            createdAt: $createdAt
        );
        
        $this->assertEquals($id, $user->id);
        $this->assertEquals('john_doe', $user->username);
        $this->assertEquals('john@example.com', $user->email);
        $this->assertEquals('hashed_password', $user->passwordHash);
        $this->assertEquals('John Doe', $user->fullName);
        $this->assertTrue($user->isActive);
        $this->assertEquals($createdAt, $user->createdAt);
        $this->assertNull($user->updatedAt);
    }

    public function testCanCreateUserWithStaticFactory(): void
    {
        $user = User::create(
            username: 'john_doe',
            email: 'john@example.com',
            passwordHash: 'hashed_password',
            fullName: 'John Doe'
        );
        
        $this->assertInstanceOf(UserId::class, $user->id);
        $this->assertEquals('john_doe', $user->username);
        $this->assertEquals('john@example.com', $user->email);
        $this->assertEquals('hashed_password', $user->passwordHash);
        $this->assertEquals('John Doe', $user->fullName);
        $this->assertTrue($user->isActive);
        $this->assertInstanceOf(DateTimeImmutable::class, $user->createdAt);
        $this->assertNull($user->updatedAt);
    }

    public function testCanUpdateUserInfo(): void
    {
        $user = User::create(
            username: 'john_doe',
            email: 'john@example.com',
            passwordHash: 'hashed_password'
        );
        
        $updatedUser = $user->withUpdatedInfo(
            username: 'john_smith',
            email: 'john.smith@example.com',
            fullName: 'John Smith',
            isActive: false
        );
        
        // Original user should remain unchanged
        $this->assertEquals('john_doe', $user->username);
        $this->assertEquals('john@example.com', $user->email);
        $this->assertNull($user->fullName);
        $this->assertTrue($user->isActive);
        $this->assertNull($user->updatedAt);
        
        // Updated user should have new values
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals('john_smith', $updatedUser->username);
        $this->assertEquals('john.smith@example.com', $updatedUser->email);
        $this->assertEquals('John Smith', $updatedUser->fullName);
        $this->assertFalse($updatedUser->isActive);
        $this->assertInstanceOf(DateTimeImmutable::class, $updatedUser->updatedAt);
    }

    public function testIsActiveReturnsCorrectValue(): void
    {
        $activeUser = User::create(
            username: 'active_user',
            email: 'active@example.com',
            passwordHash: 'hash',
            isActive: true
        );
        
        $inactiveUser = User::create(
            username: 'inactive_user',
            email: 'inactive@example.com',
            passwordHash: 'hash',
            isActive: false
        );
        
        $this->assertTrue($activeUser->isActive());
        $this->assertFalse($inactiveUser->isActive());
    }

    public function testGetDisplayNameReturnsFullNameOrUsername(): void
    {
        $userWithFullName = User::create(
            username: 'john_doe',
            email: 'john@example.com',
            passwordHash: 'hash',
            fullName: 'John Doe'
        );
        
        $userWithoutFullName = User::create(
            username: 'jane_doe',
            email: 'jane@example.com',
            passwordHash: 'hash'
        );
        
        $this->assertEquals('John Doe', $userWithFullName->getDisplayName());
        $this->assertEquals('jane_doe', $userWithoutFullName->getDisplayName());
    }
} 