<script>
import {getModuleDetails} from "@/services/ModulesService.js";
import ExerciseTable from "@/components/ExerciseTable.vue";

export default {
  components: {
    ExerciseTable,
  },

  data() {
    return {
      module: null,
    }
  },

  beforeCreate() {
    getModuleDetails(this.$route.params.moduleName)
        .then(mdl => this.module = mdl);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-100 dark:bg-gray-950">
    <div class="px-24 py-16">
      <div class="flex mb-4">
        <img :src="module.image" class="size-16" alt="module_image"/>
        <h1 class="text-4xl text-gray-900 py-4 antialiased dark:text-white font-light">{{ module.name }}</h1>
      </div>
      <ExerciseTable v-if="module !== null" :exercises="module.exercises"/>
    </div>
  </main>
</template>
