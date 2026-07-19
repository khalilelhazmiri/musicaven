<?php

namespace App\Controller;

use App\Entity\Artist;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/artists/{id}/image', name: 'api_artist_image_upload', methods: ['POST'])]
#[IsGranted('ROLE_ADMIN')]
class ArtistImageUploadController extends AbstractController
{
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __invoke(
        Artist $artist,
        Request $request,
        FileUploader $fileUploader,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        $file = $request->files->get('file');

        if (null === $file) {
            return $this->json(['error' => 'No file uploaded. Send a multipart/form-data request with a "file" field.'], 400);
        }

        try {
            $fileName = $fileUploader->upload($file, 'artists', self::ALLOWED_MIME_TYPES);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        if ($previous = $artist->getImageFilename()) {
            $fileUploader->delete($previous, 'artists');
        }

        $artist->setImageFilename($fileName);
        $entityManager->flush();

        return $this->json(['imageFilename' => $fileName], 200);
    }
}
