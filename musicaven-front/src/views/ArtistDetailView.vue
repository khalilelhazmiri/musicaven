<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import * as musicApi from '@/api/music'
import { mediaUrl } from '@/lib/media'
import type { Album, Artist } from '@/types/music'
import Icon from '@/components/icons/Icon.vue'
import { Skeleton } from '@/components/ui/skeleton'

const props = defineProps<{ id: number }>()

const artist = ref<Artist | null>(null)
const albums = ref<Album[]>([])
const isLoading = ref(true)
const loadError = ref<string | null>(null)

async function load() {
  isLoading.value = true
  loadError.value = null
  try {
    const [artistData, albumData] = await Promise.all([
      musicApi.fetchArtist(props.id),
      musicApi.fetchAlbums({ artistId: props.id, itemsPerPage: 50 }),
    ])
    artist.value = artistData
    albums.value = albumData
  } catch {
    loadError.value = 'Could not load this artist.'
  } finally {
    isLoading.value = false
  }
}

onMounted(load)
watch(() => props.id, load)
</script>

<template>
  <div class="artist-detail">
    <router-link :to="{ name: 'search' }" class="back-link">
      <Icon name="arrow-left" :size="16" /> Back
    </router-link>

    <div v-if="isLoading" class="loading-state">
      <Skeleton class="title-skeleton" />
      <div class="grid">
        <Skeleton class="album-card-skeleton" v-for="n in 4" :key="n" />
      </div>
    </div>

    <p v-else-if="loadError" class="empty-note">{{ loadError }}</p>

    <template v-else-if="artist">
      <div class="header">
        <div
          class="avatar"
          :style="mediaUrl(artist.imageUrl) ? { backgroundImage: `url(${mediaUrl(artist.imageUrl)})` } : {}"
        >
          <Icon v-if="!artist.imageUrl" name="user" :size="34" />
        </div>
        <div class="info">
          <span class="eyebrow">Artist</span>
          <h1>{{ artist.name }}</h1>
          <p v-if="artist.bio" class="bio">{{ artist.bio }}</p>
        </div>
      </div>

      <h2 class="section-title">Albums</h2>
      <p v-if="albums.length === 0" class="empty-note">No albums yet.</p>
      <div v-else class="grid">
        <router-link
          v-for="album in albums"
          :key="album.id"
          :to="{ name: 'album-detail', params: { id: album.id } }"
          class="album-card"
        >
          <div
            class="cover"
            :style="mediaUrl(album.coverUrl) ? { backgroundImage: `url(${mediaUrl(album.coverUrl)})` } : {}"
          >
            <Icon v-if="!album.coverUrl" name="library" :size="26" />
          </div>
          <span class="album-title">{{ album.title }}</span>
          <span v-if="album.releaseYear" class="album-year">{{ album.releaseYear }}</span>
        </router-link>
      </div>
    </template>
  </div>
</template>

<style scoped>
.artist-detail {
  padding-top: 2rem;
  max-width: 860px;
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
  gap: 1.25rem;
}

.title-skeleton {
  width: 240px;
  height: 40px;
  border-radius: var(--radius-sm);
}

.album-card-skeleton {
  width: 100%;
  aspect-ratio: 0.85;
  border-radius: var(--radius-md);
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

.avatar {
  width: 120px;
  height: 120px;
  flex-shrink: 0;
  border-radius: 50%;
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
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

.bio {
  color: var(--text-muted);
  font-size: 0.9rem;
  max-width: 480px;
}

.section-title {
  font-size: 1.1rem;
  margin-bottom: 1rem;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 1.1rem;
}

.album-card {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  padding: 0.9rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  transition: background 0.15s ease, transform 0.15s ease;
}

.album-card:hover {
  background: var(--surface-hover);
  transform: translateY(-3px);
}

.cover {
  width: 100%;
  aspect-ratio: 1;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
}

.album-title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.album-year {
  font-size: 0.78rem;
  color: var(--text-faint);
}

@media (max-width: 480px) {
  .header {
    gap: 1rem;
  }
  .avatar {
    width: 90px;
    height: 90px;
  }
  .info h1 {
    font-size: 1.5rem;
  }
  .grid {
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 0.75rem;
  }
}
</style>
