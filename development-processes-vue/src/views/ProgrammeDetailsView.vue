<script>
import {getProgrammeDetails} from "@/services/ProgrammesService.js";
import ModuleTable from "@/components/ModuleTable.vue";

export default {
  components: {
    ModuleTable,
  },

  data() {
    return {
      programme: null,
    }
  },

  beforeCreate() {
    getProgrammeDetails(this.$route.params.programmeName)
      .then(pgm => this.programme = pgm);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="programme" class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <!-- En-tête du programme avec image -->
        <div class="p-5 sm:p-6 border-b border-gray-100 dark:border-gray-700">
          <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div class="flex-shrink-0 p-1 bg-gray-100 dark:bg-gray-700 rounded-lg">
              <img
                src="@/assets/patoune_projekt_128.png"
                class="size-12 sm:size-16 object-contain"
                alt="Organisation logo"
              />
            </div>

            <div>
              <h1 class="text-2xl sm:text-3xl md:text-4xl text-gray-900 font-semibold antialiased dark:text-white">
                {{ programme.name }}
              </h1>
              <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                {{ $t('programmes.personInCharge') }}
                <RouterLink
                  :to="{ name: 'thirdPartyProfile', params: { user: programme.personInCharge }}"
                  class="text-blue-600 dark:text-blue-400 text-sm hover:underline"
                >
                  {{ programme.personInCharge }}
                </RouterLink>
              </p>
            </div>
          </div>
        </div>

        <!-- Liste des modules -->
        <div class="p-5 sm:p-6">
          <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
            {{ $t('programmes.modules.title') }}
          </h2>
          <ModuleTable :modules="programme.modules"/>
        </div>
      </div>
    </div>

    <!-- État de chargement -->
    <div v-else class="container mx-auto px-4 py-16 flex justify-center">
      <div class="animate-pulse flex flex-col items-center">
        <div class="h-16 w-16 bg-gray-200 dark:bg-gray-700 rounded-lg mb-4"></div>
        <div class="h-8 w-48 bg-gray-200 dark:bg-gray-700 rounded mb-4"></div>
        <div class="h-4 w-64 bg-gray-200 dark:bg-gray-700 rounded"></div>
      </div>
    </div>
  </main>
</template>
