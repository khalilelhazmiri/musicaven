<?php

namespace App\Controller;

use App\Entity\Album;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/albums/{id}/cover', name: 'api_album_cover_upload', methods: ['POST'])]
#[IsGranted('ROLE_ADMIN')]
class AlbumCoverUploadController extends AbstractController
{
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __invoke(
        Album $album,
        Request $request,
        FileUploader $fileUploader,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        $file = $request->files->get('file');

        if (null === $file) {
            return $this->json(['error' => 'No file uploaded. Send a multipart/form-data request with a "file" field.'], 400);
        }

        try {
            $fileName = $fileUploader->upload($file, 'albums', self::ALLOWED_MIME_TYPES);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        if ($previous = $album->getCoverFilename()) {
            $fileUploader->delete($previous, 'albums');
        }

        $album->setCoverFilename($fileName);
        $entityManager->flush();

        return $this->json(['coverFilename' => $fileName], 200);
    }
}
