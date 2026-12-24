<?php

namespace App\Tests\Auth\Login\Service;

use App\Auth\Login\DTO\LoginRequestDTO;
use App\Auth\Login\Service\LoginService;
use App\Entity\User;
use App\Repository\UserRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;

class LoginServiceTest extends TestCase
{
    // Construire le service avec de faux composants.
    // Kan3tiwh repository w hasher ghir dyal test.
    private function service(?User $user, bool $validPassword): LoginService
    {
        $users = $this->createStub(UserRepository::class);
        $users->method('findOneBy')->willReturn($user);

        $hasher = $this->createStub(UserPasswordHasherInterface::class);
        $hasher->method('isPasswordValid')->willReturn($validPassword);

        return new LoginService($users, $hasher);
    }

    private function request(): LoginRequestDTO
    {
        return new LoginRequestDTO('test@example.com', 'MotDePasse-Test-123');
    }

    private function user(bool $verified): User
    {
        return (new User())->setPassword('hash')->setIsVerified($verified);
    }

    public function testValidCredentials(): void
    {
        $user = $this->user(true);

        self::assertSame($user, $this->service($user, true)->verifyCredentials($this->request()));
    }

    public function testWrongPassword(): void
    {
        $this->expectException(BadCredentialsException::class);
        $this->service($this->user(true), false)->verifyCredentials($this->request());
    }

    public function testUnknownUser(): void
    {
        $this->expectException(BadCredentialsException::class);
        $this->service(null, false)->verifyCredentials($this->request());
    }

    public function testUnverifiedUser(): void
    {
        $this->expectException(CustomUserMessageAccountStatusException::class);
        $this->service($this->user(false), true)->verifyCredentials($this->request());
    }
}