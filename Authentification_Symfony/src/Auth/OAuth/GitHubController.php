<?php

namespace App\Auth\OAuth;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GitHubController
{
    public function __construct(
        private OAuthService $oauthService,
        private JWTTokenManagerInterface $jwtManager,
        private HttpClientInterface $httpClient
    ) {}

    #[Route('/connect/github', name: 'connect_github_start', methods: ['GET'])]
    public function connect(ClientRegistry $clientRegistry): RedirectResponse
    {
        return $clientRegistry
            ->getClient('github')
            ->redirect(['read:user', 'user:email']);
    }

    #[Route('/connect/github/check', name: 'connect_github_check', methods: ['GET'])]
    public function check(ClientRegistry $clientRegistry): JsonResponse
    {
        $client = $clientRegistry->getClient('github');

        $accessToken = $client->getAccessToken();

        $githubUser = $client->fetchUserFromToken($accessToken);

        $profile = $githubUser->toArray();

        // Récupérer les adresses e-mail GitHub
        // y compris les adresses privées.
        $response = $this->httpClient->request(
            'GET',
            'https://api.github.com/user/emails',
            [
                'auth_bearer' => $accessToken->getToken(),
                'headers' => [
                    'Accept' => 'application/vnd.github+json',
                    'User-Agent' => 'MatchStage',
                ],
            ]
        );

        $emails = $response->toArray();

        // Chercher l'adresse principale et vérifiée.
        $email = null;

        foreach ($emails as $item) {
            if (
                ($item['primary'] ?? false) === true &&
                ($item['verified'] ?? false) === true
            ) {
                $email = $item['email'];
                break;
            }
        }

        if ($email === null) {
            return new JsonResponse([
                'error' => 'Aucune adresse e-mail principale et vérifiée trouvée sur GitHub.',
            ], 403);
        }

        // Récupérer le nom GitHub.
        $fullName = trim($profile['name'] ?? '');

        if ($fullName === '') {
            $fullName = $profile['login'] ?? 'Utilisateur GitHub';
        }

        $nameParts = preg_split('/\s+/', $fullName, 2);

        $firstName = $nameParts[0] ?? 'Utilisateur';
        $lastName = $nameParts[1] ?? 'GitHub';

        try {
            $user = $this->oauthService->findOrCreateUser(
                'github',
                (string) $githubUser->getId(),
                $email,
                $firstName,
                $lastName,
                true
            );

            $jwt = $this->jwtManager->create($user);

            return new JsonResponse([
                'message' => 'Authentification GitHub réussie',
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
