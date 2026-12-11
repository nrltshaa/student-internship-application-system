<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Internship Portal')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#f7f3e9] font-sans text-[#294b3d] antialiased">
    <div class="mx-auto flex min-h-screen max-w-[1500px] flex-col px-5 sm:px-8 lg:px-12">
        <header class="flex items-center justify-between gap-4 py-5 sm:py-6">
            <a href="{{ route('internship.index') }}" class="flex items-center gap-3 no-underline" aria-label="Student portal home">
                <span class="grid size-9 place-items-center rounded-lg bg-[#294b3d] text-white">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/><path d="M6.5 11.1v5.1c3.3 2.4 7.7 2.4 11 0v-5.1M21.5 9v6"/></svg>
                </span>
                <span class="leading-tight"><span class="block text-sm font-semibold">Internship Application</span><span class="mt-1 block text-[9px] tracking-wide text-[#839087]">SYSTEM</span></span>
            </a>
            <nav class="flex items-center gap-3 sm:gap-5" aria-label="Student navigation">
                <span class="hidden items-center gap-2 text-[9px] font-semibold uppercase tracking-wide text-[#168b7c] sm:inline-flex"><span class="size-1.5 rounded-full bg-[#168b7c]"></span>Student portal</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#edf2ed] px-3 py-2 text-[10px] font-semibold text-[#294b3d]">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/><path d="M6.5 11.1v5.1c3.3 2.4 7.7 2.4 11 0v-5.1M21.5 9v6"/></svg>Student
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="portal-button inline-flex items-center gap-1.5 rounded-lg border border-[#dfe5dc] bg-white/70 px-3 py-2 text-[10px] font-semibold text-[#294b3d] transition hover:bg-white">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>Log out
                    </button>
                </form>
            </nav>
        </header>

        <main class="portal-enter flex-1 pb-8 pt-2 sm:pt-3">
            @yield('content')
        </main>

        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-[#e7e3d8] py-5 text-[9px] font-medium text-[#839087]">
            <span>© 2026 Internship Application System</span>
            <span class="flex items-center gap-2 uppercase tracking-wide">Learn. Connect. Grow.<span class="flex gap-1"><i class="size-1.5 rounded-full bg-[#efb58f]"></i><i class="size-1.5 rounded-full bg-[#c8b9f4]"></i><i class="size-1.5 rounded-full bg-white ring-1 ring-[#d9dfd5]"></i></span></span>
        </footer>
    </div>
</body>
</html>
