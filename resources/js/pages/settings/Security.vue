<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { update } from '@/routes/user-password';

defineProps<{
    canManageTwoFactor: boolean;
    canManagePasskeys: boolean;
    passkeys: Array<{
        id: number;
        name: string;
        authenticator: string;
        created_at_diff: string;
        last_used_at_diff: string | null;
    }>;
    passwordRules: string;
    twoFactorEnabled?: boolean;
    requiresConfirmation?: boolean;
}>();
</script>

<template>
    <Head title="Security settings" />

    <main class="mx-auto w-full max-w-3xl space-y-6 p-6">
        <header>
            <p
                class="text-xs font-semibold tracking-[0.18em] text-teal-700 uppercase"
            >
                Account
            </p>
            <h1 class="mt-2 text-3xl font-semibold text-[#294b3d]">
                Security settings
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Manage your password and available sign-in protections.
            </p>
        </header>

        <section class="rounded-2xl border border-[#e5e2d8] bg-white p-6">
            <h2 class="text-lg font-semibold text-[#294b3d]">
                Two-factor authentication
            </h2>
            <p class="mt-2 text-sm text-slate-600">
                {{
                    canManageTwoFactor
                        ? twoFactorEnabled
                            ? 'Two-factor authentication is enabled.'
                            : 'Two-factor authentication is not enabled.'
                        : 'Two-factor authentication is not available for this account.'
                }}
            </p>
        </section>

        <section class="rounded-2xl border border-[#e5e2d8] bg-white p-6">
            <h2 class="text-lg font-semibold text-[#294b3d]">Passkeys</h2>
            <p v-if="!canManagePasskeys" class="mt-2 text-sm text-slate-600">
                Passkeys are not available for this account.
            </p>
            <p
                v-else-if="passkeys.length === 0"
                class="mt-2 text-sm text-slate-600"
            >
                No passkeys have been added.
            </p>
            <ul v-else class="mt-3 divide-y divide-slate-200">
                <li v-for="passkey in passkeys" :key="passkey.id" class="py-3">
                    <p class="font-medium text-[#294b3d]">{{ passkey.name }}</p>
                    <p class="text-sm text-slate-600">
                        Added {{ passkey.created_at_diff }}
                    </p>
                </li>
            </ul>
        </section>

        <section class="rounded-2xl border border-[#e5e2d8] bg-white p-6">
            <h2 class="text-lg font-semibold text-[#294b3d]">
                Change password
            </h2>
            <Form
                v-bind="update.form()"
                v-slot="{ errors, processing }"
                class="mt-4 space-y-4"
            >
                <div
                    v-for="field in [
                        {
                            id: 'current_password',
                            label: 'Current password',
                            autocomplete: 'current-password',
                        },
                        {
                            id: 'password',
                            label: 'New password',
                            autocomplete: 'new-password',
                        },
                        {
                            id: 'password_confirmation',
                            label: 'Confirm new password',
                            autocomplete: 'new-password',
                        },
                    ]"
                    :key="field.id"
                    class="space-y-2"
                >
                    <label
                        :for="field.id"
                        class="text-sm font-medium text-[#294b3d]"
                    >
                        {{ field.label }}
                    </label>
                    <input
                        :id="field.id"
                        :name="field.id"
                        type="password"
                        required
                        :autocomplete="field.autocomplete"
                        class="w-full rounded-lg border border-[#dfe3dc] px-3 py-2 text-sm focus:border-[#2d6650] focus:outline-none"
                    />
                    <p v-if="errors[field.id]" class="text-sm text-red-700">
                        {{ errors[field.id] }}
                    </p>
                </div>

                <p class="text-xs text-slate-500">{{ passwordRules }}</p>

                <button
                    type="submit"
                    :disabled="processing"
                    class="rounded-lg bg-[#294b3d] px-5 py-2.5 text-sm font-semibold text-white disabled:opacity-60"
                >
                    Update password
                </button>
            </Form>
        </section>
    </main>
</template>
