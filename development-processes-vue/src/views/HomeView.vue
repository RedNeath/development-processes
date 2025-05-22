<script>
import {
  listSubscribedProgrammes,
  listUnsubscribedProgrammes,
  subscribeToProgramme,
  unsubscribeFromProgramme
} from '@/services/ProgrammesService';
import ProgrammeSubscriptionField from '@/components/ProgrammeSubscriptionField.vue';
import ProgrammeTable from '@/components/ProgrammeTable.vue';
import UnsubscribedProgrammeTable from "@/components/UnsubscribedProgrammeTable.vue";

export default {
  components: {
    UnsubscribedProgrammeTable,
    ProgrammeSubscriptionField,
    ProgrammeTable,
  },

  data() {
    return {
      subscribedProgrammes: [], // ne pas initialiser à null !
      unsubscribedProgrammes: [], // ne pas initialiser à null !
      loadingSubscribed: true,
      loadingUnsubscribed: true,
    };
  },

  methods: {
    /**
     * @param {string} programmeName
     */
    subscribeToProgramme(programmeName) {
      subscribeToProgramme(programmeName)
        .then(() => {
          this.subscribedProgrammes.push({name: programmeName})
          this.unsubscribedProgrammes = this.unsubscribedProgrammes.filter(p => p.name !== programmeName);
        });
    },

    /**
     * @param {string} programmeName
     */
    unsubscribeFromProgramme(programmeName) {
      unsubscribeFromProgramme(programmeName)
        .then(() => {
          this.unsubscribedProgrammes.push({name: programmeName})
          this.subscribedProgrammes = this.subscribedProgrammes.filter(p => p.name !== programmeName);
        });
    },
  },

  mounted() {
    listSubscribedProgrammes()
      .then(pgs => {
        this.subscribedProgrammes = pgs;
        this.loadingSubscribed = false;
      });

    listUnsubscribedProgrammes()
      .then(pgs => {
        this.unsubscribedProgrammes = pgs;
        this.loadingUnsubscribed = false;
      });
  }
};
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <!-- Contenu principal -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
          {{ $t('home.yourProgrammes') }}
        </h2>

        <div id="actions">
          <ProgrammeSubscriptionField class="w-full mb-4" @try-subscribe="pgrm => subscribeToProgramme(pgrm)"/>

          <div v-if="subscribedProgrammes.length > 0 || loadingSubscribed">
            <ProgrammeTable
              :loading="loadingSubscribed"
              :programmes="subscribedProgrammes"
              @unsubscribe="pgrm => unsubscribeFromProgramme(pgrm.name)"
            />
          </div>

          <div v-else class="text-center py-8">
            <div class="mx-auto h-12 w-12 text-gray-400">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
              {{ $t('home.noProgrammes') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              {{ $t('home.startBySubscribing') }}
            </p>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 mt-6 sm:mt-10">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
          {{ $t('home.organisationProgrammes') }}
        </h2>

        <div v-if="unsubscribedProgrammes.length > 0 || loadingUnsubscribed">
          <UnsubscribedProgrammeTable
            :loading="loadingUnsubscribed"
            :programmes="unsubscribedProgrammes"
            @subscribe="pgrm => subscribeToProgramme(pgrm.name)"
          />
        </div>

        <div v-else class="text-center py-8">
          <div class="mx-auto h-12 w-12 text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
            {{ $t('home.noUnsubscribedProgrammes') }}
          </h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ $t('home.waitForNewProgrammes') }}
          </p>
        </div>
      </div>
    </div>
  </main>
</template>
