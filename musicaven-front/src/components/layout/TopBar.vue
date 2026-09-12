<script setup lang="ts">
import { useRouter } from 'vue-router'
import Icon from '../icons/Icon.vue'
import { Button } from '@/components/ui/button'

const router = useRouter()
</script>

<template>
  <header class="topbar">
    <div class="nav-arrows">
      <Button variant="secondary" size="icon-sm" class="rounded-full" title="Back" @click="router.back()">‹</Button>
      <Button variant="secondary" size="icon-sm" class="rounded-full" title="Forward" @click="router.forward()"
        >›</Button
      >
    </div>

    <button class="search-box" type="button" @click="router.push({ name: 'search' })">
      <Icon name="search" :size="16" />
      <span>Search for songs, artists, playlists…</span>
    </button>

    <div class="spacer" />
  </header>
</template>

<style scoped>
.topbar {
  grid-area: topbar;
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.85rem 2rem;
  position: sticky;
  top: 0;
  background: linear-gradient(to bottom, var(--bg) 60%, transparent);
  z-index: 5;
}

.nav-arrows {
  display: flex;
  gap: 0.4rem;
}

.search-box {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.55rem 1rem;
  border-radius: var(--radius-pill);
  background: var(--surface);
  border: 1px solid var(--border);
  color: var(--text-faint);
  font-size: 0.85rem;
  width: 320px;
  max-width: 40vw;
  transition: border-color 0.15s ease;
}

.search-box:hover {
  border-color: var(--border-strong);
}

.spacer {
  flex: 1;
}

@media (max-width: 860px) {
  .topbar {
    padding: 0.75rem 1rem;
  }

  .nav-arrows {
    display: none;
  }

  .search-box {
    width: auto;
    max-width: none;
    min-width: 0;
    flex: 1;
  }

  .spacer {
    display: none;
  }
}

@media (max-width: 420px) {
  .search-box span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
}
</style>
