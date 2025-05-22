<script>
import ProfileConsultation from "@/components/ProfileConsultation.vue";
import ProfileEdition from "@/components/ProfileEdition.vue";
import {getMyProfile, updateMyProfile} from "@/services/UsersService.js";

export default {
  components: {ProfileEdition, ProfileConsultation},

  data() {
    return {
      profile: null,
      isEditing: false,
    }
  },

  methods: {
    toggleEditionMode(isEditing) {
      this.isEditing = isEditing;
    },

    async updateProfile(profile) {
      updateMyProfile(profile)
          .then(() => {
            this.profile = profile;
            this.isEditing = false;
          });
    }
  },

  mounted() {
    getMyProfile()
        .then(pfl => this.profile = pfl);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="profile">
      <div class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-3 sm:pt-12 sm:pb-4">
        <ProfileConsultation :profile="profile" @toggle-edition-mode="toggleEditionMode" :is-editing="isEditing"/>
      </div>

      <div v-if="isEditing"
           class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-3 sm:pt-6 sm:pb-4">
        <ProfileEdition :profile="profile" @toggle-edition-mode="toggleEditionMode" @update-profile="updateProfile"/>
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
