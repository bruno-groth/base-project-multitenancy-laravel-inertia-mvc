<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FlashMessages from '@/Components/UI/FlashMessages.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    tenant: Object,
    plans: Object,
});

const form = useForm({
    name: props.tenant.name,
    domain: props.tenant.domain,
    subdomain: props.tenant.subdomain ?? '',
    slug: props.tenant.slug,
    plan: props.tenant.plan,
    is_active: props.tenant.is_active,
    plan_expires_at: props.tenant.plan_expires_at
        ? props.tenant.plan_expires_at.substring(0, 10)
        : '',
    modules_analytics:         props.tenant.modules?.analytics ?? false,
    modules_api_access:         props.tenant.modules?.api_access ?? false,
    modules_advanced_features:  props.tenant.modules?.advanced_features ?? false,
});

function submit() {
    form.put(route('admin.tenants.update', props.tenant.slug));
}
</script>

<template>
    <Head :title="`Edit ${tenant.name}`" />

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
                    Edit Tenant
                </h2>
            </div>
        </template>

        <FlashMessages />

        <div class="max-w-2xl">
            <!-- Tenant Info Card -->
            <div class="rounded-xl bg-white shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ tenant.name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            <span class="font-mono">{{ tenant.slug }}</span>
                            &middot;
                            {{ tenant.users_count ?? 0 }} usuário(s)
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                        :class="tenant.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full"
                            :class="tenant.is_active ? 'bg-green-500' : 'bg-red-500'"
                        ></span>
                        {{ tenant.is_active ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="rounded-xl bg-white shadow-sm border border-gray-100 p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <InputLabel for="name" value="Nome da Empresa" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            required
                            autofocus
                            placeholder="Nome da empresa"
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
                            <InputLabel for="subdomain" value="Subdomínio" />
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
                        <InputLabel for="domain" value="Domínio" />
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
                            <InputLabel for="plan" value="Plano" />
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
                            <InputLabel for="plan_expires_at" value="Expiração do Plano" />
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
                            Save Changes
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
