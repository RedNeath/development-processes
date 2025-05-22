<script setup>
import {onMounted, ref} from "vue";
import {RouterView} from 'vue-router';
import {isConnected} from "@/services/GoogleAuthenticationService.js";
import {MoonIcon, SunIcon, TrophyIcon, UserIcon} from "@heroicons/vue/24/outline/index.js";
import {TrophyIcon as FilledTrophyIcon, UserIcon as FilledUserIcon} from "@heroicons/vue/24/solid/index.js";

const darkMode = ref(false);
const hoveringTrophies = ref(false);
const hoveringProfile = ref(false);

const toggleDarkMode = () => {
  darkMode.value = !darkMode.value;
  document.documentElement.classList.toggle('dark');
  localStorage.setItem('darkMode', darkMode.value ? 'dark' : 'light');
};

onMounted(() => {
  const savedTheme = localStorage.getItem('darkMode');
  darkMode.value = savedTheme === 'dark' ||
    (savedTheme === null && window.matchMedia('(prefers-color-scheme: dark)').matches);

  if (darkMode.value) {
    document.documentElement.classList.add('dark');
  }
})

</script>

<template>
  <header v-if="isConnected()" class="bg-white dark:bg-gray-800 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <div class="flex flex-col sm:flex-row justify-between items-center">
        <RouterLink :to="{ name: 'home' }" class="flex items-center space-x-4 mb-4 sm:mb-0">
          <div class="flex-shrink-0">
            <img src="@/assets/patoune_projekt_128.png" alt="Logo" class="h-10 w-auto"/>
          </div>
          <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            Patoune projekt
          </h1>
        </RouterLink>

        <div class="flex gap-2 items-center">
          <RouterLink :to="{ name: 'myTrophies' }"
                      @mouseover="hoveringTrophies = true"
                      @mouseleave="hoveringTrophies = false"
                      class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <TrophyIcon v-if="!hoveringTrophies" class="size-5 text-gray-900 dark:text-white"/>
            <FilledTrophyIcon v-if="hoveringTrophies" class="size-5 text-amber-500 dark:text-amber-400"/>
          </RouterLink>
          <RouterLink :to="{ name: 'myProfile' }"
                      @mouseover="hoveringProfile = true"
                      @mouseleave="hoveringProfile = false"
                      class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <UserIcon v-if="!hoveringProfile" class="size-5 text-gray-900 dark:text-white"/>
            <FilledUserIcon v-if="hoveringProfile" class="size-5 text-red-300"/>
          </RouterLink>
        </div>
        <!-- Switch thème clair/sombre -->
        <button v-if="false"
                @click="toggleDarkMode"
                class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <SunIcon v-if="darkMode" class="h-5 w-5 text-yellow-500"/>
          <MoonIcon v-else class="h-5 w-5 text-gray-700"/>
        </button>
      </div>
    </div>
  </header>
  <RouterView class="transition duration-100 ease-in-out"/>
</template>
