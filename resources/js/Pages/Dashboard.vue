<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const tenant = computed(() => page.props.tenant);

// Placeholder stats — replace with real data passed from DashboardController
const placeholderStats = [
    { label: 'Total Posts', value: '—' },
    { label: 'Users', value: '—' },
    { label: 'Plan', value: '—' },
];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-secondary-900">Dashboard</h1>
        </template>

        <div class="space-y-6">
            <!-- Welcome banner -->
            <div class="rounded-xl bg-gradient-to-r from-primary to-primary-700 p-6 text-white shadow-sm">
                <h2 class="text-2xl font-heading font-bold">
                    Welcome back, {{ user?.name }}
                </h2>
                <p class="mt-1 text-primary-100">
                    {{ tenant?.name }} &middot; <span class="capitalize">{{ tenant?.plan }} plan</span>
                </p>
            </div>

            <!-- Quick stats (placeholder — replace with real data) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="stat in placeholderStats"
                    :key="stat.label"
                    class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-secondary-200"
                >
                    <p class="text-sm text-secondary-500">{{ stat.label }}</p>
                    <p class="mt-1 text-2xl font-bold text-secondary-900">{{ stat.value }}</p>
                </div>
            </div>

            <!-- Quick actions -->
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-secondary-200">
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-secondary-500">Quick actions</h3>
                <div class="flex flex-wrap gap-3">
                    <Link
                        :href="route('posts.index')"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-600 transition-colors"
                    >
                        View Posts
                    </Link>
                    <Link
                        :href="route('posts.create')"
                        class="rounded-lg border border-secondary-300 px-4 py-2 text-sm font-medium text-secondary-700 hover:bg-secondary-50 transition-colors"
                    >
                        New Post
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
