import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import SearchView from '../views/SearchView.vue'
import LibraryView from '../views/LibraryView.vue'
import PlaylistDetailView from '../views/PlaylistDetailView.vue'
import SharedPlaylistView from '../views/SharedPlaylistView.vue'
import ArtistDetailView from '../views/ArtistDetailView.vue'
import AlbumDetailView from '../views/AlbumDetailView.vue'
import LikedSongsView from '../views/LikedSongsView.vue'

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
      path: '/library/liked',
      name: 'liked-songs',
      component: LikedSongsView,
      meta: { layout: 'app', requiresAuth: true },
    },
    {
      path: '/share/:token',
      name: 'shared-playlist',
      component: SharedPlaylistView,
      meta: { layout: 'app' },
      props: true,
    },
    {
      path: '/artists/:id',
      name: 'artist-detail',
      component: ArtistDetailView,
      meta: { layout: 'app' },
      props: (route) => ({ id: Number(route.params.id) }),
    },
    {
      path: '/albums/:id',
      name: 'album-detail',
      component: AlbumDetailView,
      meta: { layout: 'app' },
      props: (route) => ({ id: Number(route.params.id) }),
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
