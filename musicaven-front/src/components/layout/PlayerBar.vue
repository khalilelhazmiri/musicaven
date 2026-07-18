<script setup lang="ts">
import Icon from '../icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Slider } from '@/components/ui/slider'
</script>

<template>
  <footer class="player glass">
    <div class="track-info">
      <div class="cover-placeholder">
        <Icon name="playlist" :size="18" />
      </div>
      <div class="meta">
        <span class="title">Nothing playing yet</span>
        <span class="subtitle">Pick a track to start listening</span>
      </div>
      <Button variant="ghost" size="icon-sm" title="Like (coming soon)" disabled>
        <Icon name="heart" :size="16" />
      </Button>
    </div>

    <div class="controls">
      <div class="buttons">
        <Button variant="ghost" size="icon-sm" title="Previous" disabled>
          <Icon name="prev" :size="16" />
        </Button>
        <Button size="icon" class="play-btn" title="Play" disabled>
          <Icon name="play" :size="18" />
        </Button>
        <Button variant="ghost" size="icon-sm" title="Next" disabled>
          <Icon name="next" :size="16" />
        </Button>
      </div>
      <div class="progress">
        <span class="time">0:00</span>
        <Slider :model-value="[0]" :max="100" disabled class="flex-1" />
        <span class="time">0:00</span>
      </div>
    </div>

    <div class="volume">
      <Icon name="volume" :size="16" />
      <Slider :model-value="[70]" :max="100" disabled class="w-24" />
    </div>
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
}

.controls {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  min-width: 0;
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

.volume {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  justify-self: end;
  width: 140px;
  color: var(--text-muted);
}

@media (max-width: 860px) {
  .volume {
    display: none;
  }
  .player {
    grid-template-columns: auto 1fr;
  }
}
</style>
