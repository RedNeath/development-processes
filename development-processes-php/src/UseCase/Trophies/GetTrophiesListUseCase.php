<?php

namespace App\UseCase\Trophies;

use App\Repository\Authentication\AccessTokenRepository;

readonly class GetTrophiesListUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     */
    public function execute(string $accessToken): array
    {
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $trophies = [];
        foreach ($patouneUser->getTrophies() as $trophy) {
            $trophies[] = [
                'id' => $trophy->getId(),
                'name' => $trophy->getName(),
                'earningDate' => $trophy->getEarningDate(),
                'type' => $trophy->getType()
            ];
        }

        return $trophies;
    }
}
