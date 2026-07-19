<?php

namespace App\Controller;

use App\Entity\Playlist;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/playlists/{id}/share')]
#[IsGranted('ROLE_USER')]
class PlaylistShareController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('', name: 'api_playlist_share_status', methods: ['GET'])]
    public function status(Playlist $playlist): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        return $this->shareState($playlist);
    }

    #[Route('', name: 'api_playlist_share_enable', methods: ['POST'])]
    public function enable(Playlist $playlist): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        if (null === $playlist->getShareToken()) {
            $playlist->setShareToken(bin2hex(random_bytes(16)));
        }
        $playlist->setIsPublic(true);

        $this->entityManager->flush();

        return $this->shareState($playlist);
    }

    #[Route('', name: 'api_playlist_share_disable', methods: ['DELETE'])]
    public function disable(Playlist $playlist): JsonResponse
    {
        $this->denyAccessUnlessOwner($playlist);

        $playlist->setIsPublic(false);
        $this->entityManager->flush();

        return $this->shareState($playlist);
    }

    private function shareState(Playlist $playlist): JsonResponse
    {
        return $this->json([
            'isPublic' => $playlist->isPublic(),
            'shareToken' => $playlist->getShareToken(),
        ]);
    }

    private function denyAccessUnlessOwner(Playlist $playlist): void
    {
        $user = $this->getUser();
        if (!$user instanceof User || $playlist->getOwner()?->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('You do not own this playlist.');
        }
    }
}
