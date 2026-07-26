<?php

namespace App\Entity;

use App\Repository\LikedTrackRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LikedTrackRepository::class)]
#[ORM\Table(name: 'liked_track')]
#[ORM\UniqueConstraint(name: 'UNIQ_LIKED_TRACK', fields: ['owner', 'track'])]
class LikedTrack
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $owner = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Track $track = null;

    #[ORM\Column]
    private \DateTimeImmutable $likedAt;

    public function __construct()
    {
        $this->likedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getTrack(): ?Track
    {
        return $this->track;
    }

    public function setTrack(?Track $track): static
    {
        $this->track = $track;

        return $this;
    }

    public function getLikedAt(): \DateTimeImmutable
    {
        return $this->likedAt;
    }
}
