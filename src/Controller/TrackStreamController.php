<?php

namespace App\Controller;

use App\Entity\Track;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/tracks/{id}/stream', name: 'api_track_stream', methods: ['GET'])]
class TrackStreamController extends AbstractController
{
    public function __construct(
        private readonly string $uploadsDirectory,
    ) {
    }

    public function __invoke(Track $track): BinaryFileResponse
    {
        $fileName = $track->getAudioFilename();

        if (null === $fileName) {
            throw $this->createNotFoundException('This track does not have an audio file uploaded yet.');
        }

        $path = rtrim($this->uploadsDirectory, '/\\').DIRECTORY_SEPARATOR.'tracks'.DIRECTORY_SEPARATOR.$fileName;

        if (!is_file($path)) {
            throw $this->createNotFoundException('The audio file for this track could not be found.');
        }

        // BinaryFileResponse + the framework's ResponseListener (which calls
        // $response->prepare($request)) together handle HTTP Range requests,
        // enabling seeking and progressive playback in the <audio> element.
        $response = new BinaryFileResponse($path);
        $response->setAutoEtag();
        $response->setAutoLastModified();
        $response->headers->set('Accept-Ranges', 'bytes');
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, $fileName);

        return $response;
    }
}
