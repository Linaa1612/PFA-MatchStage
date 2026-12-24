<?php

namespace App\Auth\Login\Service;

use App\Auth\Login\DTO\LoginRequestDTO;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;

class LoginService
{
    public function __construct(
        private UserRepository $users,
        private UserPasswordHasherInterface $hasher,
    ) {
    }

    // retourne l'utilisateur ou lance une exception
    public function verifyCredentials(LoginRequestDTO $request): User
    {
        $user = $this->users->findOneBy(['email' => $request->email]);

        if (null === $user || null === $user->getPassword()) {
            // Faire un hash inutile pour réduire l'écart de temps de réponse.
            // Bach l'attaquant ma y3refch mn lwe9t wach l compte kayn.
            $this->hasher->hashPassword(new User(), $request->password);

            throw new BadCredentialsException();
        }

        // Même erreur que pour un compte inconnu.
        // Nafs l erreur, bach ma nbeynouch les emails li 3ndna.
        if (!$this->hasher->isPasswordValid($user, $request->password)) {
            throw new BadCredentialsException();
        }

        // Vérifié APRÈS le mot de passe, pour ne rien révéler à un inconnu.
        // Ghir li 3aref password y9der y3ref belli l compte ma verifiach.
        if (!$user->isVerified()) {
            throw new CustomUserMessageAccountStatusException('Veuillez vérifier votre adresse email.');
        }

        // Mettre à jour un ancien hash si nécessaire.
        // Ila l hash 9dim, kanjeddedouh.
        if ($this->hasher->needsRehash($user)) {
            $this->users->upgradePassword($user, $this->hasher->hashPassword($user, $request->password));
        }

        return $user;
    }
}