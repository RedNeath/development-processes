<script>

export default {
  props: {
    trophies: {
      type: Array,
      required: true,
    },
  },
}
</script>

<template>
  <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
      <thead class="bg-gray-50 dark:bg-gray-800">
      <tr>
        <th scope="col"
            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          {{ $t('trophies.table.name') }}
        </th>
        <th scope="col"
            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          {{ $t('trophies.table.earningDate') }}
        </th>
        <th scope="col"
            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          {{ $t('trophies.table.type') }}
        </th>
        <th scope="col"
            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          {{ $t('trophies.table.actions') }}
        </th>
      </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
      <tr v-for="trophy in trophies" :key="trophy.id"
          class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ trophy.name }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ trophy.earningDate.toLocaleString() }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ trophy.type }}
        </td>
        <td class="flex items-center px-6 py-4 whitespace-nowrap text-sm">
          <RouterLink
            :to="trophy.type === 'Challenge' ? { name: 'exerciseDetails', params: { exerciseName: trophy.name }} : { name: 'programmeDetails', params: { programmeName: trophy.name }}"
            class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
          >
            {{ $t('trophies.table.actionLabel') }}
          </RouterLink>
        </td>
      </tr>
      <tr v-if="trophies.length === 0">
        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-400">
          {{ $t('trophies.table.emptySet') }}
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>
