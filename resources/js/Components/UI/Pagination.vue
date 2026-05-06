<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <nav v-if="links.length > 3" class="flex items-center justify-between border-t border-gray-200 pt-4">
        <div class="flex flex-1 items-center justify-between">
            <div class="hidden sm:block">
                <p class="text-sm text-gray-500">
                    Mostrando página
                    <span class="font-medium text-gray-700">{{ links.findIndex(l => l.active) }}</span>
                    de
                    <span class="font-medium text-gray-700">{{ links.length - 2 }}</span>
                </p>
            </div>
            <div class="flex gap-1">
                <template v-for="(link, index) in links" :key="index">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        class="relative inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                        :class="[
                            link.active
                                ? 'bg-primary text-white'
                                : 'text-gray-600 hover:bg-gray-100'
                        ]"
                        preserve-scroll
                    />
                    <span
                        v-else
                        v-html="link.label"
                        class="relative inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-300"
                    />
                </template>
            </div>
        </div>
    </nav>
</template>
