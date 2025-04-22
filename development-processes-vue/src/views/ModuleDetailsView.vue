<script>
import {getModuleDetails} from "@/services/ModulesService.js";
import ExerciseTable from "@/components/ExerciseTable.vue";
import Sort from "@/classes/utils/Sort.js";

export default {
  components: {
    ExerciseTable,
  },

  data() {
    return {
      module: null,
      filteredExercises: [],
      sort: new Sort("progressState", -1),
      progressState: "all",
      openingState: "all",
    }
  },

  methods: {
    filter() {
      this.filteredExercises = this.module.exercises;

      this.applyProgressStateFilter();
      this.applyOpeningStateFilter();
    },

    applyProgressStateFilter() {
      if (this.progressState === "all") {
        return;
      }

      let soughtExerciseProgressRate = "";
      switch (this.progressState) {
        case "yetToBeDone":
          soughtExerciseProgressRate = "Yet to be done";
          break;
        case "inProgress":
          soughtExerciseProgressRate = "In progress";
          break;
        case "completed":
          soughtExerciseProgressRate = "Completed";
          break;
      }

      this.filteredExercises = this.filteredExercises.filter(exc => exc.progressState === soughtExerciseProgressRate);
    },

    applyOpeningStateFilter() {
      if (this.openingState === "all") {
        return;
      }

      this.filteredExercises = this.filteredExercises.filter(exc => {
        let shouldBeKept = false;

        shouldBeKept = (shouldBeKept || (this.openingState === "yetToBeOpened" && new Date().getTime() < (exc.theoreticalStartDate * 1000)));
        shouldBeKept = (shouldBeKept || (this.openingState === "opened" && (new Date().getTime() >= (exc.theoreticalStartDate * 1000) && new Date().getTime() < (exc.theoreticalEndDate * 1000))));
        shouldBeKept = (shouldBeKept || (this.openingState === "closed" && (new Date().getTime() >= (exc.theoreticalEndDate * 1000))));

        return shouldBeKept;
      });
    },

    /**
     * @param {Sort} sort
     */
    sortExercises(sort) {
      this.sort = sort;

      this.filteredExercises = this.filteredExercises.sort((exA, exB) => {
        let comparisonResult = exA.compareTo(exB, this.sort.propertyName);

        // Ordre inverse si le tri est "desc".
        return this.sort.order === 1 ?
          comparisonResult :
          -comparisonResult;
      })
    },
  },

  beforeCreate() {
    getModuleDetails(this.$route.params.moduleName)
      .then(mdl => {
        this.module = mdl;
        this.filter();
        this.sortExercises(this.sort);
      });
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="module" class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <!-- En-tête du module avec image -->
        <div class="p-5 sm:p-6 border-b border-gray-100 dark:border-gray-700">
          <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div class="flex-shrink-0 p-1 bg-gray-100 dark:bg-gray-700 rounded-lg">
              <img
                :src="module.image"
                class="size-12 sm:size-16 object-contain"
                alt="Module icon"
              />
            </div>

            <div>
              <h1 class="text-2xl sm:text-3xl md:text-4xl text-gray-900 font-semibold antialiased dark:text-white">
                {{ module.name }}
              </h1>
              <p v-if="module.description" class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                {{ module.description }}
              </p>
            </div>
          </div>
          <div id="filters" class="w-full mt-2 grid grid-cols-1 gap-2 md:grid-cols-6 justify-end">
            <span class="col-span-0 md:col-span-4"></span>
            <select v-model="progressState" @change="filter"
                    class="text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-800 dark:border-gray-600 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90">
              <option value="all">{{ $t('exercises.states.all') }}</option>
              <option value="yetToBeDone">{{ $t('exercises.states.yetToBeDone') }}</option>
              <option value="inProgress">{{ $t('exercises.states.inProgress') }}</option>
              <option value="completed">{{ $t('exercises.states.completed') }}</option>
            </select>
            <select v-model="openingState" @change="filter"
                    class="text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-300 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-800 dark:border-gray-600 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90">
              <option value="all">{{ $t('exercises.opening.all') }}</option>
              <option value="yetToBeOpened">{{ $t('exercises.opening.yetToBeOpened') }}</option>
              <option value="opened">{{ $t('exercises.opening.opened') }}</option>
              <option value="closed">{{ $t('exercises.opening.closed') }}</option>
            </select>
          </div>
        </div>

        <!-- Liste des exercices -->
        <div class="p-5 sm:p-6">
          <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
            {{ $t('modules.exercises.title') }}
          </h2>
          <ExerciseTable :sort="sort" :exercises="filteredExercises" @sort="sortExercises"/>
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
