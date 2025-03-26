import { createRouter, createWebHistory } from 'vue-router';
import { isConnected } from '@/services/GoogleAuthenticationService';
import ModuleView from '../components/ModuleView.vue';


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => {
        if (isConnected()) {
          return import('@/views/HomeView.vue');
        } else {
          return import('@/views/HeroView.vue');
        }
      }
    },
    {
      path: '/sign-in-with-google',
      name: 'signInWithGoogle',
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('@/views/SignInWithGoogleView.vue'),
    },
    {
      path: '/moduleView',
      name: 'ModuleView',
      component: ModuleView,
    },
  ],
});

export default router;
