<script>
import {AtSymbolIcon, GlobeAltIcon, PhoneIcon} from "@heroicons/vue/16/solid/index.js";
import Profile from "@/classes/Profile.js";

export default {
  components: {AtSymbolIcon, PhoneIcon, GlobeAltIcon},

  emits: ['toggle-edition-mode'],

  props: {
    profile: {
      type: Profile,
      required: true
    },
    isEditing: {
      type: Boolean,
      required: false,
      default: false
    }
  },

  methods: {
    toggleEditionMode(isEditing) {
      this.$emit('toggle-edition-mode', isEditing);
    }
  },
}
</script>

<template>
  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700">
      <div class="flex justify-between">
        <div class="flex flex-col sm:justify-between gap-4 w-full">
          <div class="flex items-center mt-2">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
              <div class="flex-shrink-0 bg-gray-100 dark:bg-gray-700 rounded-lg">
                <img
                    :src="profile.profilePictureUri"
                    class="size-12 sm:size-18 object-contain rounded-lg"
                    alt="Profile picture"
                />
              </div>

              <div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl text-gray-900 font-semibold antialiased dark:text-white">
                  {{ profile.names }}
                </h1>
              </div>
            </div>
          </div>
          <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 text-sm text-gray-900 dark:text-white font-medium">
            <p v-if="profile.position" class="text-gray-500 dark:text-gray-400">{{ profile.position }}</p>
            <div class="flex gap-1 items-end">
              <AtSymbolIcon class="size-4"/>
              <a :href="'mailto:' + profile.email" class="text-blue-600 dark:text-blue-400">
                <{{ profile.email }}>
              </a>
            </div>
            <div class="flex gap-1 items-center">
              <PhoneIcon class="size-4"/>
              <p>
                {{ profile.phoneNumber }}
              </p>
            </div>
          </div>
          <div class="sm:hidden w-full">
            <button v-if="!profile.isThirdPartyProfile && !isEditing" @click="toggleEditionMode(true)"
                    class="inline-flex w-full items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
            >
              {{ $t('profile.actions.edit') }}
            </button>
            <div v-if="profile.websiteUri" class="flex justify-center items-center gap-1 mt-2">
              <GlobeAltIcon class="size-4 text-gray-900 dark:text-white"/>
              <a :href="profile.websiteUri" class="text-blue-600 dark:text-blue-400 text-sm hover:underline">
                {{ $t('profile.actions.checkWebsite') }}
              </a>
            </div>
            <div v-if="profile.links" class="gap-1 justify-center text-xs mt-2 text-gray-900 dark:text-white">
              <span v-for="(link, index) in profile.links" :key="link.name">
                <a :href="link.uri" class="text-blue-600 dark:text-blue-400 hover:underline">{{ link.name }}</a>
                <span v-if="index !== profile.links.length - 1"> • </span>
              </span>
            </div>
          </div>
        </div>

        <div class="hidden sm:block max-w-[calc(15rem)]">
          <button v-if="!profile.isThirdPartyProfile && !isEditing" @click="toggleEditionMode(true)"
                  class="inline-flex w-full items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90 whitespace-nowrap"
          >
            {{ $t('profile.actions.edit') }}
          </button>
          <div v-if="profile.websiteUri" class="flex justify-center items-center gap-1 mt-2">
            <GlobeAltIcon class="size-4 text-gray-900 dark:text-white"/>
            <a :href="profile.websiteUri" class="text-blue-600 dark:text-blue-400 text-sm hover:underline">
              {{ $t('profile.actions.checkWebsite') }}
            </a>
          </div>
          <div v-if="profile.links" class="gap-1 justify-center text-xs mt-2 text-gray-900 dark:text-white">
              <span v-for="(link, index) in profile.links" :key="link.name">
                <a :href="link.uri" class="text-blue-600 dark:text-blue-400 hover:underline">{{ link.name }}</a>
                <span v-if="index !== profile.links.length - 1"> • </span>
              </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Biographie -->
    <div class="p-6 sm:p-8">
      <p class="text-gray-900 dark:text-white">{{ profile.biography }}</p>
    </div>
  </div>
</template>
