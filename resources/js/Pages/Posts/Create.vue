<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    statuses: Object,
});

const form = useForm({
    title: '',
    body: '',
    status: 'draft',
});

function submit() {
    form.post(route('posts.store'));
}
</script>

<template>
    <Head title="New Post" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link :href="route('posts.index')" class="text-secondary-400 hover:text-secondary-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </Link>
                <h1 class="text-xl font-semibold text-secondary-900">New Post</h1>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-secondary-200">
                    <!-- Title -->
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-secondary-700">Title</label>
                        <input
                            v-model="form.title"
                            type="text"
                            class="w-full rounded-md border border-secondary-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                            placeholder="Post title"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-error">{{ form.errors.title }}</p>
                    </div>

                    <!-- Body -->
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-secondary-700">Body</label>
                        <textarea
                            v-model="form.body"
                            rows="6"
                            class="w-full rounded-md border border-secondary-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                            placeholder="Post content..."
                        />
                        <p v-if="form.errors.body" class="mt-1 text-xs text-error">{{ form.errors.body }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-secondary-700">Status</label>
                        <select
                            v-model="form.status"
                            class="w-full rounded-md border border-secondary-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        >
                            <option v-for="(label, value) in statuses" :key="value" :value="value">{{ label }}</option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-xs text-error">{{ form.errors.status }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <Link :href="route('posts.index')" class="rounded-lg px-4 py-2 text-sm font-medium text-secondary-600 hover:bg-secondary-100 transition-colors">
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-600 disabled:opacity-60 transition-colors"
                        >
                            Create Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
