<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator account | Internship Portal</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#f7f5ee] font-sans text-[#20352d] antialiased">
    <header class="bg-[#123f32] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#d8e7c6] text-lg font-bold text-[#123f32]">I</span><span><span class="block text-sm font-semibold tracking-wide">INTERNSHIP PORTAL</span><span class="block text-xs text-white/65">Administrator workspace</span></span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="portal-button rounded-full border border-white/25 px-4 py-2 text-sm text-white hover:bg-white/10">Log out</button></form>
        </div>
    </header>
    <main class="portal-enter mx-auto max-w-5xl px-5 py-12 sm:px-8">
        <section class="portal-card rounded-[28px] bg-[#164c3b] px-7 py-10 text-white sm:px-10">
            <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#d8e7c6]">Administrator portal</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">Welcome, {{ Auth::user()->name }}.</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/75">Your administrator account is active. Student application review tools can be added to this workspace.</p>
        </section>
    </main>
</body>
</html>
