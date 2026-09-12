<script setup lang="ts">
import { computed, ref } from 'vue'
import Icon from '../icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Slider } from '@/components/ui/slider'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import { mediaUrl, formatDuration } from '@/lib/media'
import LikeButton from '@/components/music/LikeButton.vue'
import QueuePanel from '@/components/music/QueuePanel.vue'

const player = usePlayerStore()
const authStore = useAuthStore()

const isQueueOpen = ref(false)

const hasTrack = computed(() => player.currentTrack !== null)
const coverUrl = computed(() => mediaUrl(player.currentTrack?.album.coverUrl))
const progressValue = computed(() => [player.currentTime])

function onSeek(value: number[] | undefined) {
  const time = value?.[0]
  if (typeof time === 'number') player.seek(time)
}

function onVolume(value: number[] | undefined) {
  const vol = value?.[0]
  if (typeof vol === 'number') player.setVolume(vol / 100)
}
</script>

<template>
  <footer class="player glass">
    <div class="track-info">
      <div class="cover-placeholder" :style="coverUrl ? { backgroundImage: `url(${coverUrl})` } : {}">
        <Icon v-if="!coverUrl" name="playlist" :size="18" />
      </div>
      <div class="meta">
        <span class="title">{{ player.currentTrack?.title ?? 'Nothing playing yet' }}</span>
        <span class="subtitle">{{ player.currentTrack?.album.artist.name ?? 'Pick a track to start listening' }}</span>
      </div>
      <LikeButton v-if="player.currentTrack && authStore.isAuthenticated" :track="player.currentTrack" />
      <Button v-else variant="ghost" size="icon-sm" title="Like" disabled>
        <Icon name="heart" :size="16" />
      </Button>
    </div>

    <div class="controls">
      <div class="buttons">
        <Button
          variant="ghost"
          size="icon-sm"
          title="Previous"
          :disabled="!hasTrack"
          @click="player.previous()"
        >
          <Icon name="prev" :size="16" />
        </Button>
        <Button
          size="icon"
          class="play-btn"
          :title="player.isPlaying ? 'Pause' : 'Play'"
          :disabled="!hasTrack"
          @click="player.togglePlay()"
        >
          <Icon :name="player.isPlaying ? 'pause' : 'play'" :size="18" />
        </Button>
        <Button
          variant="ghost"
          size="icon-sm"
          title="Next"
          :disabled="!hasTrack || !player.hasNext"
          @click="player.next()"
        >
          <Icon name="next" :size="16" />
        </Button>
      </div>
      <div class="progress">
        <span class="time">{{ formatDuration(player.currentTime) }}</span>
        <Slider
          :model-value="progressValue"
          :max="player.duration || 1"
          :step="1"
          :disabled="!hasTrack"
          class="flex-1"
          @update:model-value="onSeek"
        />
        <span class="time">{{ formatDuration(player.duration) }}</span>
      </div>
      <p v-if="player.error" class="player-error">{{ player.error }}</p>
    </div>

    <div class="volume">
      <Button
        variant="ghost"
        size="icon-sm"
        title="Queue"
        :class="{ 'queue-active': isQueueOpen }"
        @click="isQueueOpen = !isQueueOpen"
      >
        <Icon name="queue" :size="16" />
      </Button>
      <div class="volume-controls">
        <Icon name="volume" :size="16" />
        <Slider :model-value="[player.volume * 100]" :max="100" class="w-24" @update:model-value="onVolume" />
      </div>
    </div>

    <QueuePanel v-if="isQueueOpen" @close="isQueueOpen = false" />
  </footer>
</template>

<style scoped>
.player {
  grid-area: player;
  display: grid;
  grid-template-columns: 1fr minmax(320px, 2fr) 1fr;
  align-items: center;
  gap: 1.5rem;
  padding: 0.85rem 1.5rem;
  border-top: 1px solid var(--border);
  border-left: none;
  border-right: none;
  border-bottom: none;
}

.track-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  min-width: 0;
}

.cover-placeholder {
  width: 48px;
  height: 48px;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
  flex-shrink: 0;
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

.subtitle {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.controls {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  min-width: 0;
  position: relative;
}

.buttons {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.play-btn {
  border-radius: 50%;
  background: var(--text);
  color: var(--bg);
}

.progress {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  width: 100%;
}

.time {
  font-size: 0.72rem;
  color: var(--text-faint);
  font-variant-numeric: tabular-nums;
}

.player-error {
  position: absolute;
  bottom: -1.1rem;
  font-size: 0.7rem;
  color: var(--danger, #ff6b6b);
}

.volume {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  justify-self: end;
  width: 140px;
  color: var(--text-muted);
}

.volume-controls {
  display: flex;
  align-items: center;
  gap: 0.6rem;
}

.queue-active {
  color: var(--accent-a, var(--text));
}

@media (max-width: 860px) {
  .volume {
    width: auto;
    justify-self: auto;
  }
  .volume-controls {
    display: none;
  }
  .player {
    grid-template-columns: auto 1fr auto;
    padding: 0.65rem 1rem;
    gap: 0.6rem;
  }
  .meta {
    max-width: 30vw;
  }
}

@media (max-width: 480px) {
  .cover-placeholder {
    width: 38px;
    height: 38px;
  }
  .subtitle {
    display: none;
  }
  .progress .time {
    display: none;
  }
  .buttons {
    gap: 0.6rem;
  }
}
</style>
