<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    users: Object,
});

const roleLabels = {
    admin: 'Administrador',
    supervisor: 'Supervisor',
    operador: 'Operador',
    viewer: 'Visualizador',
};

const roleColors = {
    admin: 'bg-purple-100 text-purple-700',
    supervisor: 'bg-blue-100 text-blue-700',
    operador: 'bg-green-100 text-green-700',
    viewer: 'bg-gray-100 text-gray-600',
};

function getRoleName(user) {
    return user.roles?.[0]?.name ?? null;
}

function confirmDelete(user) {
    if (confirm(`Tem certeza que deseja remover o usuário "${user.name}"?`)) {
        router.delete(route('users.destroy', user.id));
    }
}
</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-heading font-semibold leading-tight text-gray-800">
                    Users
                </h2>
                <Link
                    :href="route('users.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-600 transition-colors"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New User
                </Link>
            </div>
        </template>

        <FlashMessages />

        <div class="rounded-xl bg-white shadow-sm border border-gray-100">
            <!-- Empty state -->
            <div v-if="users.data.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <p class="text-sm text-gray-500">No users found.</p>
                <Link
                    :href="route('users.create')"
                    class="mt-3 text-sm font-medium text-primary hover:text-primary-600"
                >
                    Create first user
                </Link>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-left">
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Perfil</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Criado em</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-primary text-sm font-semibold">
                                        {{ user.name?.charAt(0)?.toUpperCase() }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ user.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span
                                    v-if="getRoleName(user)"
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="roleColors[getRoleName(user)] ?? 'bg-gray-100 text-gray-600'"
                                >
                                    {{ roleLabels[getRoleName(user)] ?? getRoleName(user) }}
                                </span>
                                <span v-else class="text-gray-300">—</span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ new Date(user.created_at).toLocaleDateString('pt-BR') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="route('users.edit', user.id)"
                                        class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100 transition-colors"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="confirmDelete(user)"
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
            <div v-if="users.data.length > 0" class="px-6 py-4">
                <Pagination :links="users.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
