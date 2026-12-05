<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\AdZone;
use App\Models\Item;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Settings;
use Database\Seeders\DefaultsSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemesTest extends TestCase
{
    use RefreshDatabase;

    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DefaultsSeeder::class, DemoSeeder::class]);
        $this->item = Item::published()->has('links')->firstOrFail();
    }

    private function useTheme(string $theme): void
    {
        app(Settings::class)->set('site_theme', $theme, 'branding');
    }

    public function test_each_theme_renders_its_own_download_page(): void
    {
        $marks = [
            'midnight' => 'data-ring',
            'studio' => 'data-meter',
            'graphite' => 'data-segments',
            'sage' => 'ticket-notch',
            'aubergine' => 'data-conic',
        ];

        foreach ($marks as $theme => $mark) {
            $this->useTheme($theme);
            $html = $this->get(route('items.get', $this->item))->assertOk()
                ->assertSee('data-theme="'.$theme.'"', false)
                ->assertSee($mark, false)
                ->getContent();

            // The real link is on the page but hidden until the countdown ends.
            $this->assertMatchesRegularExpression('/data-ready hidden[^>]*>\s*<a href="[^"]+\/go\//', $html, $theme);
            // Every theme can report the link, and has its own membership prompt.
            $this->assertStringContainsString('Report this download', $html, $theme);
            $this->assertStringContainsString('name="item_link_id"', $html, $theme);
            $this->assertStringContainsString(route('membership'), $html, $theme);
            $this->get('/')->assertOk()->assertSee('data-theme="'.$theme.'"', false);
        }
    }

    public function test_graphite_is_dark_studio_is_light_and_midnight_follows_color_mode(): void
    {
        $this->useTheme('graphite');
        $this->get('/')->assertSee('data-theme="graphite" class="dark"', false);

        $this->useTheme('studio');
        $this->get('/')->assertSee('data-theme="studio" class=""', false);

        $this->useTheme('midnight');
        app(Settings::class)->set('theme', 'light', 'branding');
        $this->get('/')->assertSee('data-theme="midnight" class=""', false);
    }

    public function test_only_staff_can_preview_a_theme(): void
    {
        $this->get('/?preview_theme=studio')->assertSee('data-theme="midnight"', false);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)->get('/?preview_theme=studio')->assertSee('data-theme="studio"', false);
        $this->actingAs($admin)->get('/?preview_theme=nonsense')->assertSee('data-theme="midnight"', false);
    }

    public function test_membership_prompts_and_page_follow_the_plans_on_offer(): void
    {
        $this->useTheme('studio');
        $this->get(route('items.get', $this->item))->assertSee('Skip the wait next time')->assertSee('from $3.25/month');
        $this->get(route('membership'))->assertOk()->assertSee('Premium yearly')->assertSee('Online sign-up opens soon');

        // Members never see the prompts (or the countdown).
        $member = User::factory()->create();
        Subscription::create(['user_id' => $member->id, 'plan_id' => Plan::value('id'), 'status' => Subscription::STATUS_ACTIVE, 'gateway' => 'manual']);
        $this->actingAs($member)->get(route('items.show', $this->item))->assertDontSee('Members skip the countdown');
        $this->actingAs($member)->get(route('items.get', $this->item))->assertRedirect();
        auth()->logout();

        app(Settings::class)->set('memberships_enabled', false, 'payments');
        $this->get(route('items.get', $this->item))->assertDontSee('Skip the wait');
        $this->get(route('membership'))->assertNotFound();
    }

    public function test_existing_sites_get_starter_ads_in_new_zones_only(): void
    {
        $settings = app(Settings::class);
        // A site set up before per-zone tracking: the old flag, and an admin who removed one starter ad.
        $settings->set('bannerpromote_seeded_zones', null, 'system');
        $settings->set('bannerpromote_seeded', now()->toIso8601String(), 'system');
        AdZone::where('key', 'sidebar_top')->firstOrFail()->ads()->delete();
        AdZone::whereIn('key', ['download_rail', 'download_side_left'])->get()->each(fn ($z) => $z->ads()->delete());

        $this->seed(DefaultsSeeder::class);

        $this->assertSame(0, AdZone::where('key', 'sidebar_top')->first()->ads()->count(), 'removed ad stays removed');
        $this->assertSame(Ad::TYPE_BANNERPROMOTE, AdZone::where('key', 'download_rail')->first()->ads()->first()?->type);
        $this->assertSame('half-page', AdZone::where('key', 'download_rail')->first()->ads()->first()?->spot);

        // And running again doesn't put back ads removed from the new zones either.
        AdZone::where('key', 'download_side_left')->first()->ads()->delete();
        $this->seed(DefaultsSeeder::class);
        $this->assertSame(0, AdZone::where('key', 'download_side_left')->first()->ads()->count());
    }

    public function test_a_report_from_the_download_page_names_the_link_and_returns_there(): void
    {
        $link = $this->item->links()->firstOrFail();
        $page = route('items.get', [$this->item, $link]);

        $this->from($page)->post(route('items.report', $this->item), [
            'type' => 'broken_link', 'item_link_id' => $link->id, 'from_download' => 1,
        ])->assertRedirect($page)->assertSessionHas('report_status');

        $this->assertDatabaseHas('reports', ['item_id' => $this->item->id, 'item_link_id' => $link->id, 'type' => 'broken_link']);
        $this->get($page)->assertSee('we received your report');

        // From the item page it still goes back to the item page.
        $this->post(route('items.report', $this->item), ['type' => 'wrong_info'])
            ->assertRedirect(route('items.show', $this->item).'#report');
    }
}
