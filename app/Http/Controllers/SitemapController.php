<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('umkm.index'), 'priority' => '0.9'],
            ['loc' => route('produk.index'), 'priority' => '0.9'],
            ['loc' => route('about'), 'priority' => '0.5'],
            ['loc' => route('kontak'), 'priority' => '0.5'],
        ]);

        Umkm::published()->select('slug', 'updated_at')->get()->each(
            fn ($u) => $urls->push(['loc' => route('umkm.show', $u), 'updated' => $u->updated_at, 'priority' => '0.8'])
        );
        Product::published()->select('slug', 'updated_at')->get()->each(
            fn ($p) => $urls->push(['loc' => route('produk.show', $p), 'updated' => $p->updated_at, 'priority' => '0.7'])
        );

        return response()->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
