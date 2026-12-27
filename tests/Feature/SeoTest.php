<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Tests\TestCase;

class SeoTest extends TestCase
{
    private function metadata(string $uri): string
    {
        $request = Request::create($uri);
        $route = app('router')->getRoutes()->match($request);
        $request->setRouteResolver(fn () => $route);
        app()->instance('request', $request);

        return view('layouts.seo', [
            'title' => 'Care & Support',
            'description' => '<p>Choices &amp; goals</p>',
        ])->render();
    }

    public function test_home_has_valid_organisation_data(): void
    {
        $html = $this->metadata('/?utm_source=test');
        $this->assertStringContainsString('href="https://pioneerau.com/"', $html);
        preg_match('~<script[^>]*>(.*?)</script>~s', $html, $matches);
        $this->assertSame('Organization', json_decode($matches[1], true)['@type']);
    }

    public function test_canonical_keeps_pagination_and_drops_tracking(): void
    {
        $html = $this->metadata('/category/care?page=2&utm_source=test');
        $this->assertStringContainsString('href="https://pioneerau.com/category/care?page=2"', $html);
        $this->assertStringContainsString('Care &amp; Support – Page 2', $html);
        $this->assertStringContainsString('content="Choices &amp; goals – Page 2"', $html);
    }

    public function test_sitemap_escapes_urls(): void
    {
        $xml = view('sitemap', ['paths' => ['/', '/post/a&b']])->render();
        $urls = simplexml_load_string($xml);
        $this->assertSame('https://pioneerau.com/post/a&b', (string) $urls->url[1]->loc);
    }
}
