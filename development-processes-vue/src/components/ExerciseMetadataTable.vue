<script>
import DetailedExercise from "@/classes/DetailedExercise.js";

export default {
  props: {
    exercise: {
      type: DetailedExercise,
      required: true,
    },
  },
}
</script>

<template>
  <div class="overflow-hidden shadow-sm border border-gray-200 rounded-lg dark:border-gray-700">
    <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
      <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100 ease-in-out">
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 align-top">
          {{ $t('exercises.metadata.table.parentModule') }}
        </td>
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm text-gray-900 dark:text-gray-200 break-words">
          {{ exercise.parentModule }}
        </td>
      </tr>
      <tr v-if="exercise.theoreticalStartDate !== null"
          class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100 ease-in-out">
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 align-top">
          {{ $t('exercises.metadata.table.theoreticalStartDate') }}
        </td>
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm text-gray-900 dark:text-gray-200">
          {{ new Date(exercise.theoreticalStartDate * 1000).toLocaleString() }}
        </td>
      </tr>
      <tr v-if="exercise.theoreticalEndDate !== null"
          class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100 ease-in-out">
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 align-top">
          {{ $t('exercises.metadata.table.theoreticalEndDate') }}
        </td>
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm text-gray-900 dark:text-gray-200">
          {{ new Date(exercise.theoreticalEndDate * 1000).toLocaleString() }}
        </td>
      </tr>
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100 ease-in-out">
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 align-top">
          {{ $t('exercises.metadata.table.practicalStartDate') }}
        </td>
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm text-gray-900 dark:text-gray-200">
          {{
            exercise.practicalStartDate === null ?
              $t('exercises.metadata.table.notStartedYet')
              : new Date(exercise.practicalStartDate * 1000).toLocaleString()
          }}
        </td>
      </tr>
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100 ease-in-out">
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 align-top">
          {{ $t('exercises.metadata.table.practicalEndDate') }}
        </td>
        <td class="py-3 px-2 sm:px-4 text-xs sm:text-sm text-gray-900 dark:text-gray-200">
          {{
            exercise.practicalEndDate === null ?
              $t('exercises.metadata.table.notCompletedYet')
              : new Date(exercise.practicalEndDate * 1000).toLocaleString()
          }}
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>
