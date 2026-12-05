{{--
    Aubergine: split page. The timer, button and plans sit in a column that stays in view
    on the left; the ads run down a scrolling column on the right. Phones stack them.
--}}
@php($size = $link->file_size ?? $item->file_size)
<div class="mx-auto max-w-7xl">
    <x-ad-slot zone="download_countdown_top" :category="$item->category_id" :label="true" class="mb-8"/>

    <div class="grid gap-8 lg:grid-cols-[minmax(0,26rem)_minmax(0,1fr)] lg:items-start">
        <div class="space-y-5 lg:sticky lg:top-4">
            <section class="panel p-6 text-center sm:p-8" data-countdown="{{ $seconds }}" aria-live="polite">
                <p class="text-sm text-muted">{{ $link->label }}</p>
                <h1 class="mt-1 text-2xl font-semibold leading-tight">{{ $item->title }}</h1>
                <p class="mt-1 text-sm text-muted">@if ($item->version)v{{ $item->version }}@endif @if ($size) · {{ $size }}@endif</p>

                {{-- A ring that fills as the seconds run down --}}
                <div data-conic class="conic-ring mx-auto mt-7 grid size-44 place-items-center rounded-full p-2" role="presentation">
                    <div class="grid size-full place-items-center rounded-full bg-surface">
                        <div data-waiting>
                            <span data-seconds class="block text-6xl font-semibold leading-none tabular-nums">{{ $seconds }}</span>
                            <span class="mt-1 block text-sm text-muted">seconds</span>
                        </div>
                        <span data-ready hidden class="text-brand"><x-ui-icon name="download" class="size-14"/></span>
                    </div>
                </div>

                <p data-waiting class="mt-6 text-sm text-muted">Keep this tab open. Your button appears here.</p>
                @include('items.countdown._ready', ['class' => 'mt-6', 'wide' => true])

                <div class="mt-6 border-t border-rule pt-4">@include('items.countdown._report-link')</div>
            </section>

            <x-member-cta variant="spotlight"/>
        </div>

        <section aria-label="From our sponsors" class="min-w-0">
            <p class="ad-label">From our sponsors</p>
            <div class="grid justify-items-center gap-6 xl:grid-cols-2">
                <x-ad-slot zone="download_below_button" :category="$item->category_id"/>
                <x-ad-slot zone="download_below_button_2" :category="$item->category_id" class="hidden md:flex"/>
                <x-ad-slot zone="download_rail" :category="$item->category_id" class="xl:row-span-2"/>
                <x-ad-slot zone="download_grid_3" :category="$item->category_id"/>
                <x-ad-slot zone="download_countdown_main" :category="$item->category_id" class="hidden md:flex"/>
            </div>
            <div class="mt-8 space-y-6">
                @include('items.countdown._other-links')
            </div>
        </section>
    </div>

    <x-ad-slot zone="download_countdown_bottom" :category="$item->category_id" :label="true" class="mt-8"/>
</div>
