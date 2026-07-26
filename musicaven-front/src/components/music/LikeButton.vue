<script setup lang="ts">
import { onMounted, ref } from 'vue'
import type { Track } from '@/types/music'
import { useLikedTracksStore } from '@/stores/likedTracks'
import { Button } from '@/components/ui/button'
import Icon from '@/components/icons/Icon.vue'

const props = defineProps<{ track: Track }>()

const likedTracksStore = useLikedTracksStore()
const isToggling = ref(false)

onMounted(() => {
  likedTracksStore.fetchAll()
})

async function handleToggle() {
  isToggling.value = true
  try {
    await likedTracksStore.toggle(props.track)
  } finally {
    isToggling.value = false
  }
}
</script>

<template>
  <Button
    variant="ghost"
    size="icon-sm"
    :title="likedTracksStore.isLiked(track.id) ? 'Remove from Liked Songs' : 'Save to Liked Songs'"
    :disabled="isToggling"
    :class="{ liked: likedTracksStore.isLiked(track.id) }"
    @click.stop="handleToggle"
  >
    <Icon name="heart" :size="14" />
  </Button>
</template>

<style scoped>
.liked {
  color: var(--accent-a, #ff4d8d);
}
</style>
