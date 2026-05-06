<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const successMessage = computed(() => page.props.flash?.success);
const errorMessage = computed(() => page.props.flash?.error);
</script>

<template>
    <div v-if="successMessage" class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3">
        <div class="flex items-center gap-2">
            <svg class="h-5 w-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <p class="text-sm font-medium text-green-700">{{ successMessage }}</p>
        </div>
    </div>

    <div v-if="errorMessage" class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3">
        <div class="flex items-center gap-2">
            <svg class="h-5 w-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <p class="text-sm font-medium text-red-700">{{ errorMessage }}</p>
        </div>
    </div>
</template>
