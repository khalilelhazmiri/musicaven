<script setup lang="ts">
import SidebarNav from './SidebarNav.vue'
import TopBar from './TopBar.vue'
import PlayerBar from './PlayerBar.vue'
import MobileNav from './MobileNav.vue'
</script>

<template>
  <div class="app-shell">
    <SidebarNav />
    <TopBar />
    <main class="main">
      <div class="main-inner">
        <slot />
      </div>
    </main>
    <PlayerBar />
    <MobileNav />
  </div>
</template>

<style scoped>
.app-shell {
  min-height: 100svh;
  display: grid;
  grid-template-columns: 260px 1fr;
  grid-template-rows: auto 1fr auto;
  grid-template-areas:
    'sidebar topbar'
    'sidebar main'
    'player player';
  background: var(--bg);
}

.main {
  grid-area: main;
  overflow-y: auto;
  position: relative;
}

.main-inner {
  padding: 0 2rem 2.5rem;
  max-width: 1280px;
}

@media (max-width: 860px) {
  .app-shell {
    grid-template-columns: 1fr;
    grid-template-rows: auto 1fr auto auto;
    grid-template-areas:
      'topbar'
      'main'
      'player'
      'nav';
  }

  .app-shell :deep(.sidebar) {
    display: none;
  }

  .main-inner {
    padding: 0 1rem 1.5rem;
  }
}
</style>
