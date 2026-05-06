<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    tenants: Array,
    stats: Object,
});

const planColors = {
    basic: 'bg-gray-100 text-gray-700',
    professional: 'bg-blue-100 text-blue-700',
    enterprise: 'bg-purple-100 text-purple-700',
};
</script>

<template>
    <Head title="SaaS Admin — Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-secondary-900">SaaS Admin Dashboard</h1>
        </template>

        <div class="space-y-6">
            <!-- Global Stats -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-secondary-200">
                    <p class="text-xs font-medium uppercase tracking-wider text-secondary-500">Total Tenants</p>
                    <p class="mt-1 text-2xl font-bold text-secondary-900">{{ stats.total_tenants }}</p>
                    <p class="mt-0.5 text-xs text-success">{{ stats.active_tenants }} active</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-secondary-200">
                    <p class="text-xs font-medium uppercase tracking-wider text-secondary-500">Total Users</p>
                    <p class="mt-1 text-2xl font-bold text-secondary-900">{{ stats.total_users }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-secondary-200">
                    <p class="text-xs font-medium uppercase tracking-wider text-secondary-500">Actions</p>
                    <div class="mt-2">
                        <Link
                            :href="route('admin.tenants.create')"
                            class="inline-flex items-center rounded-lg bg-primary px-3 py-1.5 text-xs font-medium text-white hover:bg-primary-600 transition-colors"
                        >
                            + New Tenant
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Tenants table -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-secondary-200">
                <div class="flex items-center justify-between border-b border-secondary-100 px-6 py-4">
                    <h2 class="text-sm font-semibold text-secondary-900">All Tenants</h2>
                    <Link :href="route('admin.tenants.index')" class="text-xs text-primary hover:underline">View all</Link>
                </div>
                <table class="min-w-full divide-y divide-secondary-100">
                    <thead class="bg-secondary-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Plan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Users</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Created</th>
                            <th class="relative px-6 py-3" />
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-secondary-100 bg-white">
                        <tr v-for="tenant in tenants" :key="tenant.id" class="hover:bg-secondary-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-secondary-900">{{ tenant.name }}</p>
                                <p class="text-xs text-secondary-400">{{ tenant.domain }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    :class="planColors[tenant.plan] ?? 'bg-gray-100 text-gray-700'"
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                                >
                                    {{ tenant.plan_display ?? tenant.plan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-secondary-600">{{ tenant.users_count }}</td>
                            <td class="px-6 py-4">
                                <span
                                    :class="tenant.is_active ? 'bg-success/10 text-success' : 'bg-error/10 text-error'"
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                >
                                    {{ tenant.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-secondary-500">{{ tenant.created_at }}</td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="route('admin.tenants.edit', tenant.id)" class="text-sm text-primary hover:text-primary-700">
                                    Edit
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="!tenants?.length">
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-secondary-400">
                                No tenants yet.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
