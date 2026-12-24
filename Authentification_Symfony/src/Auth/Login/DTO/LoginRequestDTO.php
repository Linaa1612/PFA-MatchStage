<?php

namespace App\Auth\Login\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final class LoginRequestDTO
{
    public function __construct(
        // Valider le format avant toute recherche en base.
        // Kan verifiw l format 9bel ma nmchiw l la base.
        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 180)]
        public string $email = '',

        // Limiter la taille en octets (limite du hasher Symfony).
        // Bach ta wa7ed ma ysift password kbir bzaf.
        #[Assert\NotBlank]
        #[Assert\Length(max: 4096, countUnit: Assert\Length::COUNT_BYTES)]
        public string $password = '',
    ) {
    }
}