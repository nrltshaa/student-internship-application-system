<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowRight, LockKeyhole, UserRound } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import { selectedAuthRole, type AccountRole } from '@/lib/authRole';

const props = defineProps<{
    status?: string;
    initialRole?: AccountRole;
}>();

if (props.initialRole === 'student' || props.initialRole === 'admin') {
    selectedAuthRole.value = props.initialRole;
}

defineOptions({
    layout: {
        title: 'Welcome back.',
        description: 'Please log in to continue your internship journey.',
    },
});
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="props.status"
        role="status"
        class="mb-4 rounded-lg bg-[#e8f3ed] px-4 py-3 text-xs font-medium text-[#27634b]"
    >
        {{ props.status }}
    </div>
    <PasskeyVerify />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <input type="hidden" name="role" :value="selectedAuthRole" />
        <div class="grid gap-4">
            <div class="grid gap-2">
                <Label
                    for="email"
                    class="text-[10px] font-semibold text-[#30493e]"
                    >Email</Label
                >
                <div class="relative">
                    <UserRound
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-[#86968b]"
                        aria-hidden="true"
                    />
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        required
                        v-focus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="Enter your Email"
                        class="h-11 rounded-lg border-[#dfe3dc] bg-white pl-10 text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                    />
                </div>
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label
                        for="password"
                        class="text-[10px] font-semibold text-[#30493e]"
                        >Password</Label
                    >
                </div>
                <div class="relative">
                    <LockKeyhole
                        class="pointer-events-none absolute top-1/2 left-3 z-10 size-4 -translate-y-1/2 text-[#86968b]"
                        aria-hidden="true"
                    />
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="h-11 rounded-lg border-[#dfe3dc] bg-white pl-10 text-xs shadow-none placeholder:text-[#98a298] focus-visible:border-[#2d6650] focus-visible:ring-[#2d6650]/20"
                    />
                </div>
                <InputError :message="errors.password" />
            </div>

            <Label
                for="remember"
                class="flex items-center gap-2 text-[10px] font-normal text-[#869187]"
            >
                <Checkbox
                    id="remember"
                    name="remember"
                    :tabindex="3"
                    class="size-3.5 rounded border-[#cfd6cf] data-[state=checked]:bg-[#294b3d]"
                />
                Remember me on this device
            </Label>

            <Button
                type="submit"
                class="portal-button mt-1 h-11 w-full justify-between rounded-lg bg-[#294b3d] px-4 text-xs font-semibold text-white hover:bg-[#1e3c30]"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <span class="inline-flex items-center gap-2"
                    ><Spinner v-if="processing" />Log in</span
                ><ArrowRight class="size-4" aria-hidden="true" />
            </Button>
        </div>

        <div class="text-center text-[10px] text-[#6c786f]">
            Don’t have an account?
            <Link
                :href="register()"
                class="font-semibold text-[#111827] underline decoration-[#111827]/50 underline-offset-2 hover:text-[#294b3d]"
                :tabindex="5"
                >Sign Up</Link
            >
        </div>
    </Form>
</template>
