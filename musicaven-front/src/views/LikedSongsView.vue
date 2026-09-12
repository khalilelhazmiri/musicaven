<script setup lang="ts">
import { onMounted } from 'vue'
import { useLikedTracksStore } from '@/stores/likedTracks'
import { usePlayerStore } from '@/stores/player'
import { mediaUrl, formatDuration } from '@/lib/media'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'
import AddToPlaylistMenu from '@/components/music/AddToPlaylistMenu.vue'
import LikeButton from '@/components/music/LikeButton.vue'

const likedTracksStore = useLikedTracksStore()
const player = usePlayerStore()

onMounted(() => {
  likedTracksStore.fetchAll()
})

function playAll(startIndex = 0) {
  if (likedTracksStore.tracks.length === 0) return
  player.playTrack(likedTracksStore.tracks[startIndex], likedTracksStore.tracks)
}
</script>

<template>
  <div class="liked-songs">
    <router-link :to="{ name: 'library' }" class="back-link">
      <Icon name="arrow-left" :size="16" /> Library
    </router-link>

    <div class="header">
      <div class="cover">
        <Icon name="heart" :size="34" />
      </div>
      <div class="info">
        <span class="eyebrow">Playlist</span>
        <h1>Liked Songs</h1>
        <span class="count">{{ likedTracksStore.tracks.length }} tracks</span>
        <div class="actions">
          <Button
            size="sm"
            class="rounded-full"
            :disabled="likedTracksStore.tracks.length === 0"
            @click="playAll()"
          >
            <Icon name="play" :size="14" /> Play
          </Button>
        </div>
      </div>
    </div>

    <div v-if="likedTracksStore.isLoading" class="loading-state">
      <Skeleton class="row-skeleton" v-for="n in 4" :key="n" />
    </div>

    <p v-else-if="likedTracksStore.tracks.length === 0" class="empty-note">
      Tracks you like will show up here. Tap the heart icon on any track to save it.
    </p>

    <ol v-else class="track-list">
      <li
        v-for="(track, index) in likedTracksStore.tracks"
        :key="track.id"
        class="track-row"
        :class="{ active: player.currentTrack?.id === track.id }"
      >
        <button class="track-main" @click="playAll(index)">
          <div
            class="cover-sm"
            :style="mediaUrl(track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(track.album.coverUrl)})` } : {}"
          >
            <Icon name="play" :size="14" />
          </div>
          <span class="meta">
            <span class="title">{{ track.title }}</span>
            <span class="artist">{{ track.album.artist.name }}</span>
          </span>
        </button>
        <span class="duration">{{ formatDuration(track.duration) }}</span>
        <AddToPlaylistMenu :track="track" />
        <LikeButton :track="track" />
      </li>
    </ol>
  </div>
</template>

<style scoped>
.liked-songs {
  padding-top: 2rem;
  max-width: 720px;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  color: var(--text-faint);
  font-size: 0.85rem;
  margin-bottom: 1.5rem;
}

.back-link:hover {
  color: var(--text);
}

.loading-state {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.row-skeleton {
  width: 100%;
  height: 52px;
  border-radius: var(--radius-sm);
}

.empty-note {
  color: var(--text-faint);
  font-size: 0.9rem;
}

.header {
  display: flex;
  gap: 1.5rem;
  align-items: flex-end;
  margin-bottom: 2rem;
}

.cover {
  width: 120px;
  height: 120px;
  flex-shrink: 0;
  border-radius: var(--radius-md);
  background: var(--gradient-brand);
  display: grid;
  place-items: center;
  color: #0a0710;
}

.info {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  min-width: 0;
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.1em;
  font-size: 0.72rem;
  font-weight: 700;
  color: var(--text-faint);
}

.info h1 {
  font-size: 2rem;
  line-height: 1.1;
}

.count {
  font-size: 0.8rem;
  color: var(--text-faint);
}

.actions {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.5rem;
  flex-wrap: wrap;
}

.track-list {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.track-row {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.5rem 0.6rem;
  border-radius: var(--radius-sm);
}

.track-row:hover,
.track-row.active {
  background: var(--surface-hover);
}

.track-main {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex: 1;
  min-width: 0;
  text-align: left;
}

.cover-sm {
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
}

.meta {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.artist {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.duration {
  font-size: 0.78rem;
  color: var(--text-faint);
  flex-shrink: 0;
}

@media (max-width: 480px) {
  .duration {
    display: none;
  }
  .header {
    gap: 1rem;
  }
  .cover {
    width: 90px;
    height: 90px;
  }
  .info h1 {
    font-size: 1.5rem;
  }
}
</style>
