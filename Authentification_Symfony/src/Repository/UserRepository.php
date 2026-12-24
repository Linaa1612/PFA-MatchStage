<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;


/**
 * @extends ServiceEntityRepository<User>
 */

class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        // Had repository khas b les utilisateurs.
        parent::__construct($registry, User::class);
    }

    // Enregistrer un nouveau hash quand Symfony juge l'ancien dépassé.
    // Symfony kaybeddel l hash l9dim bla ma l'utilisateur y7ess.
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException('Type d’utilisateur non pris en charge.');
        }

        // On reçoit un hash, jamais le mot de passe en clair.
        // Hna kanstokiw ghir l hash.
        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->flush();
    }

}