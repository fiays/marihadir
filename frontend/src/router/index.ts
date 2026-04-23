import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      redirect: '/dashboard',
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/Auth/Login.vue'),
      meta: { guest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/Auth/Register.vue'),
      meta: { guest: true },
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/Dashboard/Index.vue'),
      meta: { auth: true },
    },
    {
      path: '/dashboard/create',
      name: 'create-invitation',
      component: () => import('../views/Dashboard/FormInvitation.vue'),
      meta: { auth: true },
    },
    {
      path: '/dashboard/edit/:slug',
      name: 'edit-invitation',
      component: () => import('../views/Dashboard/FormInvitation.vue'),
      meta: { auth: true },
    },
    {
      path: '/invitation/:slug',
      name: 'public-invitation',
      component: () => import('../views/PublicGuest/InvitationView.vue'),
    },
  ],
});

router.beforeEach(async (to, _from, next) => {
  const auth = useAuthStore();
  
  if (auth.token && !auth.user) {
    await auth.fetchUser();
  }

  if (to.meta.auth && !auth.isAuthenticated) {
    next('/login');
  } else if (to.meta.guest && auth.isAuthenticated) {
    next('/dashboard');
  } else {
    next();
  }
});

export default router;
