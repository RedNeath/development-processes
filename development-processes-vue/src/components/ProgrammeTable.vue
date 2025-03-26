<script>
export default {
    props: {
        programmes: {
            type: Array,
            required: true,
        },
    },
}
</script>

<template>
    <table>
        <thead>
            <th>
                <td>{{ $t('programmes.subscribe.table.name') }}</td>
                <td>{{ $t('programmes.subscribe.table.actions') }}</td>
            </th>
        </thead>
        <tbody>
            <tr v-for="programme in programmes" :key="programme.name">
                <td>{{ programme.name }}</td>
                <td><RouterLink to="#" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 shadow-sm transition rounded-lg duration-100 ease-in-out antialiased cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-500/25 dark:bg-blue-600 dark:hover:bg-blue-600/90">{{ $t('programmes.subscribe.table.actionLabel') }}</RouterLink></td>
            </tr>
            <tr v-if="programmes.length === 0">
                <td colspan="2">{{ $t('programmes.subscribe.table.emptySet') }}</td>
            </tr>
        </tbody>
    </table>
</template>
