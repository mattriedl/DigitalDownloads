@props(['variant' => 'card', 'seconds' => null])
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
    @elseif ($variant === 'compare')
        {{-- Midnight: the visitor's wait next to a member's, as two bars --}}
        <aside {{ $attributes->merge(['class' => 'panel grid items-center gap-5 p-5 sm:p-6 md:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)_auto]']) }} aria-label="Membership">
            <div>
                <p class="font-display text-2xl font-bold leading-tight">Waiting is optional</p>
                <p class="mt-1 text-sm text-muted">Members go straight to the file, with no ads on the way.</p>
            </div>
            <dl class="space-y-2.5 text-sm">
                <div class="grid grid-cols-[5.5rem_minmax(0,1fr)_3.5rem] items-center gap-3">
                    <dt class="text-muted">You</dt>
                    <dd class="h-2.5 rounded-full bg-rule"></dd>
                    <dd class="text-right tabular-nums text-muted">{{ $seconds ?? 10 }} sec</dd>
                </div>
                <div class="grid grid-cols-[5.5rem_minmax(0,1fr)_3.5rem] items-center gap-3">
                    <dt class="font-semibold">Members</dt>
                    <dd class="h-2.5 w-3 rounded-full bg-brand"></dd>
                    <dd class="text-right font-semibold text-brand">Instant</dd>
                </div>
            </dl>
            <a href="{{ route('membership') }}" class="btn-quiet justify-self-start border-brand px-5 py-2.5 font-semibold text-brand md:justify-self-end">
                Skip the wait @if ($from)<span class="font-normal text-muted">· {{ $from }}</span>@endif
            </a>
        </aside>
    @elseif ($variant === 'band')
        {{-- Sage: a full-width band with a serif headline, the perks in a row and the price --}}
        <aside {{ $attributes->merge(['class' => 'grid items-center gap-4 rounded-[var(--r-panel)] bg-brand px-6 py-5 text-brand-ink md:grid-cols-[auto_minmax(0,1fr)_auto] md:gap-8 md:px-8']) }} aria-label="Membership">
            <p class="font-display text-2xl font-semibold leading-tight">Members don’t wait.</p>
            <ul class="flex flex-wrap gap-x-5 gap-y-1 text-sm opacity-90">
                <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4"/>Instant downloads</li>
                <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4"/>No ads anywhere</li>
                <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4"/>Cancel any time</li>
            </ul>
            <a href="{{ route('membership') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-surface px-5 py-2.5 font-semibold text-brand hover:opacity-90">
                Join @if ($from)<span class="font-normal text-muted">from {{ $from }}</span>@endif
            </a>
        </aside>
    @elseif ($variant === 'spotlight')
        {{-- Aubergine: the plans themselves, priced, under the timer --}}
        @php($plans = \App\Support\Membership::plans()->take(2))
        <aside {{ $attributes->merge(['class' => 'grid items-center gap-4 rounded-[var(--r-panel)] border border-rule bg-raised p-5 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]']) }} aria-label="Membership">
            <div>
                <p class="font-display text-lg font-semibold">Done waiting? Go premium.</p>
                <p class="mt-1 text-sm text-muted">Instant downloads and no ads on any page.</p>
                <a href="{{ route('membership') }}" class="mt-2 inline-flex text-sm font-semibold text-brand hover:underline">Compare plans</a>
            </div>
            <div class="grid gap-2 {{ $plans->count() > 1 ? 'grid-cols-2' : '' }}">
                @foreach ($plans as $plan)
                    <a href="{{ route('membership') }}" class="rounded-lg border px-3 py-2.5 transition-colors hover:border-brand {{ $plan->interval === 'year' ? 'border-brand/60 bg-brand-soft' : 'border-rule bg-surface' }}">
                        <span class="block text-xs text-muted">{{ $plan->interval === 'year' ? 'Yearly · best value' : 'Monthly' }}</span>
                        <span class="block font-display text-lg font-semibold">{{ \App\Support\Membership::money((float) $plan->price, $plan->currency) }}<span class="text-sm font-normal text-muted">/{{ $plan->interval === 'year' ? 'yr' : 'mo' }}</span></span>
                    </a>
                @endforeach
            </div>
        </aside>
    @else
        {{-- Studio: headline and perks on the left, the button on the right; stacks on phones --}}
        <aside {{ $attributes->merge(['class' => 'grid items-center gap-4 rounded-[var(--r-panel)] border border-brand/30 bg-brand-soft px-5 py-4 sm:grid-cols-[minmax(0,1fr)_auto]']) }} aria-label="Membership">
            <div class="min-w-0">
                <p class="flex items-center gap-2 font-display text-lg font-semibold">
                    <x-ui-icon name="bolt" class="size-5 text-brand"/> Skip the wait next time
                </p>
                <ul class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                    <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4 text-brand"/>Downloads start instantly</li>
                    <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4 text-brand"/>No ads on any page</li>
                    <li class="flex items-center gap-1.5"><x-ui-icon name="check" class="size-4 text-brand"/>Cancel any time</li>
                </ul>
            </div>
            <a href="{{ route('membership') }}" class="btn-quiet border-brand bg-surface px-5 py-2.5 font-semibold text-brand">
                See membership @if ($from)<span class="font-normal text-muted">from {{ $from }}</span>@endif
            </a>
        </aside>
    @endif
@endif
