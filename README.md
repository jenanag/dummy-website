# 🔥 Nuclear Mode Crawler Test Website

A complete, self-contained, Dockerized website designed for **safe but maximum-complexity** crawler stress testing. This project features extreme HTML/CSS/JS chaos while remaining completely safe and non-malicious.

## 📋 Overview

This website is a comprehensive testing ground for web crawlers, featuring:
- **25+ pages** with varying complexity levels
- **50 auto-generated pages** for scale testing
- **Nuclear Mode** chaos on key pages (Shadow DOM, MutationObserver, deep nesting, etc.)
- **Special behavior pages** (redirects, errors, hidden content, etc.)
- **Multi-language support** (RTL Arabic text)
- **Advanced DOM features** (SVG, Canvas, MathML, Templates)
- **Dockerized deployment** (PHP 8.2 + Apache)

## 🎯 Features

### Nuclear Mode Features (Active on index.php and 5+ other pages)

#### DOM Features
- ✅ **Shadow DOM** - Encapsulated content with styled links
- ✅ **Template Cloning** - Dynamic content generation from HTML templates
- ✅ **MutationObserver** - Generates 2000+ nodes progressively
- ✅ **Random DOM Reorder** - Dynamic shuffling of page elements
- ✅ **Deep Nesting** - 5-50 levels of nested DIV chains
- ✅ **Auto-generated Links** - 50+ dynamically created links
- ✅ **SVG Embedded Links** - Interactive SVG with clickable elements
- ✅ **Canvas-drawn Links** - Clickable canvas elements with drawn text
- ✅ **MathML Links** - Links embedded in mathematical notation
- ✅ **Base64 Decoded Links** - JavaScript-decoded href attributes
- ✅ **Invisible Elements** - opacity: 0, visibility: hidden, display: none
- ✅ **Offscreen Elements** - Positioned far outside viewport
- ✅ **CSS Pseudo-elements** - Fake link text in ::before/::after

#### CSS Chaos
- ✅ **Writing Mode Variations** - vertical-rl, sideways-rl, rtl
- ✅ **Transform Chaos** - rotate(15deg to 180deg), skew
- ✅ **Z-index Overlapping** - Layered content with conflicting z-index
- ✅ **Hybrid Layouts** - Mixed Grid + Flexbox + Table display modes
- ✅ **Animated Gradients** - Dynamic background animations
- ✅ **Conflicting Canonical Tags** - Multiple canonical URLs

#### JavaScript Features
- ✅ **Shadow DOM Attachment** - Programmatic shadow root creation
- ✅ **Template Cloning Loops** - Batch content generation
- ✅ **Multi-phase DOM Growth** - Progressive node expansion
- ✅ **Base64 Decoding** - Runtime link href decryption
- ✅ **Canvas Drawing** - Dynamic link visualization
- ✅ **DOM Random Shuffle** - Fisher-Yates array shuffling
- ✅ **Expand DOM Button** - User-triggered chaos expansion

## 📁 Project Structure

```
dummy-website/
├── docker/
│   ├── Dockerfile              # PHP 8.2 + Apache container
│   └── apache-vhost.conf       # Apache virtual host config
├── docker-compose.yml          # Docker Compose orchestration
├── public/
│   ├── index.php              # 🔥 FULL NUCLEAR MODE
│   ├── private.php            # Allowed in robots.txt
│   ├── nofollow.php           # Links with rel="nofollow"
│   ├── noindex.php            # Meta robots noindex
│   ├── redirect.php           # 301 Permanent Redirect
│   ├── temporary.php          # 302 Temporary Redirect
│   ├── error500.php           # HTTP 500 Error
│   ├── notfound.php           # HTTP 404 Error
│   ├── canonical-test.php     # Conflicting canonical tags
│   ├── hidden.php             # Hidden element tests
│   ├── offscreen.php          # Offscreen positioning
│   ├── deep-nested/
│   │   └── page.php           # Deep directory structure
│   ├── rtl-test.php           # Right-to-left Arabic text
│   ├── pseudo-link.php        # CSS pseudo-element tests
│   ├── base64-link.php        # Base64 encoded hrefs
│   ├── shadow-link.php        # Shadow DOM tests
│   ├── template-link.php      # Template cloning tests
│   ├── svg-link.php           # SVG embedded links
│   ├── canvas-secret.php      # Canvas drawing tests
│   ├── math-link.php          # MathML notation
│   ├── vertical-link.php      # Vertical writing mode
│   ├── sideways-link.php      # Sideways writing mode
│   ├── hybrid1.php            # Mixed layout page 1
│   ├── hybrid2.php            # Mixed layout page 2
│   ├── pagination/
│   │   ├── page1.php          # Pagination test 1
│   │   ├── page2.php          # Pagination test 2
│   │   └── page3.php          # Pagination test 3
│   ├── auto/
│   │   ├── 001.php            # Auto-generated pages
│   │   ├── ...
│   │   └── 050.php            # (50 total pages)
│   ├── sitemap.xml            # XML sitemap
│   ├── rss.xml                # RSS feed
│   ├── robots.txt             # Robots exclusion file
│   ├── style.css              # Nuclear mode CSS
│   ├── js/
│   │   └── nuclear.js         # Nuclear mode JavaScript
│   ├── img/
│   │   └── test.jpg           # Placeholder image
│   └── media/
│       ├── test.mp4           # Placeholder video
│       └── test-audio.mp3     # Placeholder audio
└── README.md                   # This file
```

## 🚀 Getting Started

### Prerequisites
- Docker
- Docker Compose

### Installation & Running

1. **Clone or navigate to the project directory:**
   ```bash
   cd dummy-website
   ```

2. **Build and start the Docker container:**
   ```bash
   docker compose up -d --build
   ```

3. **Access the website:**
   ```
   http://localhost:8080
   ```

4. **View logs:**
   ```bash
   docker compose logs -f
   ```

5. **Stop the container:**
   ```bash
   docker compose down
   ```

## 📖 Page Descriptions

### Core Pages

| Page | Description | Nuclear Features |
|------|-------------|------------------|
| `index.php` | Homepage with FULL nuclear mode | ALL features |
| `canonical-test.php` | 3 conflicting canonical tags | Shadow DOM, SVG, Deep nesting |
| `hidden.php` | Various hidden element techniques | Templates, Shadow DOM |
| `offscreen.php` | Offscreen positioning tests | Canvas, MutationObserver |
| `deep-nested/page.php` | Deep directory structure | Templates, Shadow DOM, Deep nesting |
| `rtl-test.php` | Right-to-left Arabic text | Shadow DOM, Canvas |

### Behavior Pages

| Page | Behavior | Status Code |
|------|----------|-------------|
| `redirect.php` | Permanent redirect to index | 301 |
| `temporary.php` | Temporary redirect to index | 302 |
| `error500.php` | Internal server error | 500 |
| `notfound.php` | Page not found | 404 |
| `nofollow.php` | Links with rel="nofollow" | 200 |
| `noindex.php` | Meta robots noindex | 200 |

### Special Feature Pages

| Page | Special Feature |
|------|-----------------|
| `shadow-link.php` | Multiple Shadow DOM instances |
| `svg-link.php` | Interactive SVG with 6+ links |
| `canvas-secret.php` | Canvas-drawn clickable links |
| `math-link.php` | MathML with embedded links |
| `vertical-link.php` | Vertical writing mode |
| `sideways-link.php` | Sideways writing mode |
| `template-link.php` | 30 cloned template elements |
| `base64-link.php` | JavaScript-decoded links |
| `pseudo-link.php` | CSS pseudo-element content |
| `hybrid1.php` | Grid + Flex + Table layouts |
| `hybrid2.php` | Mixed layouts with templates |

### Auto-Generated Pages

- `auto/001.php` through `auto/050.php` - 50 simple pages with navigation links

### Pagination

- `pagination/page1.php` - First page with next navigation
- `pagination/page2.php` - Middle page with prev/next
- `pagination/page3.php` - Final page with previous navigation

## 🎨 How to Extend Nuclear Pages

To add Nuclear features to a new page:

1. **Include the CSS:**
   ```html
   <link rel="stylesheet" href="/style.css">
   ```

2. **Include the JavaScript:**
   ```html
   <script src="/js/nuclear.js"></script>
   ```

3. **Add Nuclear containers:**
   ```html
   <!-- Shadow DOM -->
   <div class="shadow-host" id="my-shadow"></div>
   
   <!-- Template Cloning -->
   <div id="template-container" class="chaos-grid"></div>
   <template data-nuclear data-target="template-container" data-count="20">
       <div class="chaos-item">
           <a href="/my-link.php">Template Link</a>
       </div>
   </template>
   
   <!-- MutationObserver -->
   <div id="mutation-target" class="nested"></div>
   
   <!-- Deep Nesting -->
   <div id="deep-nest-container" class="nested"></div>
   
   <!-- Canvas Links -->
   <canvas data-link="/target.php" data-text="My Canvas Link"></canvas>
   
   <!-- Base64 Links -->
   <a data-base64-href="L215LWxpbmsucGhw">Decode Me</a>
   ```

4. **Add chaos controls:**
   ```html
   <button id="expand-dom-btn">💥 Expand DOM</button>
   <button id="reorder-btn">🔀 Random Reorder</button>
   ```

## 🔒 Safety Statement

This website is designed for **safe testing only**. It contains:

✅ **NO malicious code** - All JavaScript is safe and documented  
✅ **NO anti-crawler traps** - No infinite loops or crawler punishment  
✅ **NO fingerprinting** - No tracking or user identification  
✅ **NO external dependencies** - Self-contained and isolated  
✅ **NO data collection** - No forms, no storage, no transmission  
✅ **NO exploits** - No XSS, CSRF, or other vulnerabilities  

The "chaos" refers to **DOM complexity only** - deep nesting, unusual CSS, and safe JavaScript manipulation for crawler stress testing.

## 🧪 Testing Recommendations

### Crawler Testing Scenarios

1. **Link Discovery**
   - Can your crawler find links in Shadow DOM?
   - Can it parse SVG and Canvas elements?
   - Does it handle Base64-encoded hrefs?

2. **JavaScript Rendering**
   - Does your crawler wait for MutationObserver completion?
   - Can it detect template-cloned content?
   - Does it handle dynamic DOM expansion?

3. **CSS Handling**
   - Can your crawler read rotated text?
   - Does it handle RTL and vertical writing modes?
   - Can it detect hidden vs. offscreen content?

4. **Robots & Sitemaps**
   - Does your crawler respect robots.txt?
   - Can it parse sitemap.xml?
   - Does it handle RSS feeds?

5. **Error Handling**
   - How does your crawler handle 404/500 errors?
   - Does it follow redirects (301/302)?
   - Can it detect noindex/nofollow directives?

## 📊 Statistics

- **Total Pages:** 75+ (25 unique + 50 auto-generated)
- **Nuclear Pages:** 6 (full chaos mode)
- **Medium Chaos Pages:** 15
- **Behavior Pages:** 6
- **Languages:** 2 (English, Arabic)
- **DOM Features:** 20+
- **CSS Techniques:** 15+
- **JavaScript Functions:** 12+

## 🛠️ Technical Details

### Docker Configuration
- **Base Image:** `php:8.2-apache`
- **Apache Modules:** mod_rewrite, mod_headers
- **Port Mapping:** 8080:80
- **Volume Mounting:** ./public → /var/www/html/public

### Browser Compatibility
- Chrome/Edge: ✅ Full support
- Firefox: ✅ Full support
- Safari: ✅ Full support (limited Shadow DOM CSS)
- Mobile browsers: ✅ Responsive design

### Performance Notes
- MutationObserver creates 2000+ nodes (may slow down page)
- Template cloning generates 20-30 elements per instance
- Canvas rendering is lightweight
- SVG is fully hardware-accelerated

## 🤝 Credits

Created for safe, comprehensive crawler testing.

**Technologies Used:**
- PHP 8.2
- Apache 2.4
- Docker & Docker Compose
- Vanilla JavaScript (no frameworks)
- CSS3 (Grid, Flexbox, Transforms)
- HTML5 (Shadow DOM, Templates, Canvas, SVG, MathML)

## 📝 License

This project is provided as-is for testing purposes. Use responsibly.

## 🚨 Important Notes

1. **Not for production** - This is a testing environment only
2. **No real content** - All text is placeholder/testing content
3. **Intentionally chaotic** - The complexity is by design
4. **Safe but extreme** - Maximum DOM chaos without danger
5. **Localhost only** - Not intended for public deployment

## 📞 Support

For issues or questions about this testing environment, please review the code comments and this README.

---

**Happy Crawler Testing! 🔥**

