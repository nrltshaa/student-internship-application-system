<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { home, login, register } from '@/routes';
</script>

<template>
    <Head title="Student Internship Portal" />
    <div class="min-h-screen bg-[#f7f5ee] text-[#20352d]">
        <header class="bg-[#123f32] text-white">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-5 sm:px-10"
            >
                <Link :href="home()" class="flex items-center gap-3">
                    <span
                        class="grid size-10 place-items-center rounded-xl bg-[#d8e7c6] text-lg font-bold text-[#123f32]"
                        >I</span
                    >
                    <span
                        ><span class="block text-sm font-semibold tracking-wide"
                            >INTERNSHIP PORTAL</span
                        ><span class="block text-xs text-white/65"
                            >Student workspace</span
                        ></span
                    >
                </Link>
                <nav class="flex items-center gap-2 sm:gap-4">
                    <Link
                        :href="login()"
                        class="rounded-full px-4 py-2 text-sm font-medium text-white/90 hover:bg-white/10"
                        >Log in</Link
                    >
                    <Link
                        :href="register()"
                        class="rounded-full bg-[#d8e7c6] px-5 py-2.5 text-sm font-semibold text-[#123f32] hover:bg-white"
                        >Create account</Link
                    >
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-10 sm:px-10 sm:py-14">
            <section
                class="relative isolate overflow-hidden rounded-[32px] bg-[#164c3b] px-7 py-12 text-white sm:px-12 sm:py-16 lg:px-16"
            >
                <div
                    class="absolute -top-24 -right-16 -z-10 size-[420px] rounded-full border-[56px] border-white/5"
                ></div>
                <div
                    class="absolute top-16 right-20 -z-10 hidden h-56 w-56 rotate-12 rounded-[48px] bg-[#d8e7c6]/10 lg:block"
                ></div>
                <div class="max-w-2xl">
                    <p
                        class="text-xs font-semibold tracking-[.24em] text-[#d8e7c6] uppercase"
                    >
                        Your next step starts here
                    </p>
                    <h1
                        class="mt-5 text-4xl leading-tight font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                    >
                        Find your path.<br />Track your progress.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-white/75">
                        Keep every internship application organised and follow
                        its review status from one simple student workspace.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link
                            :href="register()"
                            class="rounded-full bg-[#d8e7c6] px-6 py-3 text-sm font-semibold text-[#123f32] shadow-sm hover:bg-white"
                            >Get started</Link
                        >
                        <Link
                            :href="login()"
                            class="rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10"
                            >I already have an account</Link
                        >
                    </div>
                </div>
                <div
                    class="mt-12 grid gap-3 sm:grid-cols-3 lg:absolute lg:right-10 lg:bottom-10 lg:mt-0 lg:w-[430px]"
                >
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm"
                    >
                        <span class="text-xl">01</span>
                        <p class="mt-2 text-sm font-medium">
                            Add an application
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm"
                    >
                        <span class="text-xl">02</span>
                        <p class="mt-2 text-sm font-medium">
                            Update pending details
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm"
                    >
                        <span class="text-xl">03</span>
                        <p class="mt-2 text-sm font-medium">
                            Check your status
                        </p>
                    </div>
                </div>
            </section>
            <section class="grid gap-5 py-9 sm:grid-cols-3">
                <article
                    class="rounded-2xl border border-[#e7e5dc] bg-white p-6"
                >
                    <span
                        class="text-xs font-semibold tracking-widest text-[#6b8878] uppercase"
                        >Organise</span
                    >
                    <h2 class="mt-3 text-lg font-semibold">
                        One clear application list
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-[#718078]">
                        See company, position, date and review status together.
                    </p>
                </article>
                <article
                    class="rounded-2xl border border-[#e7e5dc] bg-white p-6"
                >
                    <span
                        class="text-xs font-semibold tracking-widest text-[#6b8878] uppercase"
                        >Stay flexible</span
                    >
                    <h2 class="mt-3 text-lg font-semibold">
                        Edit while pending
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-[#718078]">
                        Update or remove an application until your faculty
                        reviews it.
                    </p>
                </article>
                <article
                    class="rounded-2xl border border-[#e7e5dc] bg-white p-6"
                >
                    <span
                        class="text-xs font-semibold tracking-widest text-[#6b8878] uppercase"
                        >Stay informed</span
                    >
                    <h2 class="mt-3 text-lg font-semibold">
                        Follow every decision
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-[#718078]">
                        Check whether an application is pending, approved or
                        rejected.
                    </p>
                </article>
            </section>
        </main>
        <footer
            class="mx-auto max-w-7xl px-6 pb-8 text-xs text-[#718078] sm:px-10"
        >
            Student Internship Application System
        </footer>
    </div>
</template>
