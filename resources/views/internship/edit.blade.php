@extends('layouts.student')

@section('title', 'Edit application | Internship Portal')

@section('content')
    <a href="{{ route('internship.index') }}" class="group mb-3 inline-flex items-center gap-2 text-xs font-medium text-[#557064] hover:text-[#164c3b]"><svg class="size-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg>Back to applications</a>
    <div class="mb-4"><p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#63806f]">Student workspace</p><h1 class="mt-1 text-2xl font-semibold tracking-tight text-[#183d30]">Edit internship application</h1><p class="mt-1 text-xs text-[#718078]">Update the details for {{ $internship->company_name }}.</p></div>
    @if($errors->any())<div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">Please review the highlighted fields and try again.</div>@endif
    <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_260px]">
        <section class="portal-card rounded-[20px] border border-[#e7e5dc] bg-white p-4 shadow-[0_8px_24px_rgba(35,54,43,.04)] sm:p-5">
            <form action="{{ route('internship.update', $internship) }}" method="POST">@include('internship._form', ['application' => $internship, 'submitLabel' => 'Save changes', 'compact' => true])</form>
        </section>
        <aside class="portal-card overflow-hidden rounded-[18px] bg-[#294b3d] p-2.5 text-white">
            <div class="overflow-hidden rounded-[14px] bg-[#294b3d]">
                <div class="portal-image relative h-[145px] overflow-hidden rounded-[12px]">
                    <img src="{{ asset('images/internpic.png') }}" alt="Students walking together on campus" class="size-full object-cover object-center">
                    <span class="absolute bottom-3 left-3 rounded-full bg-[#168b7c] px-3 py-1.5 text-[9px] font-medium text-white">Real experience. Real possibilities.</span>
                    <span class="absolute right-3 top-3 grid size-8 place-items-center rounded-full bg-[#f2b58e] text-[#214536]" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
                </div>
                <div class="px-3 py-3">
                    <p class="text-[8px] font-semibold uppercase tracking-wide text-[#d8e7c6]">Make your next move</p>
                    <h2 class="mt-1.5 text-lg font-semibold leading-tight">Big ambitions.<br><span class="font-serif font-normal italic">Bright beginnings.</span></h2>
                    <p class="mt-1.5 text-[9px] leading-4 text-white/75">Every application is a step towards what you’ll become. Keep your journey taking shape.</p>
                    <div class="mt-2 border-t border-white/10 pt-2 text-[7px] font-medium uppercase tracking-wide text-[#edb48d]">Your next chapter starts with you.</div>
                </div>
            </div>
        </aside>
    </div>
@endsection
