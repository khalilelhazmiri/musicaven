<script setup lang="ts">
import Icon from '../icons/Icon.vue'

const navItems = [
  { name: 'home', label: 'Home', icon: 'home' },
  { name: 'search', label: 'Search', icon: 'search' },
  { name: 'library', label: 'Library', icon: 'library' },
  { name: 'liked-songs', label: 'Liked', icon: 'heart' },
]
</script>

<template>
  <nav class="mobile-nav">
    <router-link
      v-for="item in navItems"
      :key="item.name"
      :to="{ name: item.name }"
      class="mobile-nav-item"
      active-class="active"
    >
      <Icon :name="item.icon" :size="20" />
      <span>{{ item.label }}</span>
    </router-link>
  </nav>
</template>

<style scoped>
.mobile-nav {
  grid-area: nav;
  display: none;
  align-items: center;
  justify-content: space-around;
  padding: 0.4rem 0.5rem calc(0.4rem + env(safe-area-inset-bottom));
  background: var(--bg-elevated);
  border-top: 1px solid var(--border);
}

.mobile-nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.2rem;
  padding: 0.3rem 0.7rem;
  border-radius: var(--radius-sm);
  color: var(--text-faint);
  font-size: 0.66rem;
  font-weight: 600;
}

.mobile-nav-item.active {
  color: var(--text);
}

@media (max-width: 860px) {
  .mobile-nav {
    display: flex;
  }
}
</style>
