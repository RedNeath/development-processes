<script>
import {Dialog as TDialog, DialogPanel} from '@headlessui/vue';
import {Bars3Icon, XMarkIcon} from '@heroicons/vue/24/outline';
import {getGoogleAuthenticationUrl, isConnected} from '@/services/GoogleAuthenticationService';
import Router from '@/router/index.js';

export default {
  components: {
    TDialog,
    DialogPanel,
    Bars3Icon,
    XMarkIcon,
  },

  data() {
    return {
      mobileMenuOpen: false,
      navigation: [
        //{ name: 'Product', href: '#' },
      ],
    }
  },

  methods: {
    async connectToGoogle() {
      let auth = await getGoogleAuthenticationUrl();
      window.location.href = auth.authenticationUrl;
    },
  },

  beforeCreate() {
    if (isConnected()) {
      // On garde la redirection ici car la page hero est celle par défaut
      // si la page choisie n'existe pas, et qu'on ne veut plus l'afficher
      // à partir du moment où l'utilisateur est connecté.
      //
      // N.B. Ici utiliser replace au lieu de push est important, car push
      // ajoute la route à la pile d'historique, alors que replace remplace.
      Router.replace({name: "home"});
    }
  }
}
</script>

<template>
  <main class="min-h-screen">
    <div class="bg-white">
      <header class="absolute inset-x-0 top-0 z-50">
        <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
          <div class="flex lg:flex-1">
            <a href="/" class="-m-1.5 p-1.5">
              <span class="sr-only">Patoune projekt</span>
              <img class="h-8 w-auto" src="../assets/patoune_projekt_128.png" alt=""/>
            </a>
          </div>
          <div class="flex lg:hidden">
            <button type="button"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700 cursor-pointer"
                    @click="mobileMenuOpen = true">
              <span class="sr-only">Open main menu</span>
              <Bars3Icon class="size-6" aria-hidden="true"/>
            </button>
          </div>
          <div class="hidden lg:flex lg:gap-x-12">
            <a v-for="item in navigation" :key="item.name" :href="item.href"
               class="text-sm/6 font-semibold text-gray-900">{{ item.name }}</a>
          </div>
          <div class="hidden lg:flex lg:flex-1 lg:justify-end">
            <button class="text-sm/6 font-semibold text-gray-900 cursor-pointer" @click="connectToGoogle">
              {{ $t('authentication.connectToGoogle') }} <span aria-hidden="true">&rarr;</span></button>
          </div>
        </nav>
        <TDialog class="lg:hidden" @close="mobileMenuOpen = false" :open="mobileMenuOpen">
          <div class="fixed inset-0 z-50"/>
          <DialogPanel
            class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
            <div class="flex items-center justify-between">
              <a href="#" class="-m-1.5 p-1.5">
                <span class="sr-only">Patoune projekt</span>
                <img class="h-8 w-auto" src="../assets/patoune_projekt_128.png" alt=""/>
              </a>
              <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700" @click="mobileMenuOpen = false">
                <span class="sr-only">Close menu</span>
                <XMarkIcon class="size-6" aria-hidden="true"/>
              </button>
            </div>
            <div class="mt-6 flow-root">
              <div class="-my-6 divide-y divide-gray-500/10">
                <div class="space-y-2 py-6">
                  <a v-for="item in navigation" :key="item.name" :href="item.href"
                     class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">{{
                      item.name
                    }}</a>
                </div>
                <div class="py-6">
                  <button
                    class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-gray-900 hover:bg-gray-50"
                    @click="connectToGoogle">{{ $t('authentication.connectToGoogle') }}
                  </button>
                </div>
              </div>
            </div>
          </DialogPanel>
        </TDialog>
      </header>

      <div class="relative isolate px-6 pt-14 lg:px-8">
        <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80"
             aria-hidden="true">
          <div
            class="relative left-[calc(50%-11rem)] aspect-1155/678 w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"
            style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"/>
        </div>
        <div class="mx-auto max-w-2xl py-32 sm:py-48 lg:py-56">
          <div class="text-center">
            <h1 class="text-5xl font-semibold tracking-tight text-balance text-gray-900 sm:text-7xl">{{
                $t('hero.title')
              }}</h1>
            <p class="mt-8 text-lg font-medium text-pretty text-gray-500 sm:text-xl/8">{{ $t('hero.subtitle') }}</p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
              <button
                class="flex items-center cursor-pointer rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                @click="connectToGoogle">
                <img src="../assets/google_128.png" class="size-4 mr-2" alt="google_logo"/>
                <span>{{ $t('authentication.startWithGoogle') }}</span>
              </button>
            </div>
          </div>
        </div>
        <div
          class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]"
          aria-hidden="true">
          <div
            class="relative left-[calc(50%+3rem)] aspect-1155/678 w-[36.125rem] -translate-x-1/2 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%+36rem)] sm:w-[72.1875rem]"
            style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"/>
        </div>
      </div>
    </div>
  </main>
</template>
