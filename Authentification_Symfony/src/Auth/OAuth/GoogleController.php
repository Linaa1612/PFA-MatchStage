<?php

namespace App\Auth\OAuth;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class GoogleController
{
    public function __construct(
        private OAuthService $oauthService,
        private JWTTokenManagerInterface $jwtManager
    ) {}

    #[Route('/connect/google', name: 'connect_google_start', methods: ['GET'])]
    public function connect(ClientRegistry $clientRegistry): RedirectResponse
    {
        return $clientRegistry
            ->getClient('google')
            ->redirect(['email', 'profile']);
    }

    #[Route('/connect/google/check', name: 'connect_google_check', methods: ['GET'])]
    public function check(ClientRegistry $clientRegistry): JsonResponse
    {
        $client = $clientRegistry->getClient('google');

        $accessToken = $client->getAccessToken();

        $googleUser = $client->fetchUserFromToken($accessToken);

        $values = $googleUser->toArray();

        $emailVerified = (bool) ($values['email_verified'] ?? false);

        try {
            $user = $this->oauthService->findOrCreateUser(
                'google',
                (string) $googleUser->getId(),
                $googleUser->getEmail(),
                $googleUser->getFirstName(),
                $googleUser->getLastName(),
                $emailVerified
            );

            $jwt = $this->jwtManager->create($user);

            return new JsonResponse([
                'message' => 'Authentification Google réussie',
                'token' => $jwt,
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'firstName' => $user->getFirstName(),
                    'lastName' => $user->getLastName(),
                    'roles' => $user->getRoles(),
                ],
            ]);

        } catch (AccessDeniedException $e) {
            return new JsonResponse([
                'error' => $e->getMessage(),
            ], 403);
        }
    }
}
