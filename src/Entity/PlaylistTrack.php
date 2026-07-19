<?php

namespace App\Entity;

use App\Repository\PlaylistTrackRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * Join entity linking a Playlist to a Track with an explicit ordering position,
 * allowing tracks to be reordered independently of insertion order.
 */
#[ORM\Entity(repositoryClass: PlaylistTrackRepository::class)]
#[ORM\Table(name: 'playlist_track')]
#[ORM\UniqueConstraint(name: 'UNIQ_PLAYLIST_TRACK', fields: ['playlist', 'track'])]
class PlaylistTrack
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['playlist:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Playlist::class, inversedBy: 'playlistTracks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Playlist $playlist = null;

    #[ORM\ManyToOne(targetEntity: Track::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['playlist:read'])]
    private ?Track $track = null;

    #[ORM\Column]
    #[Groups(['playlist:read'])]
    private int $position = 0;

    #[ORM\Column]
    #[Groups(['playlist:read'])]
    private \DateTimeImmutable $addedAt;

    public function __construct()
    {
        $this->addedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlaylist(): ?Playlist
    {
        return $this->playlist;
    }

    public function setPlaylist(?Playlist $playlist): static
    {
        $this->playlist = $playlist;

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

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getAddedAt(): \DateTimeImmutable
    {
        return $this->addedAt;
    }
}
