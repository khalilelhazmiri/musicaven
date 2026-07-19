<?php

namespace App\Controller;

use App\Entity\Playlist;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class SharedPlaylistController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/api/shared/{token}', name: 'api_shared_playlist_show', methods: ['GET'])]
    public function show(string $token, SerializerInterface $serializer): JsonResponse
    {
        $playlist = $this->entityManager->getRepository(Playlist::class)->findOneBy(['shareToken' => $token]);

        if (null === $playlist || !$playlist->isPublic()) {
            return $this->json(['error' => 'This playlist is unavailable or is no longer shared.'], Response::HTTP_NOT_FOUND);
        }

        $json = $serializer->serialize($playlist, 'json', ['groups' => ['playlist:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
