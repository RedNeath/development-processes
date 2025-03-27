<script>
import {
  getGoogleAuthenticationUrl,
  getRefreshGoogleAccessToken,
  isConnected,
} from '@/services/GoogleAuthenticationService.js';
import {listSubscribedProgrammes, subscribeToProgramme, unsubscribeFromProgramme} from '@/services/ProgrammesService';
import ProgrammeSubscriptionField from '@/components/ProgrammeSubscriptionField.vue';
import ProgrammeTable from '@/components/ProgrammeTable.vue';

export default {
  components: {
    ProgrammeSubscriptionField,
    ProgrammeTable,
  },

  data() {
    return {
      accessToken: localStorage.getItem('access_token'),
      subscribedProgrammes: [], // ne pas initialiser à null !
    };
  },

  computed: {
    connected: () => isConnected(),
  },

  methods: {
    subscribeToProgramme,
    unsubscribeFromProgramme,

    async connectToGoogle() {
      let auth = await getGoogleAuthenticationUrl();
      window.location.href = auth.authenticationUrl;
    },

    async refreshToken() {
      let accessToken = await getRefreshGoogleAccessToken();
      localStorage.setItem('access_token', JSON.stringify(accessToken));
      this.accessToken = localStorage.getItem('access_token');
    },
  },

  mounted() {
    listSubscribedProgrammes()
      .then(pgs => this.subscribedProgrammes = pgs);
  }
};
</script>

<template>
  <main class="min-h-screen bg-gray-100 dark:bg-gray-950">
    <div class="flex flex-col items-center justify-center h-screen">
      <button
        v-if="!connected"
        @click="connectToGoogle"
        class="flex items-center text-gray-900 bg-white border-1 border-gray-200 transition duration-100 ease-in-out rounded-lg my-2 px-4 py-2 cursor-pointer antialiased shadow-2xs hover:bg-gray-50 dark:text-white dark:bg-gray-900 dark:border-gray-700 dark:hover:bg-gray-800 focus:ring-4 focus:ring-blue-500/25"
      >
        <img src="../assets/google_128.png" class="size-4 mr-2" alt="google_logo"/>
        <span>{{ $t('authentication.connectToGoogle') }}</span>
      </button>
      <button
        v-else
        @click="refreshToken"
        class="flex items-center text-gray-900 bg-white border-1 border-gray-200 transition duration-100 ease-in-out rounded-lg my-2 px-4 py-2 cursor-pointer antialiased shadow-2xs hover:bg-gray-50 dark:text-white dark:bg-gray-900 dark:border-gray-700 dark:hover:bg-gray-800 focus:ring-4 focus:ring-blue-500/25"
      >
        {{ $t('authentication.refreshToken') }}
      </button>

      <p class="text-sm text-center text-gray-900 py-2 antialiased font-mono dark:text-white">
        Access token :
        {{ accessToken ? JSON.parse(accessToken).accessToken : 'null' }}
      </p>
      <p class="text-sm text-center text-gray-900 py-2 antialiased font-mono dark:text-white">
        Expiry date :
        {{
          accessToken
            ? new Date(JSON.parse(accessToken).expiryDate * 1000).toLocaleString()
            : 'null'
        }}
      </p>

      <div v-if="connected" id="actions">
        <ProgrammeSubscriptionField @try-subscribe="pgrm => subscribeToProgramme(pgrm)"/>
        <ProgrammeTable :programmes="subscribedProgrammes" @unsubscribe="pgrm => unsubscribeFromProgramme(pgrm.name)"/>
      </div>
    </div>
  </main>
</template>
