<script>
export default {
  emits: ["unsubscribe"],

  props: {
    programmes: {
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
          {{ $t('programmes.subscribe.table.name') }}
        </th>
        <th scope="col"
            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          {{ $t('programmes.subscribe.table.actions') }}
        </th>
      </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
      <tr v-for="programme in programmes" :key="programme.name"
          class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-100 ease-in-out">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
          {{ programme.name }}
        </td>
        <td class="flex items-center px-6 py-4 whitespace-nowrap text-sm">
          <RouterLink
            to="#"
            class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90"
          >
            {{ $t('programmes.subscribe.table.actionLabel') }}
          </RouterLink>
          <button @click="$emit('unsubscribe', programme)"
                  class="inline-flex items-center justify-center ml-2 px-3 py-2 text-sm font-medium text-center text-white bg-red-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-500/25 dark:bg-red-600 dark:hover:bg-red-600/90">
            {{ $t('programmes.subscribe.table.unsubscribe') }}
          </button>
        </td>
      </tr>
      <tr v-if="programmes.length === 0">
        <td colspan="2" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-400">
          {{ $t('programmes.subscribe.table.emptySet') }}
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>
