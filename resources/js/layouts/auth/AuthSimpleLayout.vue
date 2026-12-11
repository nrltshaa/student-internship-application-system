<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    CircleHelp,
    GraduationCap,
    ShieldCheck,
    Sparkles,
} from '@lucide/vue';
import { home } from '@/routes';
import { selectedAuthRole } from '@/lib/authRole';

const props = defineProps<{
    title?: string;
    description?: string;
}>();

const isLogin = computed(() => /log in|welcome back/i.test(props.title ?? ''));
const isRegistration = computed(() =>
    /create an account/i.test(props.title ?? ''),
);
const showRoleSelector = computed(() => isLogin.value || isRegistration.value);
</script>

<template>
    <div class="min-h-screen bg-[#f7f3e9] p-2 text-[#2c493d] sm:p-4">
        <div
            class="portal-enter mx-auto grid min-h-[calc(100vh-1rem)] max-w-[1600px] grid-cols-1 gap-8 rounded-[4px] bg-[#f7f3e9] p-4 sm:min-h-[calc(100vh-2rem)] sm:p-5 lg:grid-cols-2 lg:gap-12 lg:p-5"
        >
            <section class="flex min-w-0 flex-col">
                <div
                    class="flex min-h-[280px] flex-col justify-between rounded-t-[22px] bg-[#294b3d] px-7 py-7 text-white sm:px-8 sm:py-8 lg:min-h-[290px]"
                >
                    <div class="flex items-center gap-3">
                        <span
                            class="grid size-9 place-items-center rounded-lg bg-white text-[#294b3d]"
                        >
                            <svg
                                class="size-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z" />
                                <path
                                    d="M6.5 11.1v5.1c3.3 2.4 7.7 2.4 11 0v-5.1M21.5 9v6"
                                />
                            </svg>
                        </span>
                        <Link
                            :href="home()"
                            class="leading-tight text-white no-underline"
                        >
                            <span class="block text-sm font-semibold"
                                >Internship Application</span
                            >
                            <span
                                class="mt-1 block text-[9px] tracking-wide text-white/75"
                                >SYSTEM</span
                            >
                        </Link>
                    </div>
                    <div>
                        <p
                            class="mb-3 flex items-center gap-2 text-[9px] font-medium tracking-wide text-white/80 uppercase"
                        >
                            <span
                                class="inline-block h-px w-5 bg-[#edb48d]"
                            ></span>
                            Big ambitions. Bright beginnings.
                        </p>
                        <h2
                            class="text-4xl leading-[1.08] font-semibold tracking-tight sm:text-5xl"
                        >
                            Your next chapter<span class="text-[#efb58f]"
                                >.</span
                            ><br /><span class="font-serif font-normal italic"
                                >Starts here.</span
                            >
                        </h2>
                        <p
                            class="mt-4 max-w-md text-xs leading-5 text-white/80 sm:text-sm"
                        >
                            Turn what you’re learning into what you’ll
                            become.<br class="hidden sm:block" />
                            Your internship journey, all in one place.
                        </p>
                    </div>
                </div>
                <div
                    class="portal-image relative min-h-[190px] flex-1 overflow-hidden rounded-b-[22px] bg-[#d7ddce] sm:min-h-[230px] lg:min-h-[220px]"
                >
                    <img
                        src="/images/internpic.png"
                        alt="Internship students"
                        class="absolute inset-0 h-full w-full object-cover object-center"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#102d23]/45 via-transparent to-transparent"
                    ></div>
                    <span
                        class="portal-card absolute top-5 right-5 grid size-9 place-items-center rounded-full bg-[#f2b58e] text-[#214536]"
                        aria-hidden="true"
                        ><ArrowUpRight class="size-5"
                    /></span>
                    <span
                        class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-full bg-[#168b7c] px-3 py-2 text-[10px] font-medium text-white shadow"
                        ><Sparkles class="size-3.5" aria-hidden="true" /> Real
                        experience. Real possibilities.</span
                    >
                </div>
                <div
                    class="flex items-center justify-between px-4 py-3 text-[9px] font-medium tracking-wide text-[#829087] uppercase"
                >
                    <span>Learn. Connect. Grow.</span
                    ><span class="flex gap-1.5" aria-hidden="true"
                        ><i class="size-1.5 rounded-full bg-[#efb58f]"></i
                        ><i class="size-1.5 rounded-full bg-[#efb58f]/60"></i
                        ><i class="size-1.5 rounded-full bg-[#efb58f]/35"></i
                    ></span>
                </div>
            </section>

            <section
                class="flex min-w-0 flex-col justify-between px-2 sm:px-8 lg:px-10 xl:px-16"
                :class="isRegistration ? 'py-2 lg:py-2' : 'py-3 lg:py-5'"
            >
                <div
                    class="flex items-center justify-between text-[9px] font-medium tracking-wide text-[#168b7c] uppercase"
                >
                    <span class="flex items-center gap-2"
                        ><span
                            class="size-1.5 rounded-full bg-[#168b7c]"
                        ></span>
                        Student &amp; Administrator Portal</span
                    >
                    <button
                        type="button"
                        class="grid size-7 place-items-center rounded-full text-[#75847a] hover:bg-[#e9e7dd]"
                        aria-label="Help"
                    >
                        <CircleHelp class="size-4" />
                    </button>
                </div>

                <div
                    class="mx-auto w-full max-w-[430px]"
                    :class="isRegistration ? 'my-3' : 'my-10 lg:my-8'"
                >
                    <p
                        class="text-[9px] font-semibold tracking-wide text-[#168b7c] uppercase"
                    >
                        A step towards your future
                    </p>
                    <h1
                        class="mt-2 text-3xl font-semibold tracking-tight text-[#294b3d] sm:text-[32px]"
                    >
                        {{ title }}
                    </h1>
                    <p class="mt-2 text-xs leading-5 text-[#879187]">
                        {{ description }}
                    </p>

                    <div
                        v-if="showRoleSelector"
                        :class="isRegistration ? 'mt-4' : 'mt-6'"
                    >
                        <p
                            class="mb-2 text-[10px] font-semibold text-[#30493e]"
                        >
                            {{ isLogin ? 'Log in as' : 'Create account as' }}
                        </p>
                        <div
                            class="grid grid-cols-2 gap-1 rounded-lg bg-white p-1"
                        >
                            <button
                                type="button"
                                @click="selectedAuthRole = 'student'"
                                :aria-pressed="selectedAuthRole === 'student'"
                                :class="[
                                    'flex h-9 items-center justify-center gap-2 rounded-md text-[10px]',
                                    selectedAuthRole === 'student'
                                        ? 'bg-[#dce8e1] font-semibold text-[#294b3d]'
                                        : 'font-medium text-[#718078] hover:bg-[#f7f8f5]',
                                ]"
                            >
                                <GraduationCap
                                    class="size-3.5"
                                    aria-hidden="true"
                                />
                                Student
                            </button>
                            <button
                                type="button"
                                @click="selectedAuthRole = 'admin'"
                                :aria-pressed="selectedAuthRole === 'admin'"
                                :class="[
                                    'flex h-9 items-center justify-center gap-2 rounded-md text-[10px]',
                                    selectedAuthRole === 'admin'
                                        ? 'bg-[#dce8e1] font-semibold text-[#294b3d]'
                                        : 'font-medium text-[#718078] hover:bg-[#f7f8f5]',
                                ]"
                            >
                                <ShieldCheck
                                    class="size-3.5"
                                    aria-hidden="true"
                                />
                                Administrator
                            </button>
                        </div>
                    </div>

                    <div :class="isRegistration ? 'mt-4' : 'mt-6'">
                        <slot />
                    </div>
                </div>

                <footer class="text-center text-[9px] leading-5 text-[#879187]">
                    <p>Your next chapter. A secure start.</p>
                    <p>© 2026 Internship Application System</p>
                </footer>
            </section>
        </div>
    </div>
</template>
