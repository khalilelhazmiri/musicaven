<script setup lang="ts">
const props = defineProps<{ name: string; size?: number }>()

const paths: Record<string, string> = {
  home: 'M3 11.5 12 4l9 7.5M5 10v9a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1v-9',
  search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm9 2-4.35-4.35',
  library: 'M4 4v16M9 4v16M14 5.5 19 20',
  playlist: 'M4 6h11M4 12h11M4 18h7M17 10v9m0-9 3 3m-3-3-3 3',
  play: 'M6 4.5v15l13-7.5-13-7.5Z',
  pause: 'M7 4h3v16H7zM14 4h3v16h-3z',
  next: 'M5 5v14l10-7L5 5Zm12 0v14',
  prev: 'M19 5v14L9 12l10-7ZM7 5v14',
  heart: 'M12 20.5s-7.5-4.6-10-9.3C.4 8 2 4.5 5.6 4c2-.3 3.9.7 5 2.3a1 1 0 0 0 1.7 0c1.1-1.6 3-2.6 5-2.3 3.6.5 5.2 4 3.6 7.2-2.5 4.7-10 9.3-10 9.3Z',
  user: 'M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm-8 8a8 8 0 0 1 16 0',
  logout: 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
  volume: 'M4 9v6h4l5 5V4L8 9H4Zm12.5 3a4.5 4.5 0 0 0-2-3.7v7.4a4.5 4.5 0 0 0 2-3.7Z',
  plus: 'M12 5v14M5 12h14',
  trash: 'M4 7h16M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-9 0 1 13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1l1-13',
  'chevron-up': 'M6 15l6-6 6 6',
  'chevron-down': 'M6 9l6 6 6-6',
  'arrow-left': 'M19 12H5m0 0 7 7m-7-7 7-7',
  edit: 'M4 20h4L20 8l-4-4L4 16v4Zm12-14 4 4',
  link: 'M9 15l6-6M10 7l1.5-1.5a3.5 3.5 0 0 1 5 5L15 12M14 17l-1.5 1.5a3.5 3.5 0 0 1-5-5L9 12',
  copy: 'M8 8V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1h-3M5 8h10a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z',
  check: 'M5 13l4 4L19 7',
  grip: 'M8 9h8M8 15h8',
  close: 'M6 6l12 12M18 6L6 18',
  queue: 'M4 6h16M4 12h16M4 18h10',
}
</script>

<template>
  <svg
    :width="props.size ?? 20"
    :height="props.size ?? 20"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
  >
    <path :d="paths[props.name] ?? ''" />
  </svg>
</template>
