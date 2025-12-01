import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      redirect: '/login'
    },
    {
      path: '/login',
      name: 'Login',
      component: () => import('@/views/Login.vue'),
      meta: { requiresGuest: true }
    },
    {
      path: '/dashboard',
      name: 'Dashboard',
      component: () => import('@/views/Dashboard.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/buat-tiket',
      name: 'BuatTiket',
      component: () => import('@/views/BuatTiket.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/daftar-tiket',
      name: 'DaftarTiket',
      component: () => import('@/views/DaftarTiket.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/scan',
      name: 'Scan',
      component: () => import('@/views/Scan.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/laporan',
      name: 'Laporan',
      component: () => import('@/views/Laporan.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'petugas'] }
    },
    {
      path: '/log-scan',
      name: 'LogScan',
      component: () => import('@/views/LogScan.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/profile',
      name: 'Profile',
      component: () => import('@/views/Profile.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/manual-test',
      name: 'ManualTest',
      component: () => import('@/views/ManualTest.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/tiket/:id/print',
      name: 'TiketPrint',
      component: () => import('@/views/TiketPrint.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/tiket/:id',
      name: 'TiketDetail',
      component: () => import('@/views/TiketPrint.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('@/views/NotFound.vue')
    }
  ]
})

// Navigation guard
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()

  // If the user is required to be logged out
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/dashboard')
    return
  }

  // If the user is required to be logged in
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
    return
  }

  // Check roles if specified
  if (to.meta.roles && authStore.user && !to.meta.roles.includes(authStore.user.role)) {
    // User doesn't have required role, redirect to dashboard or show unauthorized page
    next('/dashboard')
    return
  }

  // Check if user data exists, if not try to fetch it
  if (to.meta.requiresAuth && !authStore.user) {
    console.log('User data missing, attempting to fetch...')
    try {
      await authStore.fetchUser()
      console.log('User fetched successfully')
    } catch (error) {
      console.error('Fetch user failed:', error)
      // If fetching user fails, redirect to login
      authStore.logout()
      next('/login')
      return
    }
  }

  next()
})

export default router