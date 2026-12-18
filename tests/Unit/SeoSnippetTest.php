<?php

namespace Tests\Unit;

use App\Support\SeoSnippet;
use PHPUnit\Framework\TestCase;

class SeoSnippetTest extends TestCase
{
    public function test_without_prices_strips_euro_amounts_from_snippets()
    {
        $this->assertSame(
            'Websites and online shops, plus UI/UX design.',
            SeoSnippet::withoutPrices('Websites and online shops from €290, plus UI/UX design.')
        );
        $this->assertSame(
            'Fast on phones, fixed prices.',
            SeoSnippet::withoutPrices('Fast on phones, fixed prices from €290.')
        );
        $this->assertFalse(SeoSnippet::containsPrice('Haythem Aljane, web developer and UI/UX designer.'));
        $this->assertTrue(SeoSnippet::containsPrice('Landing page from €290'));
    }
}
