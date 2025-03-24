<script>
import { getGoogleAccessToken } from '@/services/GoogleAuthenticationService.js';
import Router from '@/router/index.js';

export default {
  beforeCreate() {
    let code = new URLSearchParams(window.location.search).get('code');

    getGoogleAccessToken(code).then((tkn) => {
      localStorage.setItem('access_token', JSON.stringify(tkn));
      Router.push({ name: 'home' });
    });
  },
};
</script>

<template>
  <main class="min-h-screen bg-gray-100 dark:bg-gray-950">
    <div class="flex flex-col items-center justify-center h-screen">
      <h1 class="text-4xl text-gray-900 py-4 antialiased dark:text-white font-light">
        {{ $t('authentication.redirection.title') }}
      </h1>

      <p class="text-gray-700 py-4 antialiased dark:text-gray-300">
        {{ $t('authentication.redirection.subtitle') }}
      </p>
    </div>
  </main>
</template>
