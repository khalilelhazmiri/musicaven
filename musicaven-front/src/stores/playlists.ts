import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Playlist } from '@/types/music'
import * as playlistsApi from '@/api/playlists'

export const usePlaylistsStore = defineStore('playlists', () => {
  const playlists = ref<Playlist[]>([])
  const isLoading = ref(false)
  const loaded = ref(false)

  async function fetchAll(force = false) {
    if (loaded.value && !force) return
    isLoading.value = true
    try {
      playlists.value = await playlistsApi.fetchPlaylists()
      loaded.value = true
    } finally {
      isLoading.value = false
    }
  }

  async function create(name: string, description?: string) {
    const playlist = await playlistsApi.createPlaylist(name, description)
    playlists.value = [...playlists.value, playlist]
    return playlist
  }

  async function rename(id: number, name: string) {
    const updated = await playlistsApi.updatePlaylist(id, { name })
    const index = playlists.value.findIndex((p) => p.id === id)
    if (index !== -1) playlists.value[index] = updated
    return updated
  }

  async function remove(id: number) {
    await playlistsApi.deletePlaylist(id)
    playlists.value = playlists.value.filter((p) => p.id !== id)
  }

  async function addTrack(playlistId: number, trackId: number) {
    await playlistsApi.addTrackToPlaylist(playlistId, trackId)
    await fetchAll(true)
  }

  function reset() {
    playlists.value = []
    loaded.value = false
  }

  return { playlists, isLoading, loaded, fetchAll, create, rename, remove, addTrack, reset }
})
