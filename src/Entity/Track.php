<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Repository\TrackRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TrackRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(),
        new Post(security: "is_granted('ROLE_ADMIN')"),
        new Patch(security: "is_granted('ROLE_ADMIN')"),
        new Delete(security: "is_granted('ROLE_ADMIN')"),
    ],
    normalizationContext: ['groups' => ['track:read']],
    denormalizationContext: ['groups' => ['track:write']],
)]
#[ApiFilter(SearchFilter::class, properties: ['title' => 'ipartial', 'album' => 'exact', 'album.artist' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['title', 'trackNumber', 'createdAt'])]
class Track
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['track:read', 'playlist:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Groups(['track:read', 'track:write', 'playlist:read'])]
    private ?string $title = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['track:read', 'track:write', 'playlist:read'])]
    private ?int $duration = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['track:read', 'track:write'])]
    private ?int $trackNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['track:read'])]
    private ?string $audioFilename = null;

    #[ORM\Column]
    #[Groups(['track:read'])]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(inversedBy: 'tracks')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['track:read', 'track:write', 'playlist:read'])]
    private ?Album $album = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(?int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getTrackNumber(): ?int
    {
        return $this->trackNumber;
    }

    public function setTrackNumber(?int $trackNumber): static
    {
        $this->trackNumber = $trackNumber;

        return $this;
    }

    public function getAudioFilename(): ?string
    {
        return $this->audioFilename;
    }

    public function setAudioFilename(?string $audioFilename): static
    {
        $this->audioFilename = $audioFilename;

        return $this;
    }

    /**
     * Relative URL to stream this track's audio, or null if no audio has been uploaded yet.
     */
    #[ApiProperty]
    #[Groups(['track:read', 'playlist:read'])]
    public function getStreamUrl(): ?string
    {
        if (null === $this->audioFilename || null === $this->id) {
            return null;
        }

        return sprintf('/api/tracks/%d/stream', $this->id);
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getAlbum(): ?Album
    {
        return $this->album;
    }

    public function setAlbum(?Album $album): static
    {
        $this->album = $album;

        return $this;
    }
}
