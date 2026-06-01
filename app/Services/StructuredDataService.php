<?php

namespace App\Services;

use App\Models\Part;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;

/**
 * Service for generating enterprise-grade JSON-LD structured data.
 */
class StructuredDataService
{
    /**
     * Generate Organization schema.
     */
    public function generateOrganizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name', 'Zero2Maker Library'),
            'url' => config('app.url'),
            'logo' => asset('storage/z2m-logo/fevicon.jpg'),
            'sameAs' => [
                'https://facebook.com/zero2maker',
                'https://twitter.com/zero2maker',
                'https://linkedin.com/company/zero2maker'
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => 'support@zero2maker.com'
            ]
        ];
    }

    /**
     * Generate WebSite schema with SearchAction.
     */
    public function generateWebSiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name', 'Zero2Maker Library'),
            'url' => config('app.url'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => config('app.url') . '/parts?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];
    }

    /**
     * Generate BreadcrumbList schema.
     *
     * @param array $crumbs Array of ['name' => 'Name', 'url' => 'URL']
     */
    public function generateBreadcrumbSchema(array $crumbs): array
    {
        $items = [];
        $position = 1;

        // Always start with Home
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'Home',
            'item' => config('app.url')
        ];

        foreach ($crumbs as $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $crumb['name'],
                'item' => $crumb['url']
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items
        ];
    }

    /**
     * Generate Product schema for a Part.
     */
    public function generateProductSchema(Part $part): array
    {
        $category = $part->category ? $part->category->display_name : 'Electronic Components';
        $manufacturer = $part->manufacturer ? $part->manufacturer->name : 'Generic';
        
        // Extract specifications from specification text
        $specs = [];
        if (!empty($part->specification)) {
            $lines = preg_split('/[\n;]+/', strip_tags($part->specification));
            foreach ($lines as $line) {
                if (preg_match('/^(.+?)[:\-]\s*(.+)$/', trim($line), $m)) {
                    $specs[] = [
                        '@type' => 'PropertyValue',
                        'name' => trim($m[1]),
                        'value' => trim($m[2])
                    ];
                }
            }
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $part->name,
            'description' => strip_tags($part->description),
            'image' => $part->primary_image_url ?: asset('images/default-share.png'),
            'sku' => $part->sku ?: $part->part_number,
            'mpn' => $part->part_number,
            'brand' => [
                '@type' => 'Brand',
                'name' => $manufacturer
            ],
            'category' => $category,
            'url' => $part->full_url,
            'additionalProperty' => $specs
        ];

        // Add offers if any vendor listings exist
        $listings = $part->partVendors->where('status', 'approved');
        if ($listings->count() > 0) {
            $offers = [];
            foreach ($listings as $listing) {
                $offers[] = [
                    '@type' => 'Offer',
                    'url' => $listing->product_url,
                    'seller' => [
                        '@type' => 'Organization',
                        'name' => $listing->vendor->name
                    ],
                    'availability' => 'https://schema.org/InStock'
                ];
            }
            $schema['offers'] = (count($offers) === 1) ? $offers[0] : $offers;
        }

        return $schema;
    }

    /**
     * Generate FAQ schema.
     *
     * @param array $faqs Array of ['question' => '...', 'answer' => '...']
     */
    public function generateFaqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer']
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities
        ];
    }
}
