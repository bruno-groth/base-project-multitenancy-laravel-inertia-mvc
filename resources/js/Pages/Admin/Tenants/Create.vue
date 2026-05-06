<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { watch } from 'vue';

const props = defineProps({
    plans: Object,
});

const form = useForm({
    name: '',
    domain: '',
    subdomain: '',
    slug: '',
    plan: 'basic',
    is_active: true,
    plan_expires_at: '',
    modules_analytics: false,
    modules_api_access: false,
    modules_advanced_features: false,
});

// Auto-generate slug from name
watch(() => form.name, (name) => {
    if (name) {
        form.slug = name
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)/g, '');
        form.subdomain = form.slug;
        form.domain = form.slug + '.localhost';
    }
});

function submit() {
    form.post(route('admin.tenants.store'));
}
</script>

<template>
    <Head title="New Tenant" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.tenants.index')"
                    class="text-gray-400 hover:text-gray-600 transition-colors"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </Link>
                <h2 class="text-xl font-heading font-semibold leading-tight text-gray-800">
                    New Tenant
                </h2>
            </div>
        </template>

        <FlashMessages />

        <div class="max-w-2xl">
            <div class="rounded-xl bg-white shadow-sm border border-gray-100 p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <InputLabel for="name" value="Company Name" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            required
                            autofocus
                            placeholder="Company name"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="slug" value="Slug" />
                            <TextInput
                                id="slug"
                                v-model="form.slug"
                                type="text"
                                class="mt-1 block w-full font-mono text-sm"
                                required
                                placeholder="empresa-slug"
                            />
                            <InputError class="mt-2" :message="form.errors.slug" />
                        </div>

                        <div>
                            <InputLabel for="subdomain" value="Subdomain" />
                            <TextInput
                                id="subdomain"
                                v-model="form.subdomain"
                                type="text"
                                class="mt-1 block w-full font-mono text-sm"
                                placeholder="subdominio"
                            />
                            <InputError class="mt-2" :message="form.errors.subdomain" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="domain" value="Domain" />
                        <TextInput
                            id="domain"
                            v-model="form.domain"
                            type="text"
                            class="mt-1 block w-full font-mono text-sm"
                            required
                            placeholder="empresa.localhost"
                        />
                        <InputError class="mt-2" :message="form.errors.domain" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="plan" value="Plan" />
                            <select
                                id="plan"
                                v-model="form.plan"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm"
                            >
                                <option v-for="(label, key) in plans" :key="key" :value="key">
                                    {{ label }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.plan" />
                        </div>

                        <div>
                            <InputLabel for="plan_expires_at" value="Plan Expiration" />
                            <TextInput
                                id="plan_expires_at"
                                v-model="form.plan_expires_at"
                                type="date"
                                class="mt-1 block w-full"
                            />
                            <InputError class="mt-2" :message="form.errors.plan_expires_at" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            id="is_active"
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary"
                        />
                        <InputLabel for="is_active" value="Tenant active" class="!mb-0" />
                    </div>

                    <!-- Feature Modules -->
                    <div>
                        <InputLabel value="Enabled Modules" />
                        <p class="text-xs text-gray-400 mb-3">Select the modules available for this tenant.</p>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer hover:bg-gray-50 transition-colors">
                                <input v-model="form.modules_analytics" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Analytics</span>
                                    <p class="text-xs text-gray-400">Reports and dashboards</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer hover:bg-gray-50 transition-colors">
                                <input v-model="form.modules_api_access" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
                                <div>
                                    <span class="text-sm font-medium text-gray-700">API Access</span>
                                    <p class="text-xs text-gray-400">Programmatic access via REST API</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer hover:bg-gray-50 transition-colors">
                                <input v-model="form.modules_advanced_features" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Advanced Features</span>
                                    <p class="text-xs text-gray-400">Premium features and integrations</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-600 transition-colors disabled:opacity-50"
                        >
                            Create Tenant
                        </button>
                        <Link
                            :href="route('admin.tenants.index')"
                            class="text-sm text-gray-600 hover:text-gray-900 transition-colors"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
