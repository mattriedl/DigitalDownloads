<?php

namespace App\Support;

use App\Models\Plan;
use Illuminate\Support\Collection;

/** What the site can offer visitors who aren't members (for the "skip the wait" prompts). */
class Membership
{
    public const PERK_LABELS = [
        'no_countdown' => 'Download instantly, no countdown',
        'no_ads' => 'No ads anywhere on the site',
        'priority_downloads' => 'Priority downloads',
        'members_only_items' => 'Members-only downloads',
    ];

    /** Plans on offer, cheapest first; empty when memberships are switched off. */
    public static function plans(): Collection
    {
        if (! setting('memberships_enabled')) {
            return collect();
        }

        return once(fn () => Plan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get());
    }

    /** Show the prompt to this visitor? Members and sites without plans never see it. */
    public static function shouldPitch(): bool
    {
        return self::plans()->isNotEmpty() && ! auth()->user()?->isMember();
    }

    /** "$4.99/month" for the cheapest plan, as a monthly figure when a yearly plan is cheaper per month. */
    public static function fromPrice(): ?string
    {
        $cheapest = self::plans()->sortBy(fn (Plan $p) => $p->interval === 'year' ? $p->price / 12 : $p->price)->first();
        if (! $cheapest) {
            return null;
        }
        $monthly = $cheapest->interval === 'year' ? $cheapest->price / 12 : (float) $cheapest->price;

        return self::money($monthly, $cheapest->currency).'/month';
    }

    public static function money(float $amount, string $currency = 'USD'): string
    {
        $symbol = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'CAD' => 'CA$', 'AUD' => 'A$'][strtoupper($currency)] ?? strtoupper($currency).' ';

        return $symbol.number_format($amount, 2);
    }
}
