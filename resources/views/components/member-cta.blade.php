@props(['variant' => 'card'])
{{-- "Skip the wait" prompt for visitors without a membership. Renders nothing for members or when no plans are on offer. --}}
@if (\App\Support\Membership::shouldPitch())
    @php($from = \App\Support\Membership::fromPrice())
    @if ($variant === 'inline')
        <p {{ $attributes->merge(['class' => 'text-sm text-muted']) }}>
            <x-ui-icon name="bolt" class="mr-1 inline size-4 text-brand"/>Members skip the countdown and the ads.
            <a href="{{ route('membership') }}" class="font-semibold text-brand hover:underline">See membership</a>
        </p>
    @elseif ($variant === 'strip')
        <a href="{{ route('membership') }}" {{ $attributes->merge(['class' => 'group flex items-center gap-3 rounded-lg bg-brand-soft px-4 py-2.5 text-sm']) }}>
            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand text-brand-ink"><x-ui-icon name="bolt" class="size-4"/></span>
            <span class="min-w-0 flex-1"><strong class="font-semibold">Members skip this page.</strong>
                <span class="text-muted">Instant downloads, no ads @if ($from)· from {{ $from }}@endif</span></span>
            <span class="shrink-0 font-semibold text-brand group-hover:underline">Go premium</span>
        </a>
    @else
        <aside {{ $attributes->merge(['class' => 'rounded-[var(--r-panel)] border border-brand/30 bg-brand-soft p-5']) }} aria-label="Membership">
            <p class="flex items-center gap-2 font-display text-lg font-semibold">
                <x-ui-icon name="bolt" class="size-5 text-brand"/> Skip the wait next time
            </p>
            <ul class="mt-3 space-y-1.5 text-sm">
                <li class="flex gap-2"><x-ui-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand"/>Downloads start instantly</li>
                <li class="flex gap-2"><x-ui-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand"/>No ads on any page</li>
                <li class="flex gap-2"><x-ui-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand"/>Cancel any time</li>
            </ul>
            <a href="{{ route('membership') }}" class="btn-quiet mt-4 w-full justify-center border-brand/40 font-semibold text-brand">
                See membership @if ($from)<span class="font-normal text-muted">from {{ $from }}</span>@endif
            </a>
        </aside>
    @endif
@endif
