@extends('layouts.student')

@section('title', 'My Internship Applications | Internship Portal')

@section('content')
    @php
        $totalCount = $applications->count();
        $pendingCount = $applications->where('status', 'Pending')->count();
        $approvedCount = $applications->where('status', 'Approved')->count();
        $rejectedCount = $applications->where('status', 'Rejected')->count();
        $pendingWidth = $totalCount ? ($pendingCount / $totalCount) * 100 : 0;
        $approvedWidth = $totalCount ? ($approvedCount / $totalCount) * 100 : 0;
        $rejectedWidth = $totalCount ? ($rejectedCount / $totalCount) * 100 : 0;
    @endphp

    <section class="portal-card relative mb-6 grid min-h-[190px] overflow-hidden rounded-[24px] bg-[#294b3d] p-5 text-white sm:min-h-[205px] sm:grid-cols-[1fr_38%] sm:items-center sm:gap-6 sm:p-7 lg:p-8">
        <div class="relative z-10 py-2">
            <p class="mb-3 flex items-center gap-2 text-[9px] font-medium uppercase tracking-wide text-white/80"><span class="h-px w-5 bg-[#edb48d]"></span>Student dashboard</p>
            <h1 class="text-3xl font-semibold leading-[1.12] tracking-tight sm:text-[34px]">Your next chapter<span class="text-[#efb58f]">.</span><br><span class="font-serif font-normal italic">Taking shape.</span></h1>
            <p class="mt-3 text-[11px] leading-5 text-white/75">Your internship journey, all in one place.</p>
        </div>
        <div class="portal-image relative mt-3 hidden h-[160px] overflow-hidden rounded-[18px] bg-[#345849] sm:mt-0 sm:block lg:h-[165px]">
            <img src="{{ asset('images/internpic.png') }}" alt="Students preparing for their internship journey" class="absolute inset-0 size-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#102d23]/35 via-transparent to-transparent"></div>
            <span class="absolute right-3 top-3 grid size-8 place-items-center rounded-full bg-[#f2b58e] text-[#214536]" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
            <span class="absolute bottom-3 left-3 rounded-full bg-[#168b7c] px-3 py-1.5 text-[8px] font-medium text-white">Real experience. Real possibilities.</span>
        </div>
    </section>

    @if(session('success'))
        <div role="status" class="mb-5 rounded-xl border border-[#b7d7bd] bg-[#e8f4e8] px-4 py-3 text-xs font-medium text-[#24583d]">{{ session('success') }}</div>
    @endif

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_235px] xl:grid-cols-[minmax(0,1fr)_260px]">
        <section class="min-w-0">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-[#294b3d]">My Internship Applications</h2>
                    <p class="mt-1 text-[10px] text-[#839087]">Keep track of your applications and their status.</p>
                </div>
                <a href="{{ route('internship.create') }}" class="portal-button inline-flex items-center gap-2 rounded-lg bg-[#294b3d] px-4 py-2.5 text-[10px] font-semibold text-white transition hover:bg-[#1e3c30]">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>New Application
                </a>
            </div>

            <div class="space-y-3">
                @forelse($applications as $application)
                    <article class="portal-card rounded-[16px] border border-[#e6e4db] bg-[#fffefa] p-3.5 sm:p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-[11px] bg-[#fff0e5] text-[9px] font-semibold uppercase text-[#294b3d]">{{ strtoupper(substr($application->company_name, 0, 3)) }}</span>
                                <div class="min-w-0">
                                    <h3 class="truncate text-[13px] font-semibold text-[#294b3d]">{{ $application->company_name }}</h3>
                                    <p class="mt-1 truncate text-[10px] text-[#839087]">Position: {{ $application->position }}</p>
                                </div>
                            </div>
                            <span @class(['inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[9px] font-semibold', 'bg-[#fff1e5] text-[#a95818]' => $application->status === 'Pending', 'bg-[#e8f4ef] text-[#168b7c]' => $application->status === 'Approved', 'bg-[#fae9e6] text-[#a34236]' => $application->status === 'Rejected'])>
                                @if($application->status === 'Pending')
                                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                @elseif($application->status === 'Approved')
                                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                                @else
                                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg>
                                @endif
                                {{ $application->status }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#f0eee7] pt-3">
                            <div class="flex min-w-0 flex-wrap gap-x-4 gap-y-1 text-[9px] text-[#839087]">
                                <span>Location: {{ $application->state }}</span>
                                <span>Applied: {{ \Illuminate\Support\Carbon::parse($application->application_date)->format('d M Y') }}</span>
                                @if($application->remarks)<span class="max-w-full truncate">{{ $application->remarks }}</span>@endif
                            </div>
                            @if($application->status === 'Pending')
                                <div class="flex shrink-0 items-center gap-2">
                                    <a href="{{ route('internship.edit', $application) }}" class="portal-button inline-flex items-center gap-1.5 rounded-md border border-[#dfe5dc] px-2.5 py-1.5 text-[9px] font-medium text-[#294b3d] hover:bg-[#f4f6f0]">
                                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m14 6 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg>Edit
                                    </a>
                                    <form id="delete-application-form-{{ $application->id }}" action="{{ route('internship.destroy', $application) }}" method="POST" class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                    <button type="button" onclick="document.getElementById('delete-application-dialog-{{ $application->id }}').showModal()" class="portal-button inline-flex items-center gap-1.5 rounded-md bg-[#fff0e9] px-2.5 py-1.5 text-[9px] font-medium text-[#b84d35] hover:bg-[#ffe4d8]">
                                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>Delete
                                    </button>
                                    <dialog id="delete-application-dialog-{{ $application->id }}" class="portal-dialog" aria-labelledby="delete-application-title-{{ $application->id }}" aria-describedby="delete-application-description-{{ $application->id }}">
                                        <section class="rounded-2xl border border-[#e7e5dc] bg-[#fffefa] p-5 text-[#294b3d] shadow-2xl sm:p-6">
                                            <span class="grid size-10 place-items-center rounded-xl bg-[#fff0e9] text-[#b84d35]" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></span>
                                            <h2 id="delete-application-title-{{ $application->id }}" class="mt-4 text-base font-semibold">Delete this application?</h2>
                                            <p id="delete-application-description-{{ $application->id }}" class="mt-2 text-xs leading-5 text-[#718078]">Are you sure you want to delete <strong class="font-semibold text-[#294b3d]">{{ $application->company_name }}</strong>? This action cannot be undone.</p>
                                            <div class="mt-5 flex justify-end gap-2">
                                                <form method="dialog"><button type="submit" class="portal-button rounded-lg border border-[#dfe5dc] bg-white px-3.5 py-2 text-[10px] font-semibold text-[#59675e]">Cancel</button></form>
                                                <button type="submit" form="delete-application-form-{{ $application->id }}" class="portal-button rounded-lg bg-[#b84d35] px-3.5 py-2 text-[10px] font-semibold text-white hover:bg-[#9e3f2b]">Delete application</button>
                                            </div>
                                        </section>
                                    </dialog>
                                </div>
                            @else
                                <span class="shrink-0 text-[9px] text-[#839087]">Read-only</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <article class="portal-card rounded-[16px] border border-[#e6e4db] bg-[#fffefa] px-5 py-10 text-center">
                        <span class="mx-auto grid size-11 place-items-center rounded-xl bg-[#edf3e8] text-[#294b3d]" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg></span>
                        <h3 class="mt-3 text-sm font-semibold text-[#294b3d]">No applications yet</h3>
                        <p class="mx-auto mt-1 max-w-sm text-[10px] leading-5 text-[#839087]">Create your first internship application to start tracking your progress.</p>
                        <a href="{{ route('internship.create') }}" class="portal-button mt-4 inline-flex rounded-lg bg-[#294b3d] px-4 py-2.5 text-[10px] font-semibold text-white hover:bg-[#1e3c30]">Create application</a>
                    </article>
                @endforelse
            </div>
        </section>

        <aside class="portal-card rounded-[18px] bg-[#edf4f0] p-5 lg:self-start">
            <p class="text-[8px] font-semibold uppercase tracking-wide text-[#168b7c]">Your journey at a glance</p>
            <div class="mt-3 flex items-center gap-3">
                <span class="font-serif text-[48px] leading-none text-[#294b3d]">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="text-[10px] leading-4 text-[#52675c]">Applications<br>submitted</span>
            </div>
            <div class="mt-4 flex h-1.5 overflow-hidden rounded-full bg-white">
                <span class="bg-[#efb58f]" style="width: {{ $pendingWidth }}%"></span>
                <span class="bg-[#168b7c]" style="width: {{ $approvedWidth }}%"></span>
                <span class="bg-[#b96558]" style="width: {{ $rejectedWidth }}%"></span>
            </div>
            <dl class="mt-4 space-y-2.5 border-b border-[#dce7e1] pb-4 text-[9px] text-[#52675c]">
                <div class="flex items-center justify-between"><dt class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#efb58f]"></span>Pending</dt><dd class="font-semibold">{{ $pendingCount }}</dd></div>
                <div class="flex items-center justify-between"><dt class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#168b7c]"></span>Approved</dt><dd class="font-semibold">{{ $approvedCount }}</dd></div>
                @if($rejectedCount > 0)
                    <div class="flex items-center justify-between"><dt class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#b96558]"></span>Rejected</dt><dd class="font-semibold">{{ $rejectedCount }}</dd></div>
                @endif
            </dl>
            <p class="mt-4 font-serif text-[18px] italic text-[#294b3d]">Every step counts.</p>
            <p class="mt-1 text-[9px] text-[#839087]">Big ambitions. Bright beginnings.</p>
        </aside>
    </div>
@endsection
