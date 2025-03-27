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
  <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
      <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ $t('exercises.metadata.table.parentModule') }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ exercise.parentModule }}
        </td>
      </tr>
      <tr v-if="exercise.theoreticalStartDate !== null"
          class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ $t('exercises.metadata.table.theoreticalStartDate') }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ new Date(exercise.theoreticalStartDate * 1000).toLocaleString() }}
        </td>
      </tr>
      <tr v-if="exercise.theoreticalEndDate !== null"
          class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ $t('exercises.metadata.table.theoreticalEndDate') }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ new Date(exercise.theoreticalEndDate * 1000).toLocaleString() }}
        </td>
      </tr>
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ $t('exercises.metadata.table.practicalStartDate') }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{
            exercise.practicalStartDate === null ?
              $t('exercises.metadata.table.notStartedYet')
              : new Date(exercise.practicalStartDate * 1000).toLocaleString()
          }}
        </td>
      </tr>
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ $t('exercises.metadata.table.practicalEndDate') }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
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
