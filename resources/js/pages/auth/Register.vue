<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';
import { selectedAuthRole } from '@/lib/authRole';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Enter your details below to create your account.',
    },
});
</script>

<template>
    <Head title="Register" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-3"
    >
        <input type="hidden" name="role" :value="selectedAuthRole" />
        <div class="grid gap-3">
            <div class="grid gap-1.5">
                <Label
                    for="name"
                    class="text-[10px] font-semibold text-[#30493e]"
                    >Name</Label
                >
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Full name"
                    class="h-10 rounded-lg border-[#dfe3dc] bg-white text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-1.5">
                <Label
                    for="email"
                    class="text-[10px] font-semibold text-[#30493e]"
                    >Email address</Label
                >
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    placeholder="email@example.com"
                    class="h-10 rounded-lg border-[#dfe3dc] bg-white text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-1.5">
                <Label
                    for="password"
                    class="text-[10px] font-semibold text-[#30493e]"
                    >Password</Label
                >
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Password"
                    :passwordrules="passwordRules"
                    class="h-10 rounded-lg border-[#dfe3dc] bg-white text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-1.5">
                <Label
                    for="password_confirmation"
                    class="text-[10px] font-semibold text-[#30493e]"
                    >Confirm password</Label
                >
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Confirm password"
                    :passwordrules="passwordRules"
                    class="h-10 rounded-lg border-[#dfe3dc] bg-white text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="portal-button mt-1 h-10 w-full rounded-lg bg-[#294b3d] text-xs font-semibold text-white hover:bg-[#1e3c30]"
                tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />Create account
            </Button>
        </div>

        <div class="text-center text-[10px] text-[#6c786f]">
            Already have an account?
            <Link
                :href="login()"
                class="font-semibold text-[#111827] underline decoration-[#111827]/50 underline-offset-2 hover:text-[#294b3d]"
                :tabindex="6"
                >Log in</Link
            >
        </div>
    </Form>
</template>
