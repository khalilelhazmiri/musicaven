<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    public function __construct(
        private readonly string $uploadsDirectory,
        private readonly SluggerInterface $slugger,
    ) {
    }

    /**
     * Moves an uploaded file into public/uploads/{subDirectory} with a unique, safe filename.
     *
     * @param string[] $allowedMimeTypes
     *
     * @throws \InvalidArgumentException if the file's mime type is not allowed
     */
    public function upload(UploadedFile $file, string $subDirectory, array $allowedMimeTypes): string
    {
        if (!in_array($file->getMimeType(), $allowedMimeTypes, true)) {
            throw new \InvalidArgumentException(sprintf(
                'Unsupported file type "%s". Allowed types: %s.',
                $file->getMimeType(),
                implode(', ', $allowedMimeTypes)
            ));
        }

        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename)->lower();
        $fileName = sprintf('%s-%s.%s', $safeFilename, uniqid(), $file->guessExtension());

        $targetDirectory = rtrim($this->uploadsDirectory, '/\\').DIRECTORY_SEPARATOR.$subDirectory;

        try {
            $file->move($targetDirectory, $fileName);
        } catch (FileException $e) {
            throw new \RuntimeException('Failed to store uploaded file.', 0, $e);
        }

        return $fileName;
    }

    public function delete(string $fileName, string $subDirectory): void
    {
        $path = rtrim($this->uploadsDirectory, '/\\').DIRECTORY_SEPARATOR.$subDirectory.DIRECTORY_SEPARATOR.$fileName;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
