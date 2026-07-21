<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\UserRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepositoryMock;
    private $sessionMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = $this->createMock(UserRepository::class);
        $this->sessionMock = $this->createMock(Session::class);
        $this->authService = new AuthService($this->userRepositoryMock, $this->sessionMock);
    }

    public function testLoginSuccess()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($this->createMock(UserInterface::class));

        $tokenMock = $this->createMock(TokenInterface::class);
        $this->sessionMock->expects($this->once())
            ->method('set')
            ->with('_security.main', $tokenMock);

        $this->authService->login($username, $password);

        $this->assertTrue($this->sessionMock->isStarted());
    }

    public function testRegisterSuccess()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepositoryMock->expects($this->once())
            ->method('saveUser')
            ->with($this->callback(function ($user) {
                return $user->getUsername() === $username && $user->getPassword() === $password;
            }));

        $this->authService->register($username, $password);

        $this->assertTrue($this->userRepositoryMock->hasSavedUser());
    }

    public function testLoginFailure()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->sessionMock->isStarted());
    }

    public function testRegisterFailure()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($this->createMock(UserInterface::class));

        $this->authService->register($username, $password);

        $this->assertFalse($this->userRepositoryMock->hasSavedUser());
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can log in successfully.
- `testRegisterSuccess`: Tests that a user can register successfully.
- `testLoginFailure`: Tests that a user cannot log in with incorrect credentials.
- `testRegisterFailure`: Tests that a user cannot register with a username that already exists.

Note that this test file assumes that the `AuthService` class has methods `login` and `register` that interact with the `UserRepository` and `Session` objects. The `UserRepository` class is assumed to have methods `getUserByUsername` and `saveUser`. The `Session` class is assumed to have a method `set` that sets a token in the session.