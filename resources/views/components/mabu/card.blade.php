@props(['title', 'description' => null, 'icon' => null])

<section class="bg-[#EEF2F8] p-2 rounded-[28px]">
    <div class="bg-white rounded-[20px] border border-[#0B1220]/[0.08] p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between gap-3 pb-3.5 border-b border-[#0B1220]/[0.07]">
            <div>
                <h2 class="font-heading text-base font-semibold text-ink tracking-tight">{{ $title }}</h2>
                @if ($description)
                    <p class="text-xs text-muted mt-0.5">{{ $description }}</p>
                @endif
            </div>

            @if ($icon)
                <span class="w-9 h-9 rounded-xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                </span>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
