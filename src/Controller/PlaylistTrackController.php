<?php

namespace App\Controller;

use App\Entity\Playlist;
use App\Entity\PlaylistTrack;
use App\Entity\Track;
use App\Entity\User;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/playlists/{id}/tracks')]
#[IsGranted('ROLE_USER')]
class PlaylistTrackController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('', name: 'api_playlist_track_add', methods: ['POST'])]
    public function add(Playlist $playlist, Request $request): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        $payload = json_decode($request->getContent(), true);
        $trackId = $payload['trackId'] ?? null;

        if (!is_int($trackId)) {
            return $this->json(['error' => 'Field "trackId" (integer) is required.'], 400);
        }

        $track = $this->entityManager->getRepository(Track::class)->find($trackId);
        if (null === $track) {
            return $this->json(['error' => 'Track not found.'], 404);
        }

        $playlistTrack = new PlaylistTrack();
        $playlistTrack->setPlaylist($playlist);
        $playlistTrack->setTrack($track);
        $playlistTrack->setPosition($playlist->getNextPosition());

        $this->entityManager->persist($playlistTrack);

        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            return $this->json(['error' => 'This track is already in the playlist.'], 409);
        }

        return $this->json(['id' => $playlistTrack->getId(), 'position' => $playlistTrack->getPosition()], 201);
    }

    #[Route('/{trackId}', name: 'api_playlist_track_remove', methods: ['DELETE'], requirements: ['trackId' => '\d+'])]
    public function remove(Playlist $playlist, int $trackId): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        $playlistTrack = $this->entityManager->getRepository(PlaylistTrack::class)->findOneBy([
            'playlist' => $playlist,
            'track' => $trackId,
        ]);

        if (null === $playlistTrack) {
            return $this->json(['error' => 'This track is not in the playlist.'], 404);
        }

        $this->entityManager->remove($playlistTrack);
        $this->entityManager->flush();

        return $this->json(null, 204);
    }

    #[Route('/order', name: 'api_playlist_track_reorder', methods: ['PUT'])]
    public function reorder(Playlist $playlist, Request $request): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        $payload = json_decode($request->getContent(), true);
        $order = $payload['order'] ?? null;

        if (!is_array($order) || [] === $order) {
            return $this->json(['error' => 'Field "order" (array of track IDs) is required.'], 400);
        }

        $playlistTracks = $this->entityManager->getRepository(PlaylistTrack::class)->findBy(['playlist' => $playlist]);
        $byTrackId = [];
        foreach ($playlistTracks as $playlistTrack) {
            $byTrackId[$playlistTrack->getTrack()->getId()] = $playlistTrack;
        }

        if (count($order) !== count($byTrackId) || array_diff($order, array_keys($byTrackId)) !== []) {
            return $this->json(['error' => 'The "order" array must contain exactly the track IDs currently in the playlist.'], 422);
        }

        foreach (array_values($order) as $position => $trackId) {
            $byTrackId[$trackId]->setPosition($position + 1);
        }

        $this->entityManager->flush();

        return $this->json(['order' => array_values($order)], 200);
    }

    private function denyAccessUnlessOwner(Playlist $playlist): void
    {
        $user = $this->getUser();
        if (!$user instanceof User || $playlist->getOwner()?->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('You do not own this playlist.');
        }
    }
}
