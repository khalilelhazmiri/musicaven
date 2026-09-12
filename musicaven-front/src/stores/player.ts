import {defineStore} from 'pinia'
import {computed, ref} from 'vue'
import type {Track} from '@/types/music'
import {mediaUrl} from '@/lib/media'

export const usePlayerStore = defineStore('player', () => {
    const audio = new Audio()
    audio.preload = 'metadata'

    const queue = ref<Track[]>([])
    const queueIndex = ref(-1)
    const isPlaying = ref(false)
    const isLoading = ref(false)
    const currentTime = ref(0)
    const duration = ref(0)
    const volume = ref(0.7)
    const error = ref<string | null>(null)
    audio.volume = volume.value

    audio.addEventListener('timeupdate', () => {
        currentTime.value = audio.currentTime
    })
    audio.addEventListener('loadedmetadata', () => {
        duration.value = audio.duration || 0
        isLoading.value = false
    })
    audio.addEventListener('waiting', () => {
        isLoading.value = true
    })
    audio.addEventListener('playing', () => {
        isLoading.value = false
    })
    audio.addEventListener('play', () => {
        isPlaying.value = true
    })
    audio.addEventListener('pause', () => {
        isPlaying.value = false
    })
    audio.addEventListener('ended', () => {
        void next()
    })
    audio.addEventListener('error', () => {
        isLoading.value = false
        error.value = 'Unable to play this track.'
    })

    const currentTrack = computed<Track | null>(() =>
        queueIndex.value >= 0 && queueIndex.value < queue.value.length
            ? queue.value[queueIndex.value]
            : null,
    )

    const hasNext = computed(() => queueIndex.value >= 0 && queueIndex.value < queue.value.length - 1)
    const hasPrevious = computed(() => queueIndex.value > 0)

    function loadAndPlay(track: Track) {
        const url = mediaUrl(track.streamUrl)
        if (!url) {
            error.value = 'This track has no audio uploaded yet.'
            return
        }
        error.value = null
        isLoading.value = true
        audio.src = url
        audio.play().catch(() => {
            isLoading.value = false
        })
    }

    function playTrack(track: Track, trackQueue?: Track[]) {
        const list = trackQueue ?? [track]
        const index = list.findIndex((t) => t.id === track.id)
        queue.value = list
        queueIndex.value = index >= 0 ? index : 0
        loadAndPlay(track)
    }

    function togglePlay() {
        if (!currentTrack.value) return
        if (audio.paused) {
            audio.play().catch(() => {
            })
        } else {
            audio.pause()
        }
    }

    async function next() {
        if (!hasNext.value) {
            audio.pause()
            return
        }
        queueIndex.value += 1
        loadAndPlay(queue.value[queueIndex.value])
    }

    function previous() {
        if (audio.currentTime > 3 || !hasPrevious.value) {
            audio.currentTime = 0
            return
        }
        queueIndex.value -= 1
        loadAndPlay(queue.value[queueIndex.value])
    }

    function seek(time: number) {
        audio.currentTime = time
    }

    function playAt(index: number) {
        if (index < 0 || index >= queue.value.length) return
        queueIndex.value = index
        loadAndPlay(queue.value[index])
    }

    function removeFromQueue(index: number) {
        if (index <= queueIndex.value || index >= queue.value.length) return
        queue.value = queue.value.filter((_, i) => i !== index)
    }

    function reorderUpcoming(upcoming: Track[]) {
        queue.value = [...queue.value.slice(0, queueIndex.value + 1), ...upcoming]
    }

    function setVolume(value: number) {
        volume.value = value
        audio.volume = value
    }

    return {
        queue,
        queueIndex,
        currentTrack,
        isPlaying,
        isLoading,
        currentTime,
        duration,
        volume,
        error,
        hasNext,
        hasPrevious,
        playTrack,
        togglePlay,
        next,
        previous,
        seek,
        setVolume,
        playAt,
        removeFromQueue,
        reorderUpcoming,
    }
})
