<script setup lang="ts">
import { onMounted, watch } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { usePlaylistsStore } from '@/stores/playlists'
import { useLikedTracksStore } from '@/stores/likedTracks'
import { useRouter } from 'vue-router'
import Icon from '../icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'

const authStore = useAuthStore()
const playlistsStore = usePlaylistsStore()
const likedTracksStore = useLikedTracksStore()
const router = useRouter()

const navItems = [
  { name: 'home', label: 'Home', icon: 'home' },
  { name: 'search', label: 'Search', icon: 'search' },
  { name: 'library', label: 'Your library', icon: 'library' },
]

onMounted(() => {
  if (authStore.isAuthenticated) playlistsStore.fetchAll()
})

watch(
  () => authStore.isAuthenticated,
  (isAuth) => {
    if (isAuth) playlistsStore.fetchAll()
    else playlistsStore.reset()
  },
)

async function handleCreatePlaylist() {
  const name = window.prompt('Playlist name')
  if (!name) return
  const playlist = await playlistsStore.create(name)
  router.push({ name: 'playlist-detail', params: { id: playlist.id } })
}

function handleLogout() {
  playlistsStore.reset()
  likedTracksStore.reset()
  authStore.logout()
  router.push('/login')
}
</script>

<template>
  <aside class="sidebar">
    <router-link to="/" class="brand">
      <span class="brand-mark">M</span>
      <span class="brand-name gradient-text">Musicaven</span>
    </router-link>

    <nav class="nav">
      <router-link
        v-for="item in navItems"
        :key="item.name"
        :to="{ name: item.name }"
        class="nav-item"
        active-class="active"
      >
        <Icon :name="item.icon" />
        <span>{{ item.label }}</span>
      </router-link>
    </nav>

    <div class="playlists">
      <div class="playlists-header">
        <span>Playlists</span>
        <Button
          v-if="authStore.isAuthenticated"
          variant="ghost"
          size="icon-xs"
          title="Create playlist"
          @click="handleCreatePlaylist"
        >
          <Icon name="plus" :size="16" />
        </Button>
      </div>
      <p v-if="!authStore.isAuthenticated" class="empty-hint">
        Log in to create and view playlists.
      </p>
      <template v-else>
        <router-link :to="{ name: 'liked-songs' }" class="playlist-link liked-link" active-class="active">
          <Icon name="heart" :size="15" /> Liked Songs
        </router-link>
        <p v-if="playlistsStore.playlists.length === 0" class="empty-hint">
          Your playlists will show up here once you create one.
        </p>
      </template>
      <ul v-if="authStore.isAuthenticated && playlistsStore.playlists.length > 0" class="playlist-list">
        <li v-for="playlist in playlistsStore.playlists" :key="playlist.id">
          <router-link
            :to="{ name: 'playlist-detail', params: { id: playlist.id } }"
            class="playlist-link"
            active-class="active"
          >
            {{ playlist.name }}
          </router-link>
        </li>
      </ul>
    </div>

    <div class="sidebar-footer">
      <template v-if="authStore.isAuthenticated">
        <div class="account">
          <Avatar class="size-7">
            <AvatarFallback><Icon name="user" :size="14" /></AvatarFallback>
          </Avatar>
          <span class="account-email">{{ authStore.email }}</span>
          <Button variant="ghost" size="icon-xs" title="Log out" @click="handleLogout">
            <Icon name="logout" :size="16" />
          </Button>
        </div>
      </template>
      <template v-else>
        <Button as-child class="w-full">
          <router-link to="/register">Sign up free</router-link>
        </Button>
        <Button as-child variant="outline" class="w-full">
          <router-link to="/login">Log in</router-link>
        </Button>
      </template>
    </div>
  </aside>
</template>

<style scoped>
.sidebar {
  grid-area: sidebar;
  display: flex;
  flex-direction: column;
  gap: 1.75rem;
  padding: 1.5rem 1.25rem;
  background: var(--bg-elevated);
  border-right: 1px solid var(--border);
  overflow-y: auto;
}

.brand {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0 0.25rem;
}

.brand-mark {
  width: 34px;
  height: 34px;
  display: grid;
  place-items: center;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  color: #0a0710;
  font-family: var(--heading);
  font-weight: 800;
}

.brand-name {
  font-family: var(--heading);
  font-weight: 700;
  font-size: 1.15rem;
  letter-spacing: -0.02em;
}

.nav {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.65rem 0.9rem;
  border-radius: var(--radius-md);
  color: var(--text-muted);
  font-weight: 600;
  font-size: 0.92rem;
  transition: background 0.15s ease, color 0.15s ease;
}

.nav-item:hover {
  background: var(--surface-hover);
  color: var(--text);
}

.nav-item.active {
  background: var(--surface);
  color: var(--text);
  box-shadow: inset 2px 0 0 var(--accent-a);
}

.playlists {
  flex: 1;
  min-height: 0;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  padding-top: 0.5rem;
  border-top: 1px solid var(--border);
}

.playlists-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 0.25rem;
  color: var(--text-muted);
  font-weight: 600;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.06em;
}

.empty-hint {
  font-size: 0.85rem;
  padding: 0 0.25rem;
  color: var(--text-faint);
}

.playlist-list {
  display: flex;
  flex-direction: column;
  gap: 0.1rem;
  overflow-y: auto;
}

.playlist-link {
  display: block;
  padding: 0.45rem 0.5rem;
  border-radius: var(--radius-sm);
  font-size: 0.85rem;
  color: var(--text-muted);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: background 0.15s ease, color 0.15s ease;
}

.playlist-link:hover {
  background: var(--surface-hover);
  color: var(--text);
}

.playlist-link.active {
  background: var(--surface);
  color: var(--text);
}

.liked-link {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  font-weight: 600;
  margin-bottom: 0.25rem;
}

.icon-btn {
  display: grid;
  place-items: center;
  width: 28px;
  height: 28px;
  border-radius: var(--radius-pill);
  background: transparent;
  border: 1px solid var(--border-strong);
  color: var(--text-muted);
  transition: background 0.15s ease, color 0.15s ease;
}

.icon-btn:hover:not(:disabled) {
  background: var(--surface-hover);
  color: var(--text);
}

.icon-btn:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

.sidebar-footer {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.full {
  width: 100%;
}

.account {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.5rem 0.6rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
}

.avatar {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: var(--gradient-brand);
  color: #0a0710;
  flex-shrink: 0;
}

.account-email {
  flex: 1;
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 0.82rem;
  color: var(--text-muted);
}
</style>
