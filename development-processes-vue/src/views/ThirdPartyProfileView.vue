<script>
import ProfileConsultation from "@/components/ProfileConsultation.vue";
import {getProfile} from "@/services/UsersService.js";

export default {
  components: {ProfileConsultation},

  data() {
    return {
      profile: null,
    }
  },

  mounted() {
    getProfile(this.$route.params.user)
      .then(pfl => this.profile = pfl);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="profile" class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-3 sm:pt-12 sm:pb-4">
      <ProfileConsultation :profile="profile"/>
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
