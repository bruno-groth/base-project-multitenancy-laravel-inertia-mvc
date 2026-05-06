<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    posts: Object,
    statuses: Object,
});

function destroy(id) {
    if (confirm('Delete this post?')) {
        router.delete(route('posts.destroy', id));
    }
}
</script>

<template>
    <Head title="Posts" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold text-secondary-900">Posts</h1>
                <Link
                    :href="route('posts.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-600 transition-colors"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Post
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Flash message -->
                <div
                    v-if="$page.props.flash?.success"
                    class="mb-4 rounded-lg bg-success/10 px-4 py-3 text-sm text-success"
                >
                    {{ $page.props.flash.success }}
                </div>

                <!-- Table -->
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-secondary-200">
                    <table class="min-w-full divide-y divide-secondary-200">
                        <thead class="bg-secondary-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Author</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-secondary-500">Created</th>
                                <th class="relative px-6 py-3" />
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-100 bg-white">
                            <tr v-for="post in posts.data" :key="post.id" class="hover:bg-secondary-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-secondary-900">
                                    <Link :href="route('posts.show', post.id)" class="hover:text-primary">
                                        {{ post.title }}
                                    </Link>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="post.status === 'published'
                                            ? 'bg-success/10 text-success'
                                            : 'bg-secondary-100 text-secondary-600'"
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                                    >
                                        {{ statuses[post.status] ?? post.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-secondary-600">{{ post.user?.name }}</td>
                                <td class="px-6 py-4 text-sm text-secondary-500">
                                    {{ new Date(post.created_at).toLocaleDateString() }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-3">
                                        <Link :href="route('posts.edit', post.id)" class="text-primary hover:text-primary-700">Edit</Link>
                                        <button @click="destroy(post.id)" class="text-error hover:text-red-700">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!posts.data?.length">
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-secondary-400">
                                    No posts yet. <Link :href="route('posts.create')" class="text-primary hover:underline">Create the first one.</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="posts.last_page > 1" class="mt-4 flex items-center justify-between text-sm text-secondary-600">
                    <p>Showing {{ posts.from }}–{{ posts.to }} of {{ posts.total }}</p>
                    <div class="flex gap-1">
                        <Link
                            v-for="link in posts.links"
                            :key="link.label"
                            :href="link.url ?? '#'"
                            v-html="link.label"
                            :class="[
                                'rounded px-3 py-1 transition-colors',
                                link.active ? 'bg-primary text-white' : 'hover:bg-secondary-100',
                                !link.url ? 'opacity-40 pointer-events-none' : '',
                            ]"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
