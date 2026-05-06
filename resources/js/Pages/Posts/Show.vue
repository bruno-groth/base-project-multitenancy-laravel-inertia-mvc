<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    post: Object,
});

function destroy() {
    if (confirm('Delete this post?')) {
        router.delete(route('posts.destroy', props.post.id));
    }
}
</script>

<template>
    <Head :title="post.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <Link :href="route('posts.index')" class="text-secondary-400 hover:text-secondary-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                    </Link>
                    <h1 class="text-xl font-semibold text-secondary-900">{{ post.title }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    <Link
                        :href="route('posts.edit', post.id)"
                        class="rounded-lg border border-secondary-300 px-3 py-1.5 text-sm font-medium text-secondary-700 hover:bg-secondary-50 transition-colors"
                    >
                        Edit
                    </Link>
                    <button
                        @click="destroy"
                        class="rounded-lg bg-error px-3 py-1.5 text-sm font-medium text-white hover:bg-red-600 transition-colors"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-secondary-200">
                    <!-- Meta -->
                    <div class="mb-4 flex items-center gap-3 text-sm text-secondary-500">
                        <span
                            :class="post.status === 'published' ? 'bg-success/10 text-success' : 'bg-secondary-100 text-secondary-600'"
                            class="rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                        >
                            {{ post.status }}
                        </span>
                        <span>by {{ post.user?.name }}</span>
                        <span>·</span>
                        <span>{{ new Date(post.created_at).toLocaleDateString() }}</span>
                    </div>

                    <!-- Body -->
                    <div class="prose prose-sm max-w-none text-secondary-700">
                        <p v-if="post.body">{{ post.body }}</p>
                        <p v-else class="italic text-secondary-400">No content.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
