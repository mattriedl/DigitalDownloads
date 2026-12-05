@php
    $r = 54;
    $circumference = round(2 * M_PI * $r, 2);
@endphp
<div class="mx-auto max-w-5xl">
    <x-ad-slot zone="download_countdown_top" :category="$item->category_id" class="mb-6"/>

    <div class="grid items-center gap-6 md:grid-cols-[minmax(0,1fr)_336px]">
        <section class="panel p-6 text-center sm:p-10" data-countdown="{{ $seconds }}" aria-live="polite">
            <p class="text-sm text-muted">{{ $link->label }} for</p>
            <h1 class="mt-1 font-display text-3xl font-bold leading-tight">{{ $item->title }}
                @if ($item->version)<span class="font-sans text-base font-medium text-muted">{{ $item->version }}</span>@endif
            </h1>

            <div class="relative mx-auto mt-8 size-40">
                <svg viewBox="0 0 120 120" class="size-full -rotate-90" aria-hidden="true">
                    <circle cx="60" cy="60" r="{{ $r }}" fill="none" stroke="var(--c-rule)" stroke-width="8"/>
                    <circle data-ring cx="60" cy="60" r="{{ $r }}" fill="none" stroke="var(--c-brand)" stroke-width="8" stroke-linecap="round"
                            stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $circumference }}"
                            style="transition: stroke-dashoffset 1s linear"/>
                </svg>
                <div class="absolute inset-0 grid place-items-center">
                    <span data-waiting class="font-display text-6xl font-bold tabular-nums"><span data-seconds>{{ $seconds }}</span></span>
                    <span data-ready hidden class="text-brand"><x-ui-icon name="download" class="size-14"/></span>
                </div>
            </div>

            <div data-waiting class="mt-6">
                <p class="font-medium">Your download link will be ready in a few seconds.</p>
                <p class="mt-1 text-sm text-muted">Keep this tab open.</p>
            </div>

            @include('items.countdown._ready', ['class' => 'mt-6'])
            <div class="mt-6 border-t border-rule pt-4">
                @include('items.countdown._report-link')
            </div>
        </section>

        <x-ad-slot zone="download_countdown_main" :category="$item->category_id"/>
    </div>

    <x-member-cta variant="compare" :seconds="$seconds" class="mt-6"/>

    <div class="mt-6 space-y-6">
        @include('items.countdown._other-links')
    </div>

    <x-ad-slot zone="download_countdown_bottom" :category="$item->category_id" class="mt-6"/>
</div>
