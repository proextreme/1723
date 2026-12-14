<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_lists_every_item_from_the_design_even_without_admin_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach ([
            'Home', 'Fashion', 'Print', 'Submit', 'Partnerships',
            'Instagram', 'Email', 'Media Kit',
            'Privacy Policy', 'Cookie Policy', 'Terms &amp; Conditions', 'FAQ',
        ] as $label) {
            $this->assertMatchesRegularExpression('/<footer.*>'.preg_quote($label, '/').'<\/a>/s', $html, "Footer is missing {$label}");
        }
    }
}
