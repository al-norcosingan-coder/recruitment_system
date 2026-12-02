@php
    $isFunctional = !empty($toggle['functional']);
    $isEnabled = !empty($toggle['enabled']);
@endphp
<div class="flex items-start justify-between gap-4 py-3 border-b border-gray-100 last:border-b-0">
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2">
            <p class="text-xs font-bold text-[#0C0D10]">{{ $toggle['label'] }}</p>
            @if($isFunctional)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Simulated UI Toggle
                </span>
            @else
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-500 border border-gray-200">
                    Non-Functional (Backend Phase)
                </span>
            @endif
        </div>
        <p class="text-[11px] text-gray-500 mt-0.5">{{ $toggle['desc'] }}</p>
    </div>

    @if($isFunctional)
        <form method="POST" action="{{ route('hr.settings.toggle') }}" class="shrink-0">
            @csrf
            <input type="hidden" name="toggle_key" value="{{ $key }}">
            <button type="submit"
                    aria-pressed="{{ $isEnabled ? 'true' : 'false' }}"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $isEnabled ? 'bg-[#CC0000]' : 'bg-gray-300' }}">
                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $isEnabled ? 'translate-x-6' : 'translate-x-1' }}"></span>
            </button>
        </form>
    @else
        {{-- Intentionally non-functioning switch: clicking does not toggle state --}}
        <button type="button"
                aria-disabled="true"
                title="Non-functional in frontend UI prototype"
                class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-200 opacity-65 cursor-not-allowed shrink-0">
            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow translate-x-1"></span>
        </button>
    @endif
</div>
