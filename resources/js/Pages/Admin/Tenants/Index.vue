<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    tenants: Object,
});

const planLabels = {
    basic: 'Basic',
    professional: 'Professional',
    enterprise: 'Enterprise',
};

const planColors = {
    basic: 'bg-gray-100 text-gray-700',
    professional: 'bg-blue-100 text-blue-700',
    enterprise: 'bg-purple-100 text-purple-700',
};

function confirmDelete(tenant) {
    if (confirm(`Are you sure you want to delete the tenant "${tenant.name}"? This action cannot be undone.`)) {
        router.delete(route('admin.tenants.destroy', tenant.slug));
    }
}
</script>

<template>
    <Head title="Tenants" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-heading font-semibold leading-tight text-gray-800">
                    Tenants
                </h2>
                <Link
                    :href="route('admin.tenants.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-600 transition-colors"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Tenant
                </Link>
            </div>
        </template>

        <FlashMessages />

        <div class="rounded-xl bg-white shadow-sm border border-gray-100">
            <!-- Empty state -->
            <div v-if="tenants.data.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                </svg>
                <p class="text-sm text-gray-500">No tenants found.</p>
                <Link
                    :href="route('admin.tenants.create')"
                    class="mt-3 text-sm font-medium text-primary hover:text-primary-600"
                >
                    Create first tenant
                </Link>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-left">
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Nome</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Domínio</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Plano</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Usuários</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="tenant in tenants.data" :key="tenant.id" class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div>
                                    <span class="font-medium text-gray-900">{{ tenant.name }}</span>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ tenant.slug }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                <span class="font-mono text-xs">{{ tenant.domain }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="planColors[tenant.plan] ?? 'bg-gray-100 text-gray-600'"
                                >
                                    {{ planLabels[tenant.plan] ?? tenant.plan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ tenant.users_count ?? 0 }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="tenant.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full"
                                        :class="tenant.is_active ? 'bg-green-500' : 'bg-red-500'"
                                    ></span>
                                    {{ tenant.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="route('admin.tenants.edit', tenant.slug)"
                                        class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100 transition-colors"
                                    >
                                        Editar
                                    </Link>
                                    <button
                                        @click="confirmDelete(tenant)"
                                        class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors"
                                    >
                                        Remover
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="tenants.data.length > 0" class="px-6 py-4">
                <Pagination :links="tenants.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
