import {createRouter, createWebHistory} from 'vue-router';
import {isConnected} from '@/services/GoogleAuthenticationService';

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
      path: '/programmes/:programmeName',
      name: 'programmeDetails',
      component: () => import('@/views/ProgrammeDetailsView.vue'),
    },
    {
      path: '/modules/:moduleName',
      name: 'moduleDetails',
      component: () => import('@/views/ModuleDetailsView.vue'),
    },
    {
      path: '/exercises/:exerciseName',
      name: 'exerciseDetails',
      component: () => import('@/views/ExerciseDetailsView.vue'),
    },
    {
      path: '/my-trophies',
      name: 'myTrophies',
      component: () => import('@/views/TrophiesView.vue'),
    },
    {
      path: '/my-profile',
      name: 'myProfile',
      component: () => import('@/views/MyProfileView.vue'),
    },
    {
      path: '/profile/:user',
      name: 'thirdPartyProfile',
      component: () => import('@/views/ThirdPartyProfileView.vue'),
    }
  ],
});

export default router;
