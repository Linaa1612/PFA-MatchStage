<?php

namespace App\Auth\Login\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\RateLimiter\RateLimit;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;

class LoginRateLimiter
{
    //lier chaque variable m3a Rate limiter mn rate_limiter.yaml
    public function __construct(
        #[Autowire(service: 'limiter.login_account')]
        private RateLimiterFactoryInterface $accountLimiter,
        #[Autowire(service: 'limiter.login_ip')]
        private RateLimiterFactoryInterface $ipLimiter,
    ) {
    }

    // À appeler AVANT de vérifier le mot de passe.
    // Kan7sbou l mou7awala 9bel ma nverifiw.
    public function consume(string $email, string $ip): void
    {
        $this->assertAccepted($this->ipLimiter->create($ip)->consume()); //reçoit @IP
        $this->assertAccepted($this->accountLimiter->create($this->key($email, $ip))->consume()); //reçoit email
    }

    // Après un succès. Le compteur IP reste, pour qu'un attaquant
    // ne le remette pas à zéro avec son propre compte.
    // Kanms7ou ghir l compteur dyal had l email.
    public function reset(string $email, string $ip): void
    {
        $this->accountLimiter->create($this->key($email, $ip))->reset();
    }

    private function assertAccepted(RateLimit $limit): void //RateLimit $limit: katakhod objet fih résultat dyal vérification du Rate Limiter.
    {
        if (!$limit->isAccepted()) {
            // Réponse HTTP 429 avec l'en-tête Retry-After.
            // Kangolou lih ch7al ykhsso ytsenna.
            $seconds = max(1, $limit->getRetryAfter()->getTimestamp() - time());

            throw new TooManyRequestsHttpException($seconds, 'Trop de tentatives. Réessayez plus tard.');
        }
    }

    // Normaliser l'email et éviter de l'utiliser en clair dans la clé.
    // TEST@x.com w test@x.com 3ndhom nafs l compteur.
    private function key(string $email, string $ip): string
    {
        return hash('sha256', mb_strtolower(trim($email)).'|'.$ip);
    }
}