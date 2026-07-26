import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { Track } from '@/types/music'
import * as likedTracksApi from '@/api/likedTracks'

export const useLikedTracksStore = defineStore('likedTracks', () => {
  const tracks = ref<Track[]>([])
  const isLoading = ref(false)
  const loaded = ref(false)

  const likedIds = computed(() => new Set(tracks.value.map((track) => track.id)))

  async function fetchAll(force = false) {
    if (loaded.value && !force) return
    isLoading.value = true
    try {
      tracks.value = await likedTracksApi.fetchLikedTracks()
      loaded.value = true
    } finally {
      isLoading.value = false
    }
  }

  function isLiked(trackId: number): boolean {
    return likedIds.value.has(trackId)
  }

  async function toggle(track: Track) {
    if (isLiked(track.id)) {
      tracks.value = tracks.value.filter((t) => t.id !== track.id)
      await likedTracksApi.unlikeTrack(track.id)
    } else {
      tracks.value = [track, ...tracks.value]
      await likedTracksApi.likeTrack(track.id)
    }
  }

  function reset() {
    tracks.value = []
    loaded.value = false
  }

  return { tracks, isLoading, loaded, likedIds, fetchAll, isLiked, toggle, reset }
})
