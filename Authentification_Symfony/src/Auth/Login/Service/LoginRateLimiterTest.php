<?php

namespace App\Tests\Auth\Login\Service;

use App\Auth\Login\Service\LoginRateLimiter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;

class LoginRateLimiterTest extends TestCase
{
    // Compteurs en mémoire, sans base ni cache.
    // Kol test kaybda mn zero.
    private function limiter(): LoginRateLimiter
    {
        $factory = fn (string $id, int $limit) => new RateLimiterFactory(
            ['id' => $id, 'policy' => 'sliding_window', 'limit' => $limit, 'interval' => '15 minutes'],
            new InMemoryStorage(),
        );

        return new LoginRateLimiter($factory('account', 5), $factory('ip', 30));
    }

    public function testSixthAttemptIsBlocked(): void
    {
        $limiter = $this->limiter();

        for ($i = 0; $i < 5; ++$i) {
            $limiter->consume('test@example.com', '10.0.0.1');
        }

        $this->expectException(TooManyRequestsHttpException::class);
        $limiter->consume('TEST@example.com', '10.0.0.1');
    }

    public function testResetAllowsNewAttempts(): void
    {
        $limiter = $this->limiter();

        for ($i = 0; $i < 5; ++$i) {
            $limiter->consume('test@example.com', '10.0.0.1');
        }

        $limiter->reset('test@example.com', '10.0.0.1');
        $limiter->consume('test@example.com', '10.0.0.1');
        $this->addToAssertionCount(1);
    }
}