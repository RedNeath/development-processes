<script>
import TrophiesTable from "@/components/TrophiesTable.vue";
import {getTrophies} from "@/services/TrophiesService.js";

export default {
  components: {TrophiesTable},
  data() {
    return {
      trophies: null,
    };
  },

  mounted() {
    getTrophies()
      .then(tps => this.trophies = tps);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="trophies" class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-3 sm:pt-12 sm:pb-4">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700">
          <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
            <div class="flex items-center mt-2">
              <h1 class="text-2xl sm:text-3xl md:text-4xl text-gray-900 font-semibold antialiased dark:text-white">
                {{ $t('trophies.title') }}
              </h1>
            </div>
          </div>
        </div>

        <!-- Corps du contenu -->
        <div class="p-6 sm:p-8">
          <TrophiesTable :trophies="trophies" />
        </div>
      </div>
    </div>

    <!-- État de chargement -->
    <div v-else class="container mx-auto px-4 py-16 flex justify-center">
      <div class="animate-pulse flex flex-col items-center">
        <div class="h-8 w-48 bg-gray-200 dark:bg-gray-700 rounded mb-4"></div>
        <div class="h-4 w-64 bg-gray-200 dark:bg-gray-700 rounded mb-2.5"></div>
        <div class="h-4 w-56 bg-gray-200 dark:bg-gray-700 rounded"></div>
      </div>
    </div>
  </main>
</template>
