@csrf
@if($application)
    @method('PUT')
@endif
@php($compact = $compact ?? false)
<div class="grid {{ $compact ? 'gap-3 lg:grid-cols-3' : 'gap-5' }} sm:grid-cols-2">
    <div class="sm:col-span-2 {{ $compact ? 'lg:col-span-3' : '' }}">
        <label for="company_name" class="mb-{{ $compact ? '1.5' : '2' }} block text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-[#304238]">Company name</label>
        <input id="company_name" name="company_name" type="text" required maxlength="255" value="{{ old('company_name', $application?->company_name) }}" placeholder="e.g. Northstar Digital Sdn. Bhd." class="w-full {{ $compact ? 'rounded-lg px-3 py-2.5 text-xs' : 'rounded-xl px-4 py-3 text-sm' }} border-[#dcded5] bg-white text-[#20352d] shadow-sm placeholder:text-[#a1aaa4] focus:border-[#367455] focus:ring-[#367455]">
        @error('company_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="position" class="mb-{{ $compact ? '1.5' : '2' }} block text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-[#304238]">Internship position</label>
        <input id="position" name="position" type="text" required maxlength="255" value="{{ old('position', $application?->position) }}" placeholder="e.g. Software Developer Intern" class="w-full {{ $compact ? 'rounded-lg px-3 py-2.5 text-xs' : 'rounded-xl px-4 py-3 text-sm' }} border-[#dcded5] bg-white text-[#20352d] shadow-sm placeholder:text-[#a1aaa4] focus:border-[#367455] focus:ring-[#367455]">
        @error('position')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="state" class="mb-{{ $compact ? '1.5' : '2' }} block text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-[#304238]">State</label>
        <input id="state" name="state" type="text" required maxlength="255" value="{{ old('state', $application?->state) }}" placeholder="e.g. Selangor" class="w-full {{ $compact ? 'rounded-lg px-3 py-2.5 text-xs' : 'rounded-xl px-4 py-3 text-sm' }} border-[#dcded5] bg-white text-[#20352d] shadow-sm placeholder:text-[#a1aaa4] focus:border-[#367455] focus:ring-[#367455]">
        @error('state')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="application_date" class="mb-{{ $compact ? '1.5' : '2' }} block text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-[#304238]">Application date</label>
        <input id="application_date" name="application_date" type="date" required value="{{ old('application_date', $application?->application_date?->format('Y-m-d')) }}" class="w-full {{ $compact ? 'rounded-lg px-3 py-2.5 text-xs' : 'rounded-xl px-4 py-3 text-sm' }} border-[#dcded5] bg-white text-[#20352d] shadow-sm focus:border-[#367455] focus:ring-[#367455]">
        @error('application_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2 {{ $compact ? 'lg:col-span-3' : '' }}">
        <label for="remarks" class="mb-{{ $compact ? '1.5' : '2' }} block text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-[#304238]">Remarks <span class="font-normal text-[#89938d]">(optional)</span></label>
        <textarea id="remarks" name="remarks" rows="{{ $compact ? 3 : 4 }}" placeholder="Add a note to help you remember this application." class="w-full resize-y {{ $compact ? 'rounded-lg px-3 py-2.5 text-xs' : 'rounded-xl px-4 py-3 text-sm' }} border-[#dcded5] bg-white text-[#20352d] shadow-sm placeholder:text-[#a1aaa4] focus:border-[#367455] focus:ring-[#367455]">{{ old('remarks', $application?->remarks) }}</textarea>
        @error('remarks')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>
<div class="mt-{{ $compact ? '3' : '5' }} flex items-center gap-2.5 rounded-xl bg-[#fff0e5] px-4 py-3 text-[11px] leading-5 text-[#9c5622]">
        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        <span>{{ $application ? 'This application will remain Pending until it is reviewed.' : 'Your application will be saved with the initial status Pending.' }}</span>
</div>
<div class="mt-{{ $compact ? '4' : '7' }} flex flex-wrap items-center gap-2 border-t border-[#efeee8] pt-{{ $compact ? '4' : '6' }}">
    <button type="submit" class="portal-button {{ $compact ? 'rounded-lg' : 'rounded-full' }} bg-[#164c3b] px-{{ $compact ? '5' : '6' }} py-{{ $compact ? '2.5' : '3' }} text-{{ $compact ? 'xs' : 'sm' }} font-semibold text-white shadow-sm hover:bg-[#0f382c]">{{ $submitLabel }}</button>
    <a href="{{ route('internship.index') }}" class="portal-button {{ $compact ? 'rounded-lg border border-[#e2e5dc] bg-white px-4 py-2.5 text-xs' : 'rounded-full px-5 py-3 text-sm' }} font-semibold text-[#59675e] hover:bg-[#f3f4ee]">Cancel</a>
</div>
