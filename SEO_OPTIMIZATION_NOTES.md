# HIRAFI.MA - SEO Optimization Notes

## SEO IMPLEMENTATIONS COMPLETED

### 1. ROBOTS.TXT (P1)
**File:** `robots.txt`
**Status:** Created
**Directives:**
- Allows all crawlers
- Blocks admin areas (/backend/, /admin_login.html)
- Blocks upload directories (/uploads/)
- Blocks development files
- Includes sitemap reference

### 2. SITEMAP.XML (P1)
**File:** `sitemap.xml`
**Status:** Created
**Includes:**
- Homepage (priority 1.0)
- Public pages (search, cities, contact, faq, blog)
- Registration and login pages
- Proper lastmod and changefreq values

### 3. META TAGS IMPROVED (P1)
**File:** `index.html`
**Improvements:**
- Enhanced title with keywords
- Improved description with location keywords
- Added canonical URL
- Added author meta tag
- Added robots meta tag
- Added Open Graph tags for social sharing
- Added Twitter Card tags

### 4. STRUCTURED DATA (P1)
**File:** `index.html`
**Schema.org Types Added:**
- Organization schema with contact info
- WebSite schema
- Address information
- Contact point with available languages

### 5. EXTERNAL RESOURCE OPTIMIZATION (P2)
**File:** `index.html`
**Improvements:**
- Added `crossorigin="anonymous"` to CDN resources
- Added `rel="preconnect"` for Google Fonts
- Improved resource loading performance

### 6. SECURITY HEADERS (P1)
**File:** `.htaccess`
**SEO Impact:**
- Prevents content theft (X-Frame-Options)
- Improves trust (security headers)
- Better search engine perception

## REMAINING SEO TASKS (P2/P3)

### High Priority (P2)
1. **Add unique meta tags to all pages**
   - Currently only index.html optimized
   - Each page needs unique title/description
   - Add to: search.html, cities.html, contact.html, faq.html, blog.html, etc.

2. **Implement URL rewriting**
   - Current: `backend/client_dashboard.php`
   - Target: `/dashboard/client`
   - Requires .htaccess RewriteRules

3. **Add breadcrumb navigation**
   - Implement structured BreadcrumbList schema
   - Add visual breadcrumbs to pages
   - Use `backend/structured_data.php` class

4. **Optimize images**
   - Current: Large images (2-4MB)
   - Action: Compress to WebP/AVIF
   - Add responsive images with srcset
   - Implement lazy loading

5. **Add alt text to all images**
   - Current: Some images missing alt text
   - Action: Add descriptive alt text
   - Important for accessibility and SEO

### Medium Priority (P2)
6. **Create city-specific landing pages**
   - Current: cities.html lists cities
   - Target: Individual pages for each city
   - Example: /casablanca, /rabat, /fes, /marrakech

7. **Add FAQ schema**
   - Current: faq.html exists
   - Action: Add FAQPage schema
   - Improves rich snippets in search results

8. **Implement internal linking strategy**
   - Current: Basic navigation
   - Action: Add contextual internal links
   - Link related craftsmen and services

9. **Add review schema for craftsmen**
   - Current: Rating system exists
   - Action: Add Person/LocalBusiness schema
   - Include reviews in structured data

10. **Optimize page loading speed**
    - Current: Large CSS/JS files
    - Action: Minify CSS and JavaScript
    - Implement critical CSS inline
    - Defer non-critical JavaScript

### Low Priority (P3)
11. **Add blog content strategy**
    - Current: blog.html exists (placeholder)
    - Action: Create valuable content
    - Target: How-to guides, industry tips

12. **Implement hreflang tags**
    - Current: Arabic only
    - Action: Add French/English versions
    - Implement proper language targeting

13. **Add local business schema**
    - Current: Organization schema
    - Action: Add LocalBusiness schema
    - Include opening hours, payment methods

14. **Create service pages**
    - Current: Search by profession
    - Action: Dedicated pages for each service
    - Example: /carpentry, /plumbing, /electrical

15. **Implement AMP pages**
    - Current: Standard HTML
    - Action: Create AMP versions
    - Improves mobile search performance

## KEYWORD STRATEGY

### Primary Keywords
- حرفيون مغاربة (Moroccan craftsmen)
- نجارون (carpenters)
- سباكون (plumbers)
- كهربائيون (electricians)
- خدمات منزلية (home services)

### Secondary Keywords
- بناء (construction)
- سباكة (plumbing)
- نجارة (carpentry)
- كهرباء (electrical)
- ترميم (renovation)

### Local Keywords
- حرفيون الدار البيضاء (Casablanca craftsmen)
- حرفيون الرباط (Rabat craftsmen)
- حرفيون فاس (Fes craftsmen)
- حرفيون مراكش (Marrakech craftsmen)

## PERFORMANCE METRICS TO TRACK

### Core Web Vitals
- LCP (Largest Contentful Paint): Target ≤ 2.5s
- INP (Interaction to Next Paint): Target < 200ms
- CLS (Cumulative Layout Shift): Target < 0.1

### Other Metrics
- Time to First Byte (TTFB)
- First Contentful Paint (FCP)
- Speed Index
- Time to Interactive

## TOOLS FOR SEO MONITORING

### Google Tools
1. Google Search Console - Submit sitemap, monitor performance
2. Google Analytics - Track traffic and user behavior
3. Google PageSpeed Insights - Measure performance
4. Google My Business - Local SEO (if applicable)

### Third-Party Tools
1. SEMrush - Keyword research and competitor analysis
2. Ahrefs - Backlink analysis and keyword tracking
3. Screaming Frog - Technical SEO audit
4. Schema.org Validator - Validate structured data

## NEXT STEPS

1. **Immediate (This Week)**
   - Submit sitemap to Google Search Console
   - Verify robots.txt with Google's testing tool
   - Test structured data with Rich Results Test

2. **Short-term (Next 2 Weeks)**
   - Optimize all page meta tags
   - Compress and optimize images
   - Add alt text to all images

3. **Medium-term (Next Month)**
   - Implement URL rewriting
   - Create city-specific landing pages
   - Add breadcrumb navigation

4. **Long-term (Next 3 Months)**
   - Create blog content strategy
   - Implement internal linking
   - Add review schema

## CONTENT STRATEGY

### Pillar Pages
- Homepage (completed)
- Cities overview (cities.html - needs improvement)
- Services overview (needs creation)

### Cluster Pages
- Individual city pages (needs creation)
- Individual service pages (needs creation)
- Craftsman profiles (exists, needs optimization)

### Supporting Content
- Blog articles (needs creation)
- FAQ (exists, needs schema)
- How-to guides (needs creation)

## LOCAL SEO

### Google Business Profile
- Claim and verify business listing
- Add accurate NAP (Name, Address, Phone)
- Add photos and videos
- Collect and respond to reviews

### Local Citations
- List in local business directories
- Ensure NAP consistency
- Get backlinks from local sources

## MEASUREMENT AND REPORTING

### Monthly Reports
- Organic traffic growth
- Keyword rankings
- Core Web Vitals
- Backlink profile
- Conversion rate

### KPIs
- Organic search traffic
- Keyword rankings (top 10)
- Organic conversion rate
- Page load time
- Mobile usability score
