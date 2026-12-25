<?php

namespace App\Auth\OAuth;

use App\Entity\OAuthAccount;
use App\Entity\User;
use App\Repository\OAuthAccountRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class OAuthService
{
    public function __construct(
        private UserRepository $userRepository,
        private OAuthAccountRepository $oauthAccountRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Retrouve ou crée un utilisateur à partir de son compte OAuth.
     */
    public function findOrCreateUser(
        string $provider,
        string $providerUserId,
        ?string $email,
        ?string $firstName,
        ?string $lastName,
        bool $emailVerified
    ): User {
        // 1. Vérifier si ce compte OAuth existe déjà.
        $oauthAccount = $this->oauthAccountRepository
            ->findByProviderAndUserId($provider, $providerUserId);

        if ($oauthAccount !== null) {
            return $oauthAccount->getUser();
        }

        // 2. Vérifier que l'adresse email est fiable.
        $email = strtolower(trim($email ?? ''));

        if (!$email || !$emailVerified) {
            throw new AccessDeniedException(
                'Une adresse email vérifiée est nécessaire pour créer ou associer un compte.'
            );
        }

        // 3. Rechercher un utilisateur MatchStage avec cet email.
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            // 4. Créer un nouvel utilisateur.
            $user = new User();

            $user->setEmail($email);
            $user->setFirstName($firstName ?: 'Utilisateur');
            $user->setLastName($lastName ?: 'MatchStage');
            $user->setIsVerified(true);

            $this->entityManager->persist($user);
        } elseif (!$user->isVerified()) {
            throw new AccessDeniedException(
                'Ce compte existe mais son adresse email n’est pas vérifiée.'
            );
        }

        // 5. Associer le compte Google ou GitHub à l'utilisateur.
        $oauthAccount = new OAuthAccount();
        $oauthAccount->setProvider($provider);
        $oauthAccount->setProviderUserId($providerUserId);

        $user->addOAuthAccount($oauthAccount);

        $this->entityManager->persist($oauthAccount);
        $this->entityManager->flush();

        return $user;
    }
}
