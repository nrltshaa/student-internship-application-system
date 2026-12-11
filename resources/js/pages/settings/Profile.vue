<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { update } from '@/routes/profile';

const props = defineProps<{
    mustVerifyEmail: boolean;
    status?: string | null;
}>();

const user = usePage<{
    auth: {
        user: {
            name: string;
            email: string;
        };
    };
}>().props.auth.user;
</script>

<template>
    <Head title="Profile settings" />

    <main class="mx-auto w-full max-w-3xl space-y-6 p-6">
        <header>
            <p
                class="text-xs font-semibold tracking-[0.18em] text-teal-700 uppercase"
            >
                Account
            </p>
            <h1 class="mt-2 text-3xl font-semibold text-[#294b3d]">
                Profile settings
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Update the name and email address for your account.
            </p>
        </header>

        <section class="rounded-2xl border border-[#e5e2d8] bg-white p-6">
            <Form
                v-bind="update.form()"
                v-slot="{ errors, processing }"
                class="space-y-5"
            >
                <div class="space-y-2">
                    <label
                        for="name"
                        class="text-sm font-medium text-[#294b3d]"
                    >
                        Name
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        :value="user.name"
                        autocomplete="name"
                        class="w-full rounded-lg border border-[#dfe3dc] px-3 py-2 text-sm focus:border-[#2d6650] focus:outline-none"
                    />
                    <p v-if="errors.name" class="text-sm text-red-700">
                        {{ errors.name }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label
                        for="email"
                        class="text-sm font-medium text-[#294b3d]"
                    >
                        Email address
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        :value="user.email"
                        autocomplete="email"
                        class="w-full rounded-lg border border-[#dfe3dc] px-3 py-2 text-sm focus:border-[#2d6650] focus:outline-none"
                    />
                    <p v-if="errors.email" class="text-sm text-red-700">
                        {{ errors.email }}
                    </p>
                </div>

                <p v-if="props.mustVerifyEmail" class="text-sm text-slate-600">
                    Email verification is enabled for this account.
                </p>
                <p v-if="props.status" class="text-sm text-emerald-700">
                    {{ props.status }}
                </p>

                <button
                    type="submit"
                    :disabled="processing"
                    class="rounded-lg bg-[#294b3d] px-5 py-2.5 text-sm font-semibold text-white disabled:opacity-60"
                >
                    Save profile
                </button>
            </Form>
        </section>
    </main>
</template>
