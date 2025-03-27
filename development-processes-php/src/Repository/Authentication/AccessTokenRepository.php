<?php

namespace App\Repository\Authentication;

use App\Entity\Authentication\AccessToken;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

/**
 * @extends ServiceEntityRepository<AccessToken>
 */
class AccessTokenRepository extends ServiceEntityRepository
{
    public function __construct(
        private readonly ParameterBagInterface $parameters,
        ManagerRegistry $registry
    ) {
        parent::__construct($registry, AccessToken::class);
    }

    /**
     * Ajoute un AccessToken Google à la base de données depuis les données
     * retournées par le service d'authentification de Google.
     *
     * @param array $accessTokenData Les données du token sous forme de tableau.
     * @param string $redirectUri L'uri utilisée pour redirection lors de la
     * connexion. Elle sera ensuite utilisée pour chaque authentification.
     * @return AccessToken Le token créé après mapping du tableau vers une entité.
     */
    public function add(array $accessTokenData, string $redirectUri): AccessToken
    {
        $accessToken = new AccessToken();
        $creationDate = (new DateTime())
            ->setTimestamp($accessTokenData['created']);
        $expiryDate = (new DateTime())
            ->setTimestamp(
                $accessTokenData['created']
                + $accessTokenData['expires_in']
                - $this->parameters->get('google_access_token_expiry_safety_guard')
            );

        // Mapping the array from Google
        $accessToken->setAccessToken($accessTokenData['access_token']);
        $accessToken->setTokenId($accessTokenData['id_token']);
        $accessToken->setCreationDate($creationDate);
        $accessToken->setExpiryDate($expiryDate);
        $accessToken->setType($accessTokenData['token_type']);
        $accessToken->setRefreshToken($accessTokenData['refresh_token']);
        $accessToken->setRedirectUri($redirectUri);
        $accessToken->setPatouneUser(isset($accessTokenData['patouneUser']) ? $accessTokenData['patouneUser'] : null);

        $this->save($accessToken);
        return $accessToken;
    }

    /**
     * Sauvegarde un objet AccessToken dans la base de données.
     *
     * @param AccessToken $accessToken Le token d'accès à enregistrer.
     */
    public function save(AccessToken $accessToken): void
    {
        $this->getEntityManager()->persist($accessToken);
        $this->getEntityManager()->flush();
    }

    /**
     * Supprime un objet AccessToken de la base de données.
     *
     * @param AccessToken $accessToken Le token d'accès à supprimer.
     */
    public function remove(AccessToken $accessToken): void
    {
        $this->getEntityManager()->remove($accessToken);
        $this->getEntityManager()->flush();
    }

    //    /**
    //     * @return AccessToken[] Returns an array of AccessToken objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?AccessToken
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
