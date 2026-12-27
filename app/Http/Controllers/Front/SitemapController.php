<?php

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController
{
    public function __invoke(): Response
    {
        $paths = collect(['webhome', 'about.index', 'contact.index'])
            ->map(fn ($name) => route($name, [], false));

        $queries = [
            'category.show' => Category::whereHas('posts', fn ($posts) => $posts->published()),
            'post.show' => Post::published(),
            'page.show' => Page::query(),
        ];

        foreach ($queries as $name => $query) {
            foreach ($query->pluck('slug')->filter() as $slug) {
                $paths->push(route($name, ['slug' => $slug], false));
            }
        }

        return response()->view('sitemap', ['paths' => $paths->unique()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
