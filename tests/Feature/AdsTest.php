<?php

namespace Tests\Feature;

use App\Models\User;
use App\Settings\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdsTest extends TestCase
{
    use RefreshDatabase;

    private function enableAds(): void
    {
        app(Settings::class)->put([
            'sannara.ads.enabled' => '1',
            'sannara.ads.client' => 'ca-pub-1234567890123456',
            'sannara.ads.slots.home-below' => '1111111111',
            'sannara.ads.slots.downloads-side' => '2222222222',
        ]);
    }

    public function test_ads_are_off_by_default_and_render_nothing_at_all(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('adsbygoogle', $html);
        $this->assertStringNotContainsString('googlesyndication', $html);
        $this->assertStringNotContainsString('ad-slot', $html);
    }

    public function test_when_enabled_the_slot_is_a_reserved_box_with_no_google_script_in_the_page(): void
    {
        $this->enableAds();

        $html = $this->get('/')->getContent();

        $this->assertSame(1, substr_count($html, 'data-ad-slot="1111111111"'));
        $this->assertStringContainsString('data-ad-client="ca-pub-1234567890123456"', $html);
        $this->assertStringContainsString('style="height: 96px"', $html);

        // The library is injected by the browser only when a slot nears the
        // viewport, so it must not appear in the served document at all.
        $head = substr($html, 0, (int) strpos($html, '</head>'));

        $this->assertStringNotContainsString('googlesyndication', $head);
        $this->assertStringNotContainsString('adsbygoogle', $head);
    }

    public function test_the_ad_sits_below_the_download_result_not_above_the_button(): void
    {
        $this->enableAds();

        $html = $this->get('/')->getContent();

        $adPosition = strpos($html, 'data-ad-slot="1111111111"');
        $downloadButton = strpos($html, 'الملف جاهز');

        $this->assertNotFalse($adPosition);
        $this->assertNotFalse($downloadButton);
        $this->assertGreaterThan($downloadButton, $adPosition);
    }

    public function test_a_paid_user_does_not_get_the_ad_on_their_downloads_page(): void
    {
        $this->enableAds();

        $paid = User::factory()->create([
            'email_verified_at' => now(),
            'plan' => 'pro',
            'subscription_ends_at' => now()->addMonth(),
        ]);

        $this->actingAs($paid)->get('/my-downloads')
            ->assertOk()
            ->assertDontSee('data-ad-slot', false);
    }

    public function test_a_free_user_gets_the_ad_on_their_downloads_page(): void
    {
        $this->enableAds();

        $free = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($free)->get('/my-downloads')
            ->assertOk()
            ->assertSee('data-ad-slot="2222222222"', false);
    }

    public function test_turning_ads_off_from_the_admin_removes_them_again(): void
    {
        $this->enableAds();
        $this->assertStringContainsString('ad-slot', $this->get('/')->getContent());

        app(Settings::class)->put(['sannara.ads.enabled' => '0']);

        $this->assertStringNotContainsString('ad-slot', $this->get('/')->getContent());
    }
}
