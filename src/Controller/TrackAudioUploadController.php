<?php

namespace App\Controller;

use App\Entity\Track;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/tracks/{id}/audio', name: 'api_track_audio_upload', methods: ['POST'])]
#[IsGranted('ROLE_ADMIN')]
class TrackAudioUploadController extends AbstractController
{
    private const ALLOWED_MIME_TYPES = ['audio/mpeg', 'audio/mp3', 'audio/ogg', 'audio/wav', 'audio/x-wav'];

    public function __invoke(
        Track $track,
        Request $request,
        FileUploader $fileUploader,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        $file = $request->files->get('file');

        if (null === $file) {
            return $this->json(['error' => 'No file uploaded. Send a multipart/form-data request with a "file" field.'], 400);
        }

        try {
            $fileName = $fileUploader->upload($file, 'tracks', self::ALLOWED_MIME_TYPES);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        if ($previous = $track->getAudioFilename()) {
            $fileUploader->delete($previous, 'tracks');
        }

        $track->setAudioFilename($fileName);
        $entityManager->flush();

        return $this->json(['audioFilename' => $fileName], 200);
    }
}
