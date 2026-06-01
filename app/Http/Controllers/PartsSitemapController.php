<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Response;

class PartsSitemapController extends Controller
{
    /**
     * Generate and return the sitemap XML for parts only
     *
     * @return Response
     */
    public function index()
    {
        // Get all published parts
        $parts = Part::published()
            ->select('id', 'name', 'category_id', 'part_number', 'updated_at', 'published_at')
            ->with('category')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Generate sitemap XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Individual part pages
        foreach ($parts as $part) {
            $lastmod = $part->updated_at ?? $part->published_at ?? now();
            // Use url() helper to ensure absolute URL
            $partUrl = $part->full_url;
            $xml .= $this->urlElement(
                $partUrl,
                $lastmod,
                'weekly',
                '0.8'
            );
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600'); // Cache for 1 hour
    }

    /**
     * Generate a URL element for the sitemap
     *
     * @param string $url
     * @param \Illuminate\Support\Carbon|string $lastmod
     * @param string $changefreq
     * @param string $priority
     * @return string
     */
    private function urlElement($url, $lastmod, $changefreq, $priority)
    {
        $lastmodFormatted = is_string($lastmod) ? $lastmod : $lastmod->toAtomString();

        return "  <url>\n" .
            "    <loc>" . htmlspecialchars($url, ENT_XML1, 'UTF-8') . "</loc>\n" .
            "    <lastmod>" . htmlspecialchars($lastmodFormatted, ENT_XML1, 'UTF-8') . "</lastmod>\n" .
            "    <changefreq>" . htmlspecialchars($changefreq, ENT_XML1, 'UTF-8') . "</changefreq>\n" .
            "    <priority>" . htmlspecialchars($priority, ENT_XML1, 'UTF-8') . "</priority>\n" .
            "  </url>\n";
    }
}
