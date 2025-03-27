<?php

namespace App\UseCase\Miscellaneous;

use App\Repository\PatouneUserRepository;

readonly class GetUserCountUseCase
{
    public function __construct(
        private PatouneUserRepository $patouneUserRepository,
    )
    {
    }

    /**
     * Retourne le nombre d'utilisateurs enregistrés dans la base de données.
     *
     * @return int Le nombre d'utilisateurs comptés.
     */
    public function execute(): int
    {
        return $this->patouneUserRepository->getUserCount();
    }
}