<script>
import Comment from "@/classes/Comment.js"
import {addComment, completeExercise, getExerciseDetails, startExercise} from "@/services/ExercisesService.js";
import {ArrowTopRightOnSquareIcon, TrophyIcon} from "@heroicons/vue/20/solid/index.js";
import ExerciseMetadataTable from "@/components/ExerciseMetadataTable.vue";
import ExerciseComment from "@/components/ExerciseComment.vue";

export default {
  components: {
    ExerciseComment,
    ExerciseMetadataTable,
    TrophyIcon,
    ArrowTopRightOnSquareIcon
  },

  data() {
    return {
      exercise: null,
      editedComment: new Comment("Stagiaire", "")
    }
  },

  methods: {
    startExercise() {
      startExercise(this.exercise.title)
        .then(() => this.exercise.progressState = 'In progress');
    },

    completeExercise() {
      completeExercise(this.exercise.title)
        .then(() => this.exercise.progressState = 'Completed');
    },

    addComment() {
      if (this.editedComment.comment.trim() === "") return;
      addComment(this.exercise.title, this.editedComment)
        .then(() => {
          this.exercise.comments.push(this.editedComment);
          this.editedComment = new Comment("Stagiaire", "");
        })
    }
  },

  beforeCreate() {
    getExerciseDetails(this.$route.params.exerciseName)
      .then(exc => this.exercise = exc);
  }
}
</script>

<template>
  <main class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div v-if="exercise" class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-3 sm:pt-12 sm:pb-4">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <!-- En-tête avec badge de statut -->
        <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700">
          <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
            <div>
              <span
                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                :class="{
                  'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': exercise.progressState === 'Completed',
                  'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': exercise.progressState === 'In progress',
                  'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300': exercise.progressState === 'Yet to be done'
                }"
              >
                {{ exercise.progressState }}
              </span>
              <div class="flex items-center mt-2">
                <h1 class="text-2xl sm:text-3xl md:text-4xl text-gray-900 font-semibold antialiased dark:text-white">
                  {{ exercise.title }}
                </h1>
                <TrophyIcon v-if="exercise.type === 'Challenge'" class="ml-2 size-5 text-amber-500"/>
              </div>
            </div>

            <!-- Boutons d'action (à ajouter selon besoins) -->
            <div class="flex space-x-2">
              <button v-if="exercise.progressState === 'Yet to be done'" @click="startExercise"
                      class="inline-flex w-full items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90">
                {{ $t('exercises.actions.start') }}
              </button>
              <button v-if="exercise.progressState === 'In progress'" @click="completeExercise"
                      class="inline-flex w-full items-center cursor-pointer justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90">
                {{ $t('exercises.actions.complete') }}
              </button>
              <!-- Espace réservé pour d'autres boutons d'action -->
            </div>
          </div>
        </div>

        <!-- Corps du contenu -->
        <div class="p-6 sm:p-8">
          <div class="prose dark:prose-invert max-w-none">
            <p class="text-gray-700 dark:text-gray-300 text-base leading-relaxed mb-6">
              {{ exercise.description }}
            </p>

            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8">
              <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $t('exercises.metadata.duration') }} <span
                  class="font-medium text-gray-900 dark:text-gray-200">{{ exercise.duration }}</span></span>
              </div>

              <a
                :href="exercise.resourceLink"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
              >
                {{ $t('exercises.metadata.viewResource') }}
                <ArrowTopRightOnSquareIcon class="size-4 ml-2"/>
              </a>
            </div>

            <div class="mt-6">
              <ExerciseMetadataTable :exercise="exercise"/>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="exercise" class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-3 pb-8 sm:pt-4 sm:pb-12">
      <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 sm:px-8 sm:py-6 border-b border-gray-100 dark:border-gray-700">
          <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
            <div class="flex items-center mt-2">
              <h2 class="text-xl sm:text-2xl md:text-3xl text-gray-900 font-semibold antialiased dark:text-white">
                {{ $t('exercises.metadata.comments') }}
              </h2>
            </div>
          </div>
        </div>

        <!-- Commentaires déjà écrits -->
        <div class="pb-0 p-6 sm:pb-0 sm:p-8" v-if="exercise.comments.length > 0">
          <div class="prose dark:prose-invert max-w-none">
            <div
              class="grid grid-cols-1 divide-y divide-gray-200 shadow-sm border border-gray-200 rounded-lg bg-white dark:divide-gray-700 dark:border-gray-700 dark:bg-gray-900">
              <ExerciseComment v-for="comment in exercise.comments" :key="comment" :comment="comment"/>
            </div>
          </div>
        </div>

        <!-- Champ de saisie d'un commentaire -->
        <div class="p-6 sm:p-8">
          <div class="prose dark:prose-invert max-w-none">
            <h3
              class="mb-2 md:mb-3 text-lg sm:text-xl md:text-2xl text-gray-600 font-medium antialiased dark:text-gray-400">
              {{ $t('exercises.metadata.newComment') }}</h3>
            <textarea v-model="editedComment.comment"
                      class="text-gray-900 w-full text-sm px-3 py-2 transition duration-100 ease-in-out border rounded-lg shadow-sm antialiased disabled:opacity-50 disabled:cursor-not-allowed placeholder-gray-400 bg-white border-gray-200 focus:border focus:ring-4 focus:border-blue-600 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 focus:ring-blue-500/25 dark:text-white dark:bg-gray-900 dark:border-gray-700 dark:focus:border-blue-600/90 dark:focus:outline-blue-600/90"
            ></textarea>
            <button
              @click="addComment"
              class="mt-2 md:mt-3 w-full cursor-pointer inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
            >
              {{ $t('exercises.metadata.addComment') }}
            </button>
          </div>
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
