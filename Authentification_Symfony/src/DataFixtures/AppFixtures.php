<?php

namespace App\DataFixtures;

use App\Entity\OAuthAccount;
use App\Entity\PasswordResetToken;
use App\Entity\RefreshToken;
use App\Entity\User;
use App\Entity\VerificationCode;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // 1. User 3adi (Email + Password)
        $user1 = new User();
        $user1->setFirstName('Younes');
        $user1->setLastName('Test');
        $user1->setEmail('younes@example.com');
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'Password123!'));
        $user1->setRoles(['ROLE_USER']);
        $user1->setIsVerified(true);
        $manager->persist($user1);

        // 2. User b Telephone ghir (WhatsApp OTP, bla email, bla password)
        $user2 = new User();
        $user2->setFirstName('Sara');
        $user2->setLastName('Phone');
        $user2->setPhone('+212600000001');
        $user2->setRoles(['ROLE_USER']);
        $user2->setIsVerified(false);
        $manager->persist($user2);

        // 3. User b OAuth (Google, bla password)
        $user3 = new User();
        $user3->setFirstName('Karim');
        $user3->setLastName('Google');
        $user3->setEmail('karim.oauth@gmail.com');
        $user3->setRoles(['ROLE_USER']);
        $user3->setIsVerified(true);
        $manager->persist($user3);

        // Linki user3 m3a compte Google
        $oauth = new OAuthAccount();
        $oauth->setUser($user3);
        $oauth->setProvider('google');
        $oauth->setProviderUserId('google-uid-123456789');
        $manager->persist($oauth);

        // Refresh Token l user1 (valable 7 jours)
        $refreshToken = new RefreshToken();
        $refreshToken->setUser($user1);
        $refreshToken->setTokenHash(hash('sha256', 'dummy-refresh-token-123'));
        $refreshToken->setExpiresAt(new \DateTimeImmutable('+7 days'));
        $manager->persist($refreshToken);

        // Verification Code (2FA / WhatsApp OTP) l user2 (code = 123456)
        $otp = new VerificationCode();
        $otp->setUser($user2);
        $otp->setCodeHash(hash('sha256', '123456'));
        $otp->setPurpose('whatsapp_otp');
        $otp->setExpiresAt(new \DateTimeImmutable('+10 minutes'));
        $manager->persist($otp);

        // Password Reset Token l user1
        $resetToken = new PasswordResetToken();
        $resetToken->setUser($user1);
        $resetToken->setTokenHash(hash('sha256', 'dummy-reset-token-abc'));
        $resetToken->setExpiresAt(new \DateTimeImmutable('+1 hour'));
        $manager->persist($resetToken);

        $manager->flush();
    }
}