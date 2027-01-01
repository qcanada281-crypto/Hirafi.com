# HIRAFI.MA - Performance Optimization Notes

## PERFORMANCE IMPLEMENTATIONS COMPLETED

### 1. APACHE CONFIGURATION (.htaccess) (P1)
**File:** `.htaccess`
**Optimizations:**
- Gzip compression enabled (text/html, css, js, json)
- Browser caching configured (1 year for images, 1 month for CSS/JS)
- MIME types for WebP/AVIF added
- Directory listing disabled
- Security headers added

### 2. EXTERNAL RESOURCE LOADING (P2)
**File:** `index.html`
**Optimizations:**
- Added `rel="preconnect"` for Google Fonts
- Added `crossorigin="anonymous"` to CDN resources
- Improved DNS resolution and connection setup

### 3. DATABASE QUERY OPTIMIZATION (P1)
**Files Modified:**
- `backend/get_hirafi_data.php` - SELECT * replaced with specific columns
**Impact:**
- Reduced data transfer
- Faster query execution
- Lower memory usage

## PERFORMANCE ISSUES IDENTIFIED

### Critical (P0/P1)

1. **Large Image Files**
   - **Location:** `img/` directory
   - **Issue:** Files 2-4MB (e.g., artisan_tailor.png: 2.4MB)
   - **Impact:** Slow page load, high bandwidth usage
   - **Solution:** Compress to WebP/AVIF, target < 500KB per image
   - **Tools:** ImageOptim, TinyPNG, Squoosh

2. **No Image Lazy Loading**
   - **Location:** All HTML pages
   - **Issue:** All images load immediately
   - **Impact:** Slower initial page load
   - **Solution:** Add `loading="lazy"` to below-fold images

3. **Large CSS File**
   - **File:** `style.css` (2,495 lines)
   - **Issue:** Render-blocking CSS
   - **Impact:** Delayed page rendering
   - **Solution:** Minify, split critical/non-critical CSS

4. **Large JavaScript File**
   - **File:** `script.js` (587 lines)
   - **Issue:** Render-blocking JavaScript
   - **Impact:** Delayed interactivity
   - **Solution:** Minify, defer non-critical JS

### Medium (P2)

5. **No HTTP/2 Support**
   - **Issue:** HTTP/1.1 (default in XAMPP)
   - **Impact:** Slower resource loading
   - **Solution:** Enable HTTP/2 in Apache (requires Apache 2.4.17+)

6. **No CDN for Static Assets**
   - **Issue:** All assets served from origin server
   - **Impact:** Slower delivery for geographically distant users
   - **Solution:** Use CDN for images, CSS, JS

7. **No Database Connection Pooling**
   - **Issue:** New connection per request
   - **Impact:** Higher latency
   - **Solution:** Implement connection pooling (requires PHP extension)

8. **No Query Caching**
   - **Issue:** Repeated database queries
   - **Impact:** Higher database load
   - **Solution:** Implement Redis/Memcached caching

### Low (P3)

9. **No Server-Side Rendering**
   - **Issue:** Client-side rendering only
   - **Impact:** Slower initial page load
   - **Solution:** Consider SSR for critical pages

10. **No Image CDN**
    - **Issue:** Images served from origin
    - **Impact:** Slower image delivery
    - **Solution:** Use Image CDN (Cloudinary, Imgix)

## PERFORMANCE OPTIMIZATION PLAN

### Phase 1: Quick Wins (This Week)
1. Add `loading="lazy"` to all below-fold images
2. Compress top 10 largest images
3. Minify CSS and JavaScript
4. Add `defer` to non-critical JavaScript

### Phase 2: Database Optimization (Next 2 Weeks)
1. Add indexes to frequently queried columns
2. Implement query result caching
3. Optimize N+1 query patterns
4. Add database connection reuse

### Phase 3: Advanced Optimization (Next Month)
1. Implement Redis for session storage
2. Add OPcache for PHP bytecode caching
3. Enable HTTP/2 in Apache
4. Implement CDN for static assets

### Phase 4: Monitoring (Ongoing)
1. Set up performance monitoring
2. Track Core Web Vitals
3. Monitor database query performance
4. Track uptime and response times

## IMAGE OPTIMIZATION STRATEGY

### Current State
- Total images: 30+ files
- Total size: ~20MB
- Formats: JPEG, PNG, WebP, AVIF
- Largest files: 2-4MB

### Target State
- Total size: < 5MB (75% reduction)
- Formats: WebP primary, AVIF fallback
- Largest files: < 500KB
- Responsive images with srcset

### Implementation Steps
1. Convert all images to WebP
2. Compress images to target quality (80%)
3. Create responsive image variants
4. Implement lazy loading
5. Add picture element for format fallback

### Tools
- **Command Line:** `cwebp`, `avifenc`
- **GUI:** ImageOptim, TinyPNG, Squoosh
- **Automated:** Sharp (Node.js), ImageMagick

## DATABASE OPTIMIZATION

### Current Issues
- SELECT * queries (inefficient)
- Missing indexes on frequently queried columns
- No query caching
- No connection pooling

### Optimization Steps

1. **Add Indexes**
```sql
-- craftsmen table
ALTER TABLE craftsmen ADD INDEX idx_specialization (specialization);
ALTER TABLE craftsmen ADD INDEX idx_city (city);
ALTER TABLE craftsmen ADD INDEX idx_status (status);
ALTER TABLE craftsmen ADD INDEX idx_rating (rating);

-- job_requests table
ALTER TABLE job_requests ADD INDEX idx_category_status (category, status);
ALTER TABLE job_requests ADD INDEX idx_client_id (client_id);
```

2. **Replace SELECT * with specific columns**
- Already done in `get_hirafi_data.php`
- Apply to other files with SELECT *

3. **Implement Query Caching**
```php
// Simple file-based cache
function cacheQuery($key, $callback, $ttl = 3600) {
    $cacheFile = __DIR__ . '/../tmp/cache/' . md5($key) . '.json';
    
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        return json_decode(file_get_contents($cacheFile), true);
    }
    
    $result = $callback();
    file_put_contents($cacheFile, json_encode($result));
    return $result;
}
```

## CACHING STRATEGY

### Browser Caching (Implemented)
- Images: 1 year
- CSS/JS: 1 month
- HTML: 1 hour

### Server-Side Caching (To Implement)
1. **OPcache** - PHP bytecode caching
2. **Redis/Memcached** - Query result caching
3. **File-based cache** - For static data
4. **CDN caching** - For static assets

### Cache Invalidation
- Time-based expiration
- Manual invalidation on data changes
- Cache tags for grouped invalidation

## MONITORING TOOLS

### Performance Monitoring
1. **Google PageSpeed Insights** - Core Web Vitals
2. **Lighthouse** - Comprehensive performance audit
3. **WebPageTest** - Detailed performance analysis
4. **GTmetrix** - Performance and optimization reports

### Database Monitoring
1. **MySQL Slow Query Log** - Identify slow queries
2. **EXPLAIN** - Analyze query execution plans
3. **MySQL Performance Schema** - Detailed metrics

### Server Monitoring
1. **Apache Status** - Server performance
2. **PHP OPcache Status** - Cache hit rate
3. **System Resources** - CPU, memory, disk I/O

## PERFORMANCE BUDGETS

### Page Size Budget
- HTML: < 50KB
- CSS: < 100KB (compressed)
- JavaScript: < 200KB (compressed)
- Images: < 500KB per image
- Total: < 2MB per page

### Performance Budgets
- LCP: ≤ 2.5s
- FCP: ≤ 1.8s
- TTI: ≤ 3.8s
- TBT: ≤ 200ms
- CLS: < 0.1

## MEASUREMENT AND REPORTING

### Weekly Reports
- Core Web Vitals scores
- Page load times
- Database query performance
- Cache hit rates

### Monthly Reports
- Performance trends
- Optimization impact
- User experience metrics
- Conversion rate correlation

## SPECIFIC FILE OPTIMIZATIONS

### CSS Optimization
**File:** `style.css` (2,495 lines)
- Minify: Remove whitespace, comments
- Split: Separate critical and non-critical CSS
- Inline critical CSS above the fold
- Defer non-critical CSS

### JavaScript Optimization
**File:** `script.js` (587 lines)
- Minify: Remove whitespace, comments
- Defer: Add `defer` attribute
- Async: Add `async` to non-blocking scripts
- Code splitting: Split into smaller modules

### Image Optimization Priority
1. `artisan_tailor.png` (2.4MB) - CRITICAL
2. `professions.png` (4.5MB) - CRITICAL
3. `jaliz_morroco.png` (2.7MB) - HIGH
4. `tatriz_moderne.png` (2.5MB) - HIGH
5. `les artisanaux.png` (2.2MB) - HIGH

## NEXT STEPS

1. **Immediate (Today)**
   - Add `loading="lazy"` to images
   - Compress top 5 largest images

2. **This Week**
   - Minify CSS and JavaScript
   - Add database indexes
   - Implement basic query caching

3. **Next 2 Weeks**
   - Optimize all images
   - Implement Redis caching
   - Enable OPcache

4. **Next Month**
   - Implement CDN
   - Enable HTTP/2
   - Set up monitoring

## TESTING

### Performance Testing
1. Test with Lighthouse (Chrome DevTools)
2. Test with WebPageTest
3. Test with GTmetrix
4. Test on mobile devices

### Load Testing
1. Test with Apache Benchmark (ab)
2. Test with JMeter
3. Test with k6
4. Monitor server resources during tests

### Database Testing
1. Test query performance with EXPLAIN
2. Test with slow query log enabled
3. Test with query profiling
4. Monitor database connections
