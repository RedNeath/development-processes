<script>
import {AtSymbolIcon, GlobeAltIcon, PhoneIcon} from "@heroicons/vue/16/solid/index.js";
import Profile from "@/classes/Profile.js";

const emptyProfile = new Profile("", null, "", "", "", null, "", null, false);

export default {
  components: {AtSymbolIcon, PhoneIcon, GlobeAltIcon},

  emits: ['toggle-edition-mode', 'update-profile'],

  props: {
    profile: {
      type: Profile,
      required: true
    }
  },

  data() {
    return {
      editableProfile: emptyProfile,
      highlightField: {
        names: false,
      }
    };
  },

  methods: {
    cloneProfile() {
      this.editableProfile = new Profile(
        this.profile.names,
        this.profile.position,
        this.profile.email,
        this.profile.phoneNumber,
        this.profile.profilePictureUri,
        this.profile.websiteUri,
        this.profile.biography,
        this.profile.links,
        this.profile.isThirdPartyProfile
      );
    },

    quitEditionMode() {
      this.$emit('toggle-edition-mode', false);
    },

    updateProfile() {
      if (this.editableProfile.names.trim() === "") {
        this.highlightField.names = true;
        document.getElementById("names").focus();
        return;
      }

      this.highlightField.names = false;
      this.$emit('update-profile', this.editableProfile);
      this.quitEditionMode();
    }
  },

  mounted() {
    this.cloneProfile();
  }
}
</script>

<template>
  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700">
      <h1 class="text-lg sm:text-xl md:text-2xl text-gray-900 font-semibold antialiased dark:text-white">
        {{ $t('profile.edition.title') }}
      </h1>
    </div>

    <!-- Formulaire -->
    <div class="p-6 sm:p-8">
      <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
        <div class="sm:col-span-4">
          <label for="names" class="block text-sm/6 font-medium text-gray-900 dark:text-white">{{
              $t('profile.edition.form.names')
            }}</label>
          <input type="text" id="names" v-model="editableProfile.names" disabled
                 :class="{
                   'mt-2 text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:outline-2 focus:-outline-offset-2 dark:text-white dark:bg-gray-700 dark:border-gray-600 dark:focus:bg-gray-800': true,
                   'focus:border-blue-600 focus:outline-blue-600 focus:ring-blue-500/25 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90': !highlightField.names,
                   'focus:border-red-600 focus:outline-red-600 focus:ring-red-500/25 dark:focus:border-red-600/90 dark:focus:outline-red-600/90': highlightField.names
                 }"
          >
        </div>

        <div class="sm:col-span-2">
          <label for="phoneNumber" class="block text-sm/6 font-medium text-gray-900 dark:text-white">
            {{ $t('profile.edition.form.phoneNumber') }}
          </label>
          <input type="text" id="phoneNumber" v-model="editableProfile.phoneNumber"
                 class="mt-2 text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-700 dark:border-gray-600 dark:focus:bg-gray-800 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90"
          >
        </div>

        <div class="sm:col-span-4">
          <label for="profilePictureUri" class="block text-sm/6 font-medium text-gray-900 dark:text-white">
            {{ $t('profile.edition.form.profilePictureUri') }}
          </label>
          <input type="text" id="profilePictureUri" v-model="editableProfile.profilePictureUri"
                 class="mt-2 text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-700 dark:border-gray-600 dark:focus:bg-gray-800 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90"
          >
        </div>

        <div class="col-span-full">
          <label for="biography" class="block text-sm/6 font-medium text-gray-900 dark:text-white">
            {{ $t('profile.edition.form.biography') }}
          </label>
          <textarea id="biography" rows="3" v-model="editableProfile.biography"
                    class="mt-2 text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-700 dark:border-gray-600 dark:focus:bg-gray-800 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90"></textarea>
          <p class="mt-2 text-sm/6 text-gray-600 dark:text-gray-400">{{ $t('profile.edition.form.biographyHint') }}</p>
        </div>
      </div>
    </div>

    <div class="flex justify-end gap-3 p-6 border-t border-gray-100 dark:border-gray-700">
      <button
        @click="quitEditionMode"
        class="inline-flex items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-gray-800 bg-gray-100 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-gray-200 dark:text-white dark:bg-gray-700 dark:hover:bg-gray-600/90"
      >
        {{ $t('profile.edition.form.actions.cancel') }}
      </button>
      <button
        @click="updateProfile"
        class="inline-flex items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
      >
        {{ $t('profile.edition.form.actions.save') }}
      </button>
    </div>
  </div>
</template>
