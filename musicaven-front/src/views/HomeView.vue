<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'

const authStore = useAuthStore()

interface MockTrack {
  title: string
  artist: string
  gradient: string
}

const trending: MockTrack[] = [
  { title: 'Neon Tide', artist: 'Volt City', gradient: 'linear-gradient(135deg,#b829ff,#3a1c71)' },
  { title: 'Glass Horizon', artist: 'Aria Moon', gradient: 'linear-gradient(135deg,#14e0c4,#0f3d5c)' },
  { title: 'Midnight Static', artist: 'Ember Row', gradient: 'linear-gradient(135deg,#ff2e93,#7a1e4f)' },
  { title: 'Paper Skies', artist: 'Lull', gradient: 'linear-gradient(135deg,#ffb347,#7a3b1e)' },
  { title: 'Velvet Circuit', artist: 'Noir Pulse', gradient: 'linear-gradient(135deg,#6f6bff,#1e1e5c)' },
  { title: 'Echo Bloom', artist: 'Saya', gradient: 'linear-gradient(135deg,#20e3b2,#1a5c5c)' },
]

const madeForYou: MockTrack[] = [
  { title: 'Late Night Focus', artist: 'Mix · Musicaven', gradient: 'linear-gradient(135deg,#3a1c71,#08070c)' },
  { title: 'Analog Feelings', artist: 'Mix · Musicaven', gradient: 'linear-gradient(135deg,#0f3d5c,#08070c)' },
  { title: 'Sunday Drift', artist: 'Mix · Musicaven', gradient: 'linear-gradient(135deg,#7a1e4f,#08070c)' },
  { title: 'City Lights', artist: 'Mix · Musicaven', gradient: 'linear-gradient(135deg,#1e1e5c,#08070c)' },
]
</script>

<template>
  <section class="hero">
    <div class="hero-glow" />
    <p class="eyebrow">Welcome back</p>
    <h1>
      <span v-if="authStore.isAuthenticated" class="gradient-text">{{ authStore.email }}</span>
      <template v-else>
        Your sound,
        <br />
        <span class="gradient-text">everywhere.</span>
      </template>
    </h1>
    <p class="hero-subtitle">
      Stream your favorite tracks, build playlists that hit different, and share them with anyone.
    </p>
    <div v-if="!authStore.isAuthenticated" class="hero-actions">
      <Button as-child size="lg" class="rounded-full">
        <router-link to="/register">Get started free</router-link>
      </Button>
      <Button as-child size="lg" variant="outline" class="rounded-full">
        <router-link to="/login">I already have an account</router-link>
      </Button>
    </div>
  </section>

  <section class="row">
    <div class="row-header">
      <h2>Trending now</h2>
      <span class="row-note">Sample tracks — the real catalog is coming soon</span>
    </div>
    <div class="card-scroll">
      <button v-for="track in trending" :key="track.title" class="track-card">
        <div class="cover" :style="{ background: track.gradient }">
          <span class="play-overlay"><Icon name="play" :size="20" /></span>
        </div>
        <span class="track-title">{{ track.title }}</span>
        <span class="track-artist">{{ track.artist }}</span>
      </button>
    </div>
  </section>

  <section class="row">
    <div class="row-header">
      <h2>Made for you</h2>
      <span class="row-note">Personalized mixes will appear here</span>
    </div>
    <div class="card-scroll">
      <button v-for="mix in madeForYou" :key="mix.title" class="track-card">
        <div class="cover" :style="{ background: mix.gradient }">
          <span class="play-overlay"><Icon name="play" :size="20" /></span>
        </div>
        <span class="track-title">{{ mix.title }}</span>
        <span class="track-artist">{{ mix.artist }}</span>
      </button>
    </div>
  </section>
</template>

<style scoped>
.hero {
  position: relative;
  padding: 3.5rem 0 2.5rem;
  overflow: hidden;
}

.hero-glow {
  position: absolute;
  inset: -20% -10% auto -10%;
  height: 320px;
  background: var(--gradient-glow);
  filter: blur(10px);
  z-index: -1;
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.14em;
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--text-faint);
  margin-bottom: 0.75rem;
}

.hero h1 {
  font-size: 3rem;
  line-height: 1.05;
}

.hero-subtitle {
  margin-top: 1rem;
  max-width: 480px;
  font-size: 1.05rem;
}

.hero-actions {
  margin-top: 1.75rem;
  display: flex;
  gap: 0.85rem;
  flex-wrap: wrap;
}

.row {
  padding: 1.5rem 0;
}

.row-header {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1rem;
}

.row-note {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
}

.card-scroll {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: 168px;
  gap: 1.1rem;
  overflow-x: auto;
  padding-bottom: 0.5rem;
}

.track-card {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  padding: 0.9rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  text-align: left;
  transition: background 0.15s ease, transform 0.15s ease;
}

.track-card:hover {
  background: var(--surface-hover);
  transform: translateY(-3px);
}

.cover {
  width: 100%;
  aspect-ratio: 1;
  border-radius: var(--radius-sm);
  display: grid;
  place-items: center;
  position: relative;
}

.play-overlay {
  display: grid;
  place-items: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(8, 7, 12, 0.55);
  color: #fff;
  opacity: 0;
  transition: opacity 0.15s ease;
}

.track-card:hover .play-overlay {
  opacity: 1;
}

.track-title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.track-artist {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
