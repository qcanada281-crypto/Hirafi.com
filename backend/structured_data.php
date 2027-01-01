<?php
// ============================================
// HIRAFI.MA - Structured Data (Schema.org)
// Include this in pages to add JSON-LD structured data
// ============================================

class StructuredData {
    
    /**
     * Generate Organization schema
     */
    public static function organization($name, $url, $logo, $description, $phone = null, $email = null) {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $name,
            'url' => $url,
            'logo' => $logo,
            'description' => $description
        ];
        
        if ($phone) $data['telephone'] = $phone;
        if ($email) $data['email'] = $email;
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Generate LocalBusiness schema
     */
    public static function localBusiness($name, $url, $description, $address, $phone, $geo = null) {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $name,
            'url' => $url,
            'description' => $description,
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'MA',
                'addressLocality' => $address
            ],
            'telephone' => $phone
        ];
        
        if ($geo) {
            $data['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $geo['lat'],
                'longitude' => $geo['lng']
            ];
        }
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Generate WebSite schema
     */
    public static function website($name, $url, $description) {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $name,
            'url' => $url,
            'description' => $description
        ];
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Generate BreadcrumbList schema
     */
    public static function breadcrumbList($items) {
        $listItems = [];
        foreach ($items as $index => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url']
            ];
        }
        
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems
        ];
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Generate Service schema for craftsmen
     */
    public static function service($name, $description, $provider, $areaServed) {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $name,
            'description' => $description,
            'provider' => [
                '@type' => 'Person',
                'name' => $provider
            ],
            'areaServed' => [
                '@type' => 'Place',
                'name' => $areaServed
            ]
        ];
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Output JSON-LD script tag
     */
    public static function output($json) {
        echo '<script type="application/ld+json">' . $json . '</script>';
    }
}
?>
