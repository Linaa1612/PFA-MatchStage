<?php

namespace App\Repository;

use App\Entity\OAuthAccount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OAuthAccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, OAuthAccount::class);
    }

    /**
     * Recherche un compte externe par fournisseur et identifiant.
     */
    public function findByProviderAndUserId(
        string $provider,
        string $providerUserId
    ): ?OAuthAccount {
        return $this->findOneBy([
            'provider' => $provider,
            'providerUserId' => $providerUserId,
        ]);
    }
}
