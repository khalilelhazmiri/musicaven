import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import SearchView from '../views/SearchView.vue'
import LibraryView from '../views/LibraryView.vue'
import PlaylistDetailView from '../views/PlaylistDetailView.vue'
import SharedPlaylistView from '../views/SharedPlaylistView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView, meta: { layout: 'app' } },
    { path: '/search', name: 'search', component: SearchView, meta: { layout: 'app' } },
    {
      path: '/library',
      name: 'library',
      component: LibraryView,
      meta: { layout: 'app', requiresAuth: true },
    },
    {
      path: '/library/playlists/:id',
      name: 'playlist-detail',
      component: PlaylistDetailView,
      meta: { layout: 'app', requiresAuth: true },
      props: (route) => ({ id: Number(route.params.id) }),
    },
    {
      path: '/share/:token',
      name: 'shared-playlist',
      component: SharedPlaylistView,
      meta: { layout: 'app' },
      props: true,
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: { layout: 'auth', guestOnly: true },
    },
    {
      path: '/register',
      name: 'register',
      component: RegisterView,
      meta: { layout: 'auth', guestOnly: true },
    },
  ],
})

router.beforeEach((to) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return { name: 'login' }
  }

  if (to.meta.guestOnly && authStore.isAuthenticated) {
    return { name: 'home' }
  }

  return true
})

export default router
