<script setup lang="ts"></script>

<template>
  <div class="auth-shell">
    <div class="brand-panel">
      <div class="glow" />
      <div class="brand-content">
        <span class="brand-mark">M</span>
        <h1>Musicaven</h1>
        <p>Stream what moves you. Build playlists, share them with friends, and keep discovering.</p>
      </div>
    </div>
    <div class="form-panel">
      <slot />
    </div>
  </div>
</template>

<style scoped>
.auth-shell {
  min-height: 100svh;
  display: grid;
  grid-template-columns: 1fr 1fr;
}

.brand-panel {
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg-elevated);
  border-right: 1px solid var(--border);
}

.glow {
  position: absolute;
  inset: 0;
  background: var(--gradient-glow);
}

.brand-content {
  position: relative;
  max-width: 380px;
  padding: 2rem;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.brand-mark {
  width: 56px;
  height: 56px;
  display: grid;
  place-items: center;
  border-radius: var(--radius-md);
  background: var(--gradient-brand);
  color: #0a0710;
  font-family: var(--heading);
  font-weight: 800;
  font-size: 1.5rem;
  box-shadow: var(--shadow-glow);
}

.brand-content h1 {
  font-size: 2rem;
}

.form-panel {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
}

@media (max-width: 860px) {
  .auth-shell {
    grid-template-columns: 1fr;
  }
  .brand-panel {
    display: none;
  }
  .form-panel {
    padding: 1.25rem;
  }
}
</style>
