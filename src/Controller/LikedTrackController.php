<?php

namespace App\Controller;

use App\Entity\LikedTrack;
use App\Entity\Track;
use App\Entity\User;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/liked-tracks')]
#[IsGranted('ROLE_USER')]
class LikedTrackController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('', name: 'api_liked_track_list', methods: ['GET'])]
    public function list(SerializerInterface $serializer): JsonResponse
    {
        $likedTracks = $this->entityManager->getRepository(LikedTrack::class)->findBy(
            ['owner' => $this->requireUser()],
            ['likedAt' => 'DESC'],
        );

        $tracks = array_map(static fn (LikedTrack $likedTrack) => $likedTrack->getTrack(), $likedTracks);
        $json = $serializer->serialize($tracks, 'json', ['groups' => ['track:read']]);

        return new JsonResponse($json, 200, [], true);
    }

    #[Route('', name: 'api_liked_track_add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        $trackId = $payload['trackId'] ?? null;

        if (!is_int($trackId)) {
            return $this->json(['error' => 'Field "trackId" (integer) is required.'], 400);
        }

        $track = $this->entityManager->getRepository(Track::class)->find($trackId);
        if (null === $track) {
            return $this->json(['error' => 'Track not found.'], 404);
        }

        $likedTrack = new LikedTrack();
        $likedTrack->setOwner($this->requireUser());
        $likedTrack->setTrack($track);

        $this->entityManager->persist($likedTrack);

        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            // already liked — idempotent no-op
        }

        return $this->json(['trackId' => $track->getId()], 201);
    }

    #[Route('/{trackId}', name: 'api_liked_track_remove', methods: ['DELETE'], requirements: ['trackId' => '\d+'])]
    public function remove(int $trackId): JsonResponse
    {
        $likedTrack = $this->entityManager->getRepository(LikedTrack::class)->findOneBy([
            'owner' => $this->requireUser(),
            'track' => $trackId,
        ]);

        if (null !== $likedTrack) {
            $this->entityManager->remove($likedTrack);
            $this->entityManager->flush();
        }

        return $this->json(null, 204);
    }

    private function requireUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $user;
    }
}
