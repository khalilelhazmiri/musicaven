<?php

namespace App\DataFixtures;

use App\Entity\Album;
use App\Entity\Artist;
use App\Entity\Track;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Seeds a small, fictional music catalog so Search/Browse/Liked Songs have
 * real content to show. Never purges existing data (loaded with --append),
 * and generates short synthesized tone clips as stand-in audio for each
 * track — no real audio files are bundled with the app.
 */
class AppFixtures extends Fixture
{
    private const CATALOG = [
        [
            'name' => 'Nova Wildfire',
            'bio' => 'A synthwave project built on neon arpeggios and late-night drives.',
            'albums' => [
                [
                    'title' => 'Neon Horizon',
                    'year' => 2024,
                    'tracks' => ['Skyline Drift', 'Chrome Heart', 'Afterglow', 'Midnight Circuit', 'Velvet Static'],
                ],
            ],
        ],
        [
            'name' => 'The Paper Cranes',
            'bio' => 'Indie folk duo writing quiet songs about small rooms and long winters.',
            'albums' => [
                [
                    'title' => 'Quiet Rooms',
                    'year' => 2022,
                    'tracks' => ['Paper Boats', 'Slow Light', 'Kitchen Table', 'Autumn Again'],
                ],
                [
                    'title' => 'Loose Threads',
                    'year' => 2023,
                    'tracks' => ['Unravel', 'Porch Light', 'Better Days'],
                ],
            ],
        ],
        [
            'name' => 'Kilo Static',
            'bio' => 'Techno producer chasing the sound of dead radio channels.',
            'albums' => [
                [
                    'title' => 'Signal Loss',
                    'year' => 2025,
                    'tracks' => ['Interference', 'Ghost Frequency', 'Static Bloom', 'Low Orbit', 'Deadband'],
                ],
            ],
        ],
        [
            'name' => 'Sable & Sun',
            'bio' => 'Soul and R&B songwriting duo out of a home studio, all warm tape hiss.',
            'albums' => [
                [
                    'title' => 'Golden Hour',
                    'year' => 2023,
                    'tracks' => ['Honeyed', 'Slow Burn', 'Amber Light', 'Til Sunrise'],
                ],
            ],
        ],
        [
            'name' => 'The Rusted Choir',
            'bio' => 'A four-piece rock band that never quite got the garage door fixed.',
            'albums' => [
                [
                    'title' => 'Iron & Echo',
                    'year' => 2021,
                    'tracks' => ['Rust Belt', 'Broken Amp', 'Echo Chamber', 'Last Call', 'Gravel Road'],
                ],
            ],
        ],
        [
            'name' => 'Juniper Says',
            'bio' => 'Dream pop songwriter layering tape loops until they blur into weather.',
            'albums' => [
                [
                    'title' => 'Soft Static',
                    'year' => 2024,
                    'tracks' => ['Cloud Nine', 'Halflight', 'Underwater', 'Tape Loop'],
                ],
                [
                    'title' => 'Pale Blue',
                    'year' => 2025,
                    'tracks' => ['Wildflower', 'Glass House', 'Slow Fade'],
                ],
            ],
        ],
    ];

    public function __construct(
        #[Autowire(param: 'app.uploads_directory')]
        private readonly string $uploadsDirectory,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $tracksDirectory = rtrim($this->uploadsDirectory, '/\\').DIRECTORY_SEPARATOR.'tracks';
        if (!is_dir($tracksDirectory)) {
            mkdir($tracksDirectory, 0775, true);
        }

        foreach (self::CATALOG as $artistIndex => $artistData) {
            $artist = new Artist();
            $artist->setName($artistData['name']);
            $artist->setBio($artistData['bio']);
            $manager->persist($artist);

            // Each artist gets its own key/pitch center, a fifth apart, so tracks are audibly distinct.
            $baseFrequency = 196.0 * 2 ** ($artistIndex * 7 / 12);

            foreach ($artistData['albums'] as $albumData) {
                $album = new Album();
                $album->setTitle($albumData['title']);
                $album->setReleaseYear($albumData['year']);
                $album->setArtist($artist);
                $manager->persist($album);

                foreach ($albumData['tracks'] as $trackIndex => $title) {
                    $duration = 14 + (($trackIndex * 7 + $artistIndex * 3) % 10);
                    $frequency = $baseFrequency * (2 ** (($trackIndex % 4) / 12));

                    $fileName = sprintf('fixture-%s.wav', bin2hex(random_bytes(8)));
                    file_put_contents(
                        $tracksDirectory.DIRECTORY_SEPARATOR.$fileName,
                        $this->generateToneWav($frequency, $duration),
                    );

                    $track = new Track();
                    $track->setTitle($title);
                    $track->setTrackNumber($trackIndex + 1);
                    $track->setDuration($duration);
                    $track->setAlbum($album);
                    $track->setAudioFilename($fileName);
                    $manager->persist($track);
                }
            }
        }

        $manager->flush();
    }

    /**
     * Generates a short mono 16-bit PCM WAV: a gentle major-triad arpeggio at the given
     * root frequency, with a fade in/out envelope to avoid clicks. Stands in for real
     * audio so every seeded track is actually playable end to end.
     */
    private function generateToneWav(float $rootFrequency, int $durationSeconds): string
    {
        $sampleRate = 44100;
        $totalSamples = $sampleRate * $durationSeconds;
        $amplitude = 0.28 * 32767;
        $fadeSamples = (int) (0.15 * $sampleRate);

        // Root, major third, fifth — repeated in a slow arpeggio for the track's duration.
        $intervals = [1.0, 5 / 4, 3 / 2, 5 / 4];
        $noteSamples = (int) ($sampleRate * 0.9);

        $pcm = '';
        for ($i = 0; $i < $totalSamples; ++$i) {
            $note = $intervals[intdiv($i, $noteSamples) % count($intervals)];
            $frequency = $rootFrequency * $note;
            $sample = sin(2 * M_PI * $frequency * ($i / $sampleRate));

            $envelope = 1.0;
            if ($i < $fadeSamples) {
                $envelope = $i / $fadeSamples;
            } elseif ($i > $totalSamples - $fadeSamples) {
                $envelope = ($totalSamples - $i) / $fadeSamples;
            }

            $pcm .= pack('v', (int) round($sample * $amplitude * $envelope));
        }

        $dataSize = strlen($pcm);
        $byteRate = $sampleRate * 2;

        $header = 'RIFF'.pack('V', 36 + $dataSize).'WAVE';
        $header .= 'fmt '.pack('V', 16).pack('v', 1).pack('v', 1);
        $header .= pack('V', $sampleRate).pack('V', $byteRate).pack('v', 2).pack('v', 16);
        $header .= 'data'.pack('V', $dataSize);

        return $header.$pcm;
    }
}
