{{--
  Website Roast — 50 checks for tool #50.
  Frontend-only Alpine.js tool. All analysis runs client-side after a single server-side fetch.
--}}

<div x-data="websiteRoast()" class="space-y-6">

    {{-- Hero / Input --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5">
        <div class="text-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Website Roast</h2>
            <p class="mt-1 text-sm text-gray-600">50 checks for tool #50. Enter any URL and get a brutally honest report card.</p>
        </div>

        <div class="flex gap-2">
            <input
                type="url"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                placeholder="https://example.com"
                x-model="url"
                @keydown.enter="runAudit()"
                :disabled="busy"
            >
            <button
                type="button"
                class="shrink-0 rounded-lg bg-gray-900 px-5 py-2 text-sm font-medium text-white hover:bg-gray-800 disabled:opacity-50 disabled:cursor-not-allowed"
                @click="runAudit()"
                :disabled="busy || !url.trim()"
            >
                <span x-show="!busy">Roast it</span>
                <span x-show="busy" x-cloak class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Roasting...
                </span>
            </button>
        </div>

        <div x-show="error" x-cloak class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" x-text="error"></div>

        {{-- Progress bar --}}
        <div x-show="busy" x-cloak class="mt-4">
            <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span x-text="progressLabel"></span>
                <span x-text="checksCompleted + '/50'"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gray-900 h-2 rounded-full transition-all duration-300" :style="'width:' + (checksCompleted / 50 * 100) + '%'"></div>
            </div>
        </div>
    </div>

    {{-- Results --}}
    <template x-if="resultsReady">
        <div class="space-y-6">

            {{-- Score Hero --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 text-center">
                <div class="inline-flex items-center justify-center w-28 h-28 rounded-full border-4 mb-3"
                     :class="gradeColorClasses()">
                    <span class="text-4xl font-black" x-text="letterGrade"></span>
                </div>
                <div class="text-3xl font-black text-gray-900" x-text="totalScore + ' / 1,000'"></div>
                <p class="mt-2 text-sm text-gray-600 max-w-md mx-auto" x-text="overallRoast"></p>

                {{-- Quick stats --}}
                <div class="mt-4 flex justify-center gap-6 text-xs text-gray-500">
                    <span><strong class="text-green-600" x-text="passCount"></strong> passed</span>
                    <span><strong class="text-amber-500" x-text="warnCount"></strong> warnings</span>
                    <span><strong class="text-red-500" x-text="failCount"></strong> failed</span>
                </div>

                {{-- Share buttons --}}
                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    <button
                        type="button"
                        class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100"
                        @click="shareTwitter()"
                    >Post on X</button>
                    <button
                        type="button"
                        class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100"
                        @click="shareLinkedIn()"
                    >Share on LinkedIn</button>
                    <button
                        type="button"
                        class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100"
                        @click="copyChallenge()"
                    >
                        <span x-show="!challengeCopied">Challenge a friend</span>
                        <span x-show="challengeCopied" x-cloak>Copied!</span>
                    </button>
                </div>
            </div>

            {{-- Radar Chart --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Category Breakdown</h3>
                <div class="flex justify-center" x-html="radarSvg"></div>
            </div>

            {{-- Tip (shown above check list so users know detail is clickable) --}}
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                <strong>Tip:</strong> Click any numbered check below to see the roast comment, fix suggestion, and evidence. All 50 checks are listed — the failing ones are the fun bit.
            </div>

            {{-- Full check list, grouped by category, with inline expansion --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">All 50 Checks</h3>

                <template x-for="cat in categories" :key="cat.key">
                    <div class="mb-6 last:mb-0">
                        <div class="flex items-center justify-between mb-2 pb-2 border-b border-gray-100">
                            <span class="text-sm font-semibold text-gray-800" x-text="cat.label"></span>
                            <span class="text-xs font-mono text-gray-500" x-text="cat.score + '/' + cat.maxScore + ' (' + cat.pct + '%)'"></span>
                        </div>

                        <div class="space-y-1.5">
                            <template x-for="check in cat.checks" :key="check.id">
                                <div class="rounded-lg border transition-all"
                                     :class="expandedCheck === check.id ? detailBorderClass(check.status) : 'border-gray-100 hover:border-gray-200'">
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-3 px-3 py-2 text-left"
                                        @click="expandedCheck = expandedCheck === check.id ? null : check.id"
                                    >
                                        <span class="shrink-0 w-7 h-7 rounded-md text-[10px] font-bold flex items-center justify-center"
                                              :class="dotClass(check.status)"
                                              x-text="check.id"></span>
                                        <span class="flex-1 text-sm text-gray-800" x-text="check.name"></span>
                                        <span class="shrink-0 text-xs px-2 py-0.5 rounded-full font-medium"
                                              :class="badgeClass(check.status)"
                                              x-text="check.status === 'pass' ? 'Pass' : (check.status === 'warn' ? 'Warn' : 'Fail')"></span>
                                        <svg class="shrink-0 w-4 h-4 text-gray-400 transition-transform"
                                             :class="expandedCheck === check.id ? 'rotate-180' : ''"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <div x-show="expandedCheck === check.id" x-cloak x-transition
                                         class="px-3 pb-3 pl-[52px]">
                                        <p class="text-sm text-gray-700" x-text="check.roast"></p>
                                        <p x-show="check.fix" class="mt-2 text-xs text-gray-600"><strong>Fix:</strong> <span x-text="check.fix"></span></p>
                                        <p x-show="check.evidence" class="mt-1 text-xs text-gray-400 font-mono break-all" x-text="'Evidence: ' + check.evidence"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

        </div>
    </template>

    {{-- Empty state --}}
    <div x-show="!resultsReady && !busy" x-cloak class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-500">
        Enter a URL above to roast a website across 50 dimensions.
    </div>

</div>

@push('scripts')
<script>
function websiteRoast() {

    /* ───── Fetch proxy ───── */
    const fetchUrl = async (url) => {
        const u = (url || '').trim();
        if (!u) return { ok: false, error: 'Please enter a URL.' };
        try {
            const token = document.querySelector('meta[name="csrf-token"]');
            const resp = await fetch('/tools/fetch-url', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
                },
                body: JSON.stringify({ url: u }),
            });
            const data = await resp.json();
            if (!resp.ok || data.error) {
                return { ok: false, error: data.error || 'Fetch failed.' };
            }
            return { ok: true, html: data.html || '', headers: data.headers || {}, finalUrl: data.final_url || u };
        } catch (e) {
            return { ok: false, error: 'Could not fetch the URL. Check it is valid and publicly accessible.' };
        }
    };

    /* ───── Helper: parse HTML string ───── */
    const parseHTML = (html) => {
        const parser = new DOMParser();
        return parser.parseFromString(html, 'text/html');
    };

    /* ───── Helper: get header (case-insensitive) ───── */
    const getHeader = (headers, name) => {
        const lower = name.toLowerCase();
        for (const [k, v] of Object.entries(headers)) {
            if (k.toLowerCase() === lower) return v;
        }
        return null;
    };

    /* ───── The 50 checks ───── */
    const runChecks = (html, headers, finalUrl) => {
        const doc = parseHTML(html);
        const lowerHtml = html.toLowerCase();
        const results = [];
        let checkId = 0;

        const pass = (name, roast, evidence) => ({ id: ++checkId, name, status: 'pass', score: 20, roast, fix: null, evidence: evidence || null });
        const warn = (name, roast, fix, evidence) => ({ id: ++checkId, name, status: 'warn', score: 10, roast, fix, evidence: evidence || null });
        const fail = (name, roast, fix, evidence) => ({ id: ++checkId, name, status: 'fail', score: 0, roast, fix, evidence: evidence || null });

        // ─── CATEGORY 1: First Impressions (7) ───

        // 1. Title tag exists
        const title = doc.querySelector('title');
        const titleText = title ? title.textContent.trim() : '';
        if (titleText) {
            results.push(pass('Title tag exists', 'You have a title tag. The bar was on the floor and you cleared it. Well done.', titleText));
        } else {
            results.push(fail('Title tag exists', 'No title tag? Your website is the digital equivalent of a nameless stranger at a party.', 'Add a <title> tag inside <head>.'));
        }

        // 2. Title length
        if (titleText) {
            if (titleText.length >= 50 && titleText.length <= 60) {
                results.push(pass('Title length (50-60 chars)', `Title is ${titleText.length} characters — the Goldilocks zone. Not too long, not too short.`, `${titleText.length} chars`));
            } else if (titleText.length > 0 && titleText.length < 50) {
                results.push(warn('Title length (50-60 chars)', `Your title is ${titleText.length} characters. That's less a title, more a post-it note.`, 'Aim for 50-60 characters to maximise SERP real estate.', `${titleText.length} chars`));
            } else if (titleText.length > 60) {
                results.push(warn('Title length (50-60 chars)', `Your title is ${titleText.length} characters. Google will truncate it like a bad haircut.`, 'Trim it to 50-60 characters so it displays fully in search results.', `${titleText.length} chars`));
            }
        } else {
            results.push(fail('Title length (50-60 chars)', 'Can\'t measure the length of a title that doesn\'t exist. See check #1.', 'Add a title tag first, then make it 50-60 characters.'));
        }

        // 3. Meta description exists
        const metaDesc = doc.querySelector('meta[name="description"]');
        const metaDescContent = metaDesc ? (metaDesc.getAttribute('content') || '').trim() : '';
        if (metaDescContent) {
            results.push(pass('Meta description exists', 'Meta description found. You actually want people to know what your site does. Revolutionary.', metaDescContent.substring(0, 80) + '...'));
        } else {
            results.push(fail('Meta description exists', 'No meta description. Google will just grab whatever random sentence it feels like. Good luck with that.', 'Add <meta name="description" content="..."> inside <head>.'));
        }

        // 4. Meta description length
        if (metaDescContent) {
            if (metaDescContent.length >= 150 && metaDescContent.length <= 160) {
                results.push(pass('Meta description length (150-160)', `${metaDescContent.length} characters. Perfectly sized. Someone reads SEO guides and it shows.`, `${metaDescContent.length} chars`));
            } else if (metaDescContent.length > 0 && metaDescContent.length < 150) {
                results.push(warn('Meta description length (150-160)', `${metaDescContent.length} characters. That's a meta whisper, not a meta description.`, 'Expand to 150-160 characters to use your full SERP snippet space.', `${metaDescContent.length} chars`));
            } else {
                results.push(warn('Meta description length (150-160)', `${metaDescContent.length} characters. Google will chop this off mid-sentence. Classy.`, 'Trim to 150-160 characters.', `${metaDescContent.length} chars`));
            }
        } else {
            results.push(fail('Meta description length (150-160)', 'No meta description to measure. It\'s like asking how tall an invisible person is.', 'Add a meta description first.'));
        }

        // 5. Favicon
        const favicon = doc.querySelector('link[rel="icon"], link[rel="shortcut icon"], link[rel="apple-touch-icon"]');
        if (favicon) {
            results.push(pass('Favicon present', 'Favicon found. Your browser tab has an identity. Not all heroes wear capes.', favicon.getAttribute('href')));
        } else {
            results.push(fail('Favicon present', 'No favicon? Your browser tab is in witness protection.', 'Add <link rel="icon" href="/favicon.ico"> to your <head>.'));
        }

        // 6. OG image
        const ogImage = doc.querySelector('meta[property="og:image"]');
        if (ogImage && ogImage.getAttribute('content')) {
            results.push(pass('Open Graph image', 'OG image set. When someone shares your link, it won\'t look like a sad grey rectangle.', ogImage.getAttribute('content')));
        } else {
            results.push(fail('Open Graph image', 'No og:image tag. Every time someone shares your link on social media, a designer cries.', 'Add <meta property="og:image" content="https://..."> with an image at least 1200x630px.'));
        }

        // 7. OG title
        const ogTitle = doc.querySelector('meta[property="og:title"]');
        if (ogTitle && ogTitle.getAttribute('content')) {
            results.push(pass('Open Graph title', 'OG title set. Your social shares actually have a name. Professional.', ogTitle.getAttribute('content')));
        } else {
            results.push(fail('Open Graph title', 'No og:title. Social media previews will wing it. They will not wing it well.', 'Add <meta property="og:title" content="..."> inside <head>.'));
        }

        // ─── CATEGORY 2: Speed Signals (7) ───

        // 8. Script tag count
        const scripts = doc.querySelectorAll('script[src]');
        const scriptCount = scripts.length;
        if (scriptCount <= 5) {
            results.push(pass('Script tag count', `Only ${scriptCount} external scripts. Lean and mean. Your users' browsers thank you.`, `${scriptCount} scripts`));
        } else if (scriptCount <= 15) {
            results.push(warn('Script tag count', `${scriptCount} external scripts. That's a lot of JavaScript to download before anyone sees your content.`, 'Audit your scripts. Defer non-critical ones and consider bundling.', `${scriptCount} scripts`));
        } else {
            results.push(fail('Script tag count', `${scriptCount} external scripts. Your page loads like it's downloading the entire npm registry.`, 'Seriously audit what each script does. Remove unused ones, defer the rest.', `${scriptCount} scripts`));
        }

        // 9. Stylesheet count
        const stylesheets = doc.querySelectorAll('link[rel="stylesheet"]');
        const cssCount = stylesheets.length;
        if (cssCount <= 3) {
            results.push(pass('Stylesheet count', `${cssCount} stylesheets. Clean and consolidated. CSS minimalism at its finest.`, `${cssCount} stylesheets`));
        } else if (cssCount <= 8) {
            results.push(warn('Stylesheet count', `${cssCount} stylesheets. Each one is a render-blocking request. Your users are waiting.`, 'Consider combining stylesheets or using critical CSS inlining.', `${cssCount} stylesheets`));
        } else {
            results.push(fail('Stylesheet count', `${cssCount} stylesheets. That's not a website, it's a CSS dependency tree.`, 'Consolidate into fewer files. Inline critical CSS, lazy-load the rest.', `${cssCount} stylesheets`));
        }

        // 10. Inline style blocks
        const styleBlocks = doc.querySelectorAll('style');
        const styleCount = styleBlocks.length;
        if (styleCount <= 2) {
            results.push(pass('Inline style blocks', `${styleCount} inline <style> blocks. Acceptable — probably critical CSS. Respect.`, `${styleCount} blocks`));
        } else if (styleCount <= 5) {
            results.push(warn('Inline style blocks', `${styleCount} inline <style> blocks. That's starting to look like inline CSS soup.`, 'Move styles to external stylesheets where possible.', `${styleCount} blocks`));
        } else {
            results.push(fail('Inline style blocks', `${styleCount} inline <style> blocks. Your HTML is more CSS than content at this point.`, 'Extract inline styles to external stylesheets.', `${styleCount} blocks`));
        }

        // 11. Image count
        const images = doc.querySelectorAll('img');
        const imgCount = images.length;
        if (imgCount <= 10) {
            results.push(pass('Image count', `${imgCount} images. A sensible amount. Not every page needs to be an art gallery.`, `${imgCount} images`));
        } else if (imgCount <= 30) {
            results.push(warn('Image count', `${imgCount} images. Make sure they're optimised — that's a lot of bytes to download.`, 'Use modern formats (WebP/AVIF), compress images, and lazy-load below-the-fold images.', `${imgCount} images`));
        } else {
            results.push(fail('Image count', `${imgCount} images. Is this a website or a photo album? Each one adds to load time.`, 'Aggressively lazy-load, use thumbnails, and compress everything.', `${imgCount} images`));
        }

        // 12. Lazy-loading
        const lazyImages = doc.querySelectorAll('img[loading="lazy"]');
        if (imgCount === 0) {
            results.push(pass('Lazy-loading images', 'No images to lazy-load. Can\'t lose a race you don\'t enter.'));
        } else if (lazyImages.length > 0) {
            const pct = Math.round(lazyImages.length / imgCount * 100);
            results.push(pct >= 50
                ? pass('Lazy-loading images', `${lazyImages.length}/${imgCount} images use loading="lazy" (${pct}%). Your below-the-fold images wait their turn. Nice.`, `${pct}% lazy`)
                : warn('Lazy-loading images', `Only ${lazyImages.length}/${imgCount} images use loading="lazy". The rest download eagerly like they're late for work.`, 'Add loading="lazy" to images below the fold.', `${lazyImages.length}/${imgCount} lazy`)
            );
        } else {
            results.push(fail('Lazy-loading images', `${imgCount} images and none use loading="lazy". Every single one downloads immediately. Your bandwidth bill is crying.`, 'Add loading="lazy" to images that aren\'t in the initial viewport.'));
        }

        // 13. Preload/preconnect hints
        const preloads = doc.querySelectorAll('link[rel="preload"], link[rel="preconnect"], link[rel="dns-prefetch"]');
        if (preloads.length >= 2) {
            results.push(pass('Resource hints (preload/preconnect)', `${preloads.length} resource hints found. You're telling the browser what's coming. Smart.`, `${preloads.length} hints`));
        } else if (preloads.length === 1) {
            results.push(warn('Resource hints (preload/preconnect)', 'One resource hint. It\'s a start, but you could preconnect to more third-party origins.', 'Add preconnect for fonts, CDNs, and analytics domains.', '1 hint'));
        } else {
            results.push(fail('Resource hints (preload/preconnect)', 'No preload or preconnect hints. Your browser discovers resources by accident, not by design.', 'Add <link rel="preconnect" href="..."> for critical third-party origins.'));
        }

        // 14. Page weight (HTML size)
        const htmlSize = new Blob([html]).size;
        const htmlKb = Math.round(htmlSize / 1024);
        if (htmlKb <= 100) {
            results.push(pass('HTML page weight', `${htmlKb}KB of HTML. Light and fast. Marie Kondo would be proud.`, `${htmlKb}KB`));
        } else if (htmlKb <= 300) {
            results.push(warn('HTML page weight', `${htmlKb}KB of HTML. That's getting chunky. Remember, this is just the HTML — not counting JS, CSS, and images.`, 'Look for inline SVGs, large data attributes, or server-rendered content that could be deferred.', `${htmlKb}KB`));
        } else {
            results.push(fail('HTML page weight', `${htmlKb}KB of HTML. Your HTML document alone is heavier than some entire websites.`, 'Audit for bloat: massive inline SVGs, duplicated content, server-rendered data blobs.', `${htmlKb}KB`));
        }

        // ─── CATEGORY 3: SEO Fundamentals (7) ───

        // 15. H1 exists
        const h1s = doc.querySelectorAll('h1');
        if (h1s.length >= 1) {
            results.push(pass('H1 tag exists', 'H1 found. Your page has a headline. Search engines know what you\'re about.', h1s[0].textContent.trim().substring(0, 60)));
        } else {
            results.push(fail('H1 tag exists', 'No H1 tag. Your page is a newspaper with no headline. Even Google looks confused.', 'Add a single <h1> tag that describes the page\'s main topic.'));
        }

        // 16. Single H1
        if (h1s.length === 1) {
            results.push(pass('Single H1 tag', 'Exactly one H1. Textbook. One page, one main heading, one purpose.'));
        } else if (h1s.length === 0) {
            results.push(fail('Single H1 tag', 'Zero H1 tags. You can\'t have too many H1s if you don\'t have any, I suppose.', 'Add exactly one H1 tag.'));
        } else {
            results.push(warn('Single H1 tag', `${h1s.length} H1 tags. Having multiple H1s is like a book with multiple titles. Confusing.`, 'Use one H1 for the main heading. Demote others to H2.', `${h1s.length} H1s`));
        }

        // 17. Canonical tag
        const canonical = doc.querySelector('link[rel="canonical"]');
        if (canonical && canonical.getAttribute('href')) {
            results.push(pass('Canonical tag', 'Canonical tag present. You\'re telling search engines which version of this page is the real one.', canonical.getAttribute('href')));
        } else {
            results.push(fail('Canonical tag', 'No canonical tag. If this page exists at multiple URLs, Google will just pick its favourite. You might not like the choice.', 'Add <link rel="canonical" href="..."> pointing to the preferred URL.'));
        }

        // 18. Meta robots (no noindex)
        const metaRobots = doc.querySelector('meta[name="robots"]');
        const robotsContent = metaRobots ? (metaRobots.getAttribute('content') || '').toLowerCase() : '';
        if (metaRobots && robotsContent.includes('noindex')) {
            results.push(fail('No noindex directive', 'Your robots meta tag says "noindex". You\'re literally telling Google to pretend you don\'t exist.', 'Remove "noindex" from your robots meta tag unless this is intentional.', robotsContent));
        } else {
            results.push(pass('No noindex directive', 'No noindex found. You actually want to be discovered. A bold strategy that usually pays off.', robotsContent || 'No robots meta tag (defaults to index)'));
        }

        // 19. Sitemap reference
        const hasSitemapLink = lowerHtml.includes('sitemap.xml') || lowerHtml.includes('sitemap_index.xml');
        if (hasSitemapLink) {
            results.push(pass('Sitemap reference', 'Sitemap reference found in the HTML. Search engines have a map to your content.'));
        } else {
            results.push(warn('Sitemap reference', 'No sitemap reference found in the HTML. You probably have one at /sitemap.xml, but there\'s no link to it from the page.', 'Reference your sitemap in robots.txt or add a link in the page.'));
        }

        // 20. Hreflang
        const hreflang = doc.querySelectorAll('link[hreflang]');
        if (hreflang.length > 0) {
            results.push(pass('Hreflang tags', `${hreflang.length} hreflang tags found. Your international SEO game is strong.`, `${hreflang.length} languages`));
        } else {
            results.push(warn('Hreflang tags', 'No hreflang tags. If your site is only in one language, this is fine. If not... Google might serve the wrong version to the wrong country.', 'Add hreflang tags if you have multilingual content.'));
        }

        // 21. JSON-LD structured data
        const jsonLd = doc.querySelectorAll('script[type="application/ld+json"]');
        if (jsonLd.length > 0) {
            results.push(pass('JSON-LD structured data', `${jsonLd.length} JSON-LD block(s) found. Rich snippets, knowledge panels, the works. You\'re speaking Google\'s language.`, `${jsonLd.length} blocks`));
        } else {
            results.push(fail('JSON-LD structured data', 'No JSON-LD structured data. You\'re leaving rich snippets on the table. Your competitors\' search results look better than yours.', 'Add <script type="application/ld+json"> with Organization, WebPage, or other relevant schema.'));
        }

        // ─── CATEGORY 4: Security Posture (7) ───

        // 22. HTTPS
        const isHttps = (finalUrl || '').startsWith('https://');
        if (isHttps) {
            results.push(pass('HTTPS', 'HTTPS is active. Your users\' data is encrypted in transit. This is the bare minimum in 2025 and you\'ve achieved it.'));
        } else {
            results.push(fail('HTTPS', 'Not using HTTPS? In 2025? Browsers literally warn users your site is unsafe. Fix this immediately.', 'Get an SSL certificate (Let\'s Encrypt is free) and redirect HTTP to HTTPS.'));
        }

        // 23. HSTS
        const hsts = getHeader(headers, 'strict-transport-security');
        if (hsts) {
            results.push(pass('Strict-Transport-Security', 'HSTS header is locked down tight. Someone here actually reads OWASP.', hsts));
        } else {
            results.push(fail('Strict-Transport-Security', 'No HSTS header. An attacker can downgrade your users to HTTP. It\'s like having a lock on your door but leaving the key outside.', 'Add Strict-Transport-Security: max-age=31536000; includeSubDomains'));
        }

        // 24. CSP
        const csp = getHeader(headers, 'content-security-policy');
        if (csp) {
            results.push(pass('Content-Security-Policy', 'CSP header found. You\'re telling browsers exactly what\'s allowed to run. XSS attackers hate this one trick.', csp.substring(0, 80) + '...'));
        } else {
            results.push(fail('Content-Security-Policy', 'No Content-Security-Policy header. Your site is a playground for XSS attacks. Any script from anywhere can run.', 'Add a Content-Security-Policy header. Start with a report-only policy and tighten over time.'));
        }

        // 25. X-Content-Type-Options
        const xcto = getHeader(headers, 'x-content-type-options');
        if (xcto && xcto.toLowerCase().includes('nosniff')) {
            results.push(pass('X-Content-Type-Options', 'nosniff header set. Browsers won\'t try to be clever about MIME types. Good.', xcto));
        } else {
            results.push(fail('X-Content-Type-Options', 'No X-Content-Type-Options: nosniff header. Browsers might MIME-sniff your files and interpret them as something you didn\'t intend.', 'Add X-Content-Type-Options: nosniff'));
        }

        // 26. X-Frame-Options
        const xfo = getHeader(headers, 'x-frame-options');
        if (xfo) {
            results.push(pass('X-Frame-Options', 'X-Frame-Options set. Clickjacking attempts will fail. Your users\' clicks go where they intended.', xfo));
        } else {
            results.push(warn('X-Frame-Options', 'No X-Frame-Options header. Your site can be embedded in iframes. Clickjacking is still a thing.', 'Add X-Frame-Options: DENY or SAMEORIGIN (or use CSP frame-ancestors).'));
        }

        // 27. Referrer-Policy
        const refPolicy = getHeader(headers, 'referrer-policy');
        if (refPolicy) {
            results.push(pass('Referrer-Policy', 'Referrer-Policy header set. You control what URL info gets leaked to other sites.', refPolicy));
        } else {
            results.push(warn('Referrer-Policy', 'No Referrer-Policy header. Full referrer URLs are sent to every third-party link your users click.', 'Add Referrer-Policy: strict-origin-when-cross-origin'));
        }

        // 28. Permissions-Policy
        const permPolicy = getHeader(headers, 'permissions-policy');
        if (permPolicy) {
            results.push(pass('Permissions-Policy', 'Permissions-Policy found. Camera, microphone, geolocation — all locked down to what you actually use.', permPolicy.substring(0, 80) + '...'));
        } else {
            results.push(fail('Permissions-Policy', 'No Permissions-Policy header. Any embedded content can request camera, mic, and geolocation access from your users.', 'Add Permissions-Policy: camera=(), microphone=(), geolocation=()'));
        }

        // ─── CATEGORY 5: AI Readiness (5) ───

        // 29. Semantic HTML
        const semanticTags = ['article', 'section', 'nav', 'main', 'aside', 'header', 'footer'];
        const foundSemantic = semanticTags.filter(tag => doc.querySelector(tag));
        if (foundSemantic.length >= 4) {
            results.push(pass('Semantic HTML usage', `${foundSemantic.length} semantic elements found (${foundSemantic.join(', ')}). AI crawlers and screen readers love this.`, foundSemantic.join(', ')));
        } else if (foundSemantic.length >= 2) {
            results.push(warn('Semantic HTML usage', `Only ${foundSemantic.length} semantic elements. You're using some, but AI models and accessibility tools benefit from more structure.`, 'Wrap your content in <main>, <article>, <nav>, <section> instead of generic <div>s.', foundSemantic.join(', ')));
        } else {
            results.push(fail('Semantic HTML usage', 'Almost no semantic HTML. Your page is a wall of <div>s. AI models, screen readers, and search engines are all squinting.', 'Use semantic elements: <main>, <nav>, <article>, <section>, <header>, <footer>.'));
        }

        // 30. Structured data richness
        let schemaTypes = [];
        jsonLd.forEach(el => {
            try {
                const data = JSON.parse(el.textContent);
                const extractTypes = (obj) => {
                    if (obj['@type']) schemaTypes.push(obj['@type']);
                    if (obj['@graph']) obj['@graph'].forEach(extractTypes);
                };
                extractTypes(data);
            } catch(e) {}
        });
        schemaTypes = [...new Set(schemaTypes)];
        if (schemaTypes.length >= 3) {
            results.push(pass('Structured data richness', `${schemaTypes.length} schema types found: ${schemaTypes.slice(0,5).join(', ')}. AI models can extract rich meaning from your pages.`, schemaTypes.join(', ')));
        } else if (schemaTypes.length >= 1) {
            results.push(warn('Structured data richness', `${schemaTypes.length} schema type(s). It's something, but adding more types gives AI and search engines a richer understanding.`, 'Add schema types like Organization, BreadcrumbList, FAQPage, etc.', schemaTypes.join(', ')));
        } else {
            results.push(fail('Structured data richness', 'Zero structured data types. AI models scraping your site have to guess what everything means. They will guess wrong.', 'Add JSON-LD with multiple schema types relevant to your content.'));
        }

        // 31. Meta description quality for AI
        if (metaDescContent.length >= 100) {
            results.push(pass('Meta description quality', 'Your meta description is substantial enough for AI to summarise your page accurately. When ChatGPT quotes you, it\'ll get it right.'));
        } else if (metaDescContent.length >= 50) {
            results.push(warn('Meta description quality', 'Your meta description is a bit thin for AI summarisation. AI models use this as a primary signal.', 'Write a clear, descriptive meta description of at least 100 characters.', `${metaDescContent.length} chars`));
        } else {
            results.push(fail('Meta description quality', 'Meta description is too short (or missing) for AI to work with. When AI tools summarise your site, they\'ll wing it.', 'Write a comprehensive meta description that accurately describes your page.'));
        }

        // 32. Heading hierarchy
        const headings = doc.querySelectorAll('h1, h2, h3, h4, h5, h6');
        let hierarchyOk = true;
        let prevLevel = 0;
        headings.forEach(h => {
            const level = parseInt(h.tagName.substring(1));
            if (level > prevLevel + 1 && prevLevel > 0) hierarchyOk = false;
            prevLevel = level;
        });
        if (headings.length > 0 && hierarchyOk) {
            results.push(pass('Clean heading hierarchy', 'Headings follow a clean H1 → H2 → H3 hierarchy. Screen readers and AI crawlers navigate your content easily.', `${headings.length} headings`));
        } else if (headings.length > 0) {
            results.push(warn('Clean heading hierarchy', 'Your headings skip levels (e.g. H1 straight to H3). It works for humans, but machines get confused about content structure.', 'Ensure headings don\'t skip levels: H1 → H2 → H3, not H1 → H3.', `${headings.length} headings`));
        } else {
            results.push(fail('Clean heading hierarchy', 'No headings at all. Your content has no structure. AI models see a flat wall of text.', 'Add headings (H1, H2, H3) to structure your content.'));
        }

        // 33. Alt text on images
        const imagesWithAlt = doc.querySelectorAll('img[alt]');
        const imagesWithGoodAlt = Array.from(imagesWithAlt).filter(img => img.getAttribute('alt').trim().length > 0);
        if (imgCount === 0) {
            results.push(pass('Image alt text', 'No images, no alt text needed. Minimalism wins.'));
        } else if (imagesWithGoodAlt.length === imgCount) {
            results.push(pass('Image alt text', 'Every image has alt text. Accessible, SEO-friendly, and AI can understand your visuals.', `${imgCount}/${imgCount} with alt`));
        } else if (imagesWithGoodAlt.length >= imgCount * 0.5) {
            const pct = Math.round(imagesWithGoodAlt.length / imgCount * 100);
            results.push(warn('Image alt text', `${pct}% of images have alt text. The rest are invisible to screen readers and AI.`, 'Add descriptive alt text to all images.', `${imagesWithGoodAlt.length}/${imgCount}`));
        } else {
            results.push(fail('Image alt text', `Most images are missing alt text. Screen readers see nothing. AI sees nothing. You're hiding your visual content from half the internet.`, 'Add alt="descriptive text" to every <img> tag.', `${imagesWithGoodAlt.length}/${imgCount}`));
        }

        // ─── CATEGORY 6: Modern Web (6) ───

        // 34. Viewport meta tag
        const viewport = doc.querySelector('meta[name="viewport"]');
        if (viewport) {
            results.push(pass('Viewport meta tag', 'Viewport meta tag present. Your site knows mobile exists. That puts you ahead of some government websites.', viewport.getAttribute('content')));
        } else {
            results.push(fail('Viewport meta tag', 'No viewport meta tag. Mobile users see a desktop-sized page squished onto a phone screen. It\'s 2025.', 'Add <meta name="viewport" content="width=device-width, initial-scale=1">'));
        }

        // 35. Responsive images
        const srcsetImages = doc.querySelectorAll('img[srcset], picture');
        if (imgCount === 0) {
            results.push(pass('Responsive images', 'No images to make responsive. Efficient by default.'));
        } else if (srcsetImages.length > 0) {
            results.push(pass('Responsive images (srcset/picture)', `${srcsetImages.length} responsive image(s) found. Different sizes for different screens. Your bandwidth bill thanks you.`, `${srcsetImages.length} responsive`));
        } else {
            results.push(warn('Responsive images (srcset/picture)', 'No srcset or <picture> elements. Every device downloads the same image size. Phones get desktop images.', 'Use srcset to serve appropriately sized images for each device.'));
        }

        // 36. Font-display: swap
        const fontLinks = doc.querySelectorAll('link[href*="fonts"]');
        const hasFontDisplaySwap = lowerHtml.includes('font-display:swap') || lowerHtml.includes('font-display: swap') || lowerHtml.includes('display=swap');
        if (fontLinks.length === 0 && !lowerHtml.includes('@font-face')) {
            results.push(pass('Font-display strategy', 'No custom fonts detected. System fonts are the fastest fonts. Your text renders instantly.'));
        } else if (hasFontDisplaySwap) {
            results.push(pass('Font-display strategy', 'font-display: swap detected. Text is visible immediately while custom fonts load. User-friendly.'));
        } else {
            results.push(warn('Font-display strategy', 'Custom fonts detected but no font-display: swap. Users might see invisible text while fonts load (FOIT).', 'Add &display=swap to Google Fonts URLs or set font-display: swap in @font-face.'));
        }

        // 37. No deprecated HTML tags
        const deprecatedTags = ['center', 'font', 'marquee', 'blink', 'big', 'strike', 'tt'];
        const foundDeprecated = deprecatedTags.filter(tag => doc.querySelector(tag));
        if (foundDeprecated.length === 0) {
            results.push(pass('No deprecated HTML tags', 'No deprecated HTML tags found. You\'ve moved on from the 90s. Not everyone has.'));
        } else {
            results.push(fail('No deprecated HTML tags', `Found deprecated tags: ${foundDeprecated.join(', ')}. Welcome to the 1990s. GeoCities called, they want their markup back.`, 'Replace deprecated tags with CSS equivalents.', foundDeprecated.join(', ')));
        }

        // 38. No document.write
        const inlineScripts = doc.querySelectorAll('script:not([src])');
        let hasDocWrite = false;
        inlineScripts.forEach(s => {
            if (s.textContent.includes('document.write')) hasDocWrite = true;
        });
        if (!hasDocWrite) {
            results.push(pass('No document.write', 'No document.write in inline scripts. Your page won\'t be blocked by synchronous DOM insertion.'));
        } else {
            results.push(fail('No document.write', 'document.write found in inline scripts. Chrome literally blocks this on slow connections. It\'s that bad.', 'Replace document.write with DOM manipulation (createElement, appendChild).'));
        }

        // 39. Charset declaration
        const charset = doc.querySelector('meta[charset]') || doc.querySelector('meta[http-equiv="Content-Type"]');
        if (charset) {
            results.push(pass('Charset declaration', 'Charset declared. Your page knows what encoding it\'s using. International characters render correctly.', charset.getAttribute('charset') || charset.getAttribute('content')));
        } else {
            results.push(fail('Charset declaration', 'No charset declaration. Your page might render "smart quotes" as garbled nonsense. Â anyone?', 'Add <meta charset="utf-8"> as the first element in <head>.'));
        }

        // ─── CATEGORY 7: Trust & Credibility (6) ───

        const links = Array.from(doc.querySelectorAll('a')).map(a => ({
            href: (a.getAttribute('href') || '').toLowerCase(),
            text: a.textContent.toLowerCase().trim()
        }));

        // 40. Privacy policy
        const hasPrivacy = links.some(l => l.href.includes('privacy') || l.text.includes('privacy policy') || l.text.includes('privacy'));
        if (hasPrivacy) {
            results.push(pass('Privacy policy link', 'Privacy policy link found. GDPR approves. Your legal team can sleep at night.'));
        } else {
            results.push(fail('Privacy policy link', 'No privacy policy link visible on the page. In the age of GDPR, CCPA, and everything-else-PA, this is... brave.', 'Add a visible link to your privacy policy, typically in the footer.'));
        }

        // 41. Terms link
        const hasTerms = links.some(l => l.href.includes('terms') || l.text.includes('terms of service') || l.text.includes('terms of use') || l.text.includes('terms & conditions') || l.text.includes('terms and conditions'));
        if (hasTerms) {
            results.push(pass('Terms/legal link', 'Terms link found. You have rules of engagement. Professional.'));
        } else {
            results.push(warn('Terms/legal link', 'No terms of service link visible. It\'s not always required, but it shows you take your platform seriously.', 'Add a terms of service link in the footer.'));
        }

        // 42. Contact link
        const hasContact = links.some(l => l.href.includes('contact') || l.text.includes('contact') || l.href.includes('mailto:'));
        if (hasContact) {
            results.push(pass('Contact page link', 'Contact link found. Users can actually reach a human. What a concept.'));
        } else {
            results.push(warn('Contact page link', 'No contact link visible. How do people reach you? Carrier pigeon? Smoke signals?', 'Add a contact page or mailto: link.'));
        }

        // 43. Social media links
        const socialDomains = ['twitter.com', 'x.com', 'linkedin.com', 'facebook.com', 'instagram.com', 'github.com', 'youtube.com', 'tiktok.com'];
        const socialLinks = links.filter(l => socialDomains.some(d => l.href.includes(d)));
        if (socialLinks.length >= 2) {
            results.push(pass('Social media links', `${socialLinks.length} social media links found. You exist beyond this website. Trust signals activated.`, `${socialLinks.length} platforms`));
        } else if (socialLinks.length === 1) {
            results.push(warn('Social media links', 'Only one social media link. Are you a one-platform company or did you forget the rest?', 'Add links to your active social profiles.', '1 platform'));
        } else {
            results.push(fail('Social media links', 'No social media links. In 2025, if you\'re not on social media, do you even exist? (Philosophically debatable. Practically: add some links.)', 'Add social media profile links, typically in the footer.'));
        }

        // 44. About page link
        const hasAbout = links.some(l => l.href.includes('about') || l.text.includes('about us') || l.text.includes('about'));
        if (hasAbout) {
            results.push(pass('About page link', 'About page link found. People can learn who you are. Transparency builds trust.'));
        } else {
            results.push(warn('About page link', 'No about page link visible. Who are you? What do you do? Your visitors are left wondering.', 'Add an "About" link in your navigation or footer.'));
        }

        // 45. Copyright notice
        const bodyText = doc.body ? doc.body.textContent : '';
        const hasCopyright = bodyText.includes('©') || lowerHtml.includes('&copy;') || bodyText.toLowerCase().includes('copyright');
        if (hasCopyright) {
            results.push(pass('Copyright notice', 'Copyright notice found. Legally speaking, you don\'t need it. But it makes you look established.'));
        } else {
            results.push(warn('Copyright notice', 'No copyright notice. Not legally required, but its absence makes a site feel unfinished.', 'Add "© 2025 Your Company" in the footer.'));
        }

        // ─── CATEGORY 8: Tech Debt Signals (5) ───

        // 46. jQuery detected
        const hasJQuery = lowerHtml.includes('jquery') || Array.from(scripts).some(s => (s.getAttribute('src') || '').toLowerCase().includes('jquery'));
        if (!hasJQuery) {
            results.push(pass('No jQuery detected', 'No jQuery. You\'ve evolved past the jQuery era. Modern DOM APIs do everything you need.'));
        } else {
            results.push(warn('jQuery detected', 'jQuery detected. It still works, but it\'s 2025. You\'re shipping 30KB of "$(document).ready" energy.', 'Consider migrating to vanilla JS or a modern framework. Most jQuery methods have native equivalents now.'));
        }

        // 47. Inline event handlers
        const inlineHandlers = doc.querySelectorAll('[onclick], [onload], [onmouseover], [onsubmit], [onchange], [onerror], [onfocus], [onblur]');
        if (inlineHandlers.length === 0) {
            results.push(pass('No inline event handlers', 'No inline onclick/onload handlers. Events are where they belong: in JavaScript files.'));
        } else if (inlineHandlers.length <= 3) {
            results.push(warn('Inline event handlers', `${inlineHandlers.length} inline event handler(s). A few won't hurt, but they make CSP harder and code messier.`, 'Move event handlers to addEventListener() in your JavaScript.', `${inlineHandlers.length} handlers`));
        } else {
            results.push(fail('Inline event handlers', `${inlineHandlers.length} inline event handlers. Your HTML reads like a JavaScript file from 2005.`, 'Move all event handling to addEventListener() in external scripts.', `${inlineHandlers.length} handlers`));
        }

        // 48. Deprecated HTML elements
        const moreDeprecated = ['applet', 'basefont', 'dir', 'frame', 'frameset', 'isindex', 'menu', 'noframes', 's', 'u'];
        const foundMoreDeprecated = moreDeprecated.filter(tag => doc.querySelector(tag));
        const allDeprecated = [...foundDeprecated, ...foundMoreDeprecated];
        if (allDeprecated.length === 0) {
            results.push(pass('No deprecated elements', 'Clean HTML with no deprecated elements. Your codebase has aged gracefully.'));
        } else {
            results.push(fail('Deprecated HTML elements', `Found deprecated elements: ${allDeprecated.join(', ')}. These haven't been cool since IE6 was the market leader.`, 'Replace with modern HTML and CSS equivalents.', allDeprecated.join(', ')));
        }

        // 49. Excessive inline styles
        const inlineStyleElements = doc.querySelectorAll('[style]');
        if (inlineStyleElements.length <= 5) {
            results.push(pass('Inline style attributes', `${inlineStyleElements.length} inline style attributes. Minimal and manageable.`, `${inlineStyleElements.length} elements`));
        } else if (inlineStyleElements.length <= 20) {
            results.push(warn('Inline style attributes', `${inlineStyleElements.length} inline style attributes. That's a lot of one-off styling that should probably be in a stylesheet.`, 'Move inline styles to CSS classes.', `${inlineStyleElements.length} elements`));
        } else {
            results.push(fail('Inline style attributes', `${inlineStyleElements.length} inline style attributes. At this point, why even have a stylesheet?`, 'Extract inline styles into CSS classes. Your future self will thank you.', `${inlineStyleElements.length} elements`));
        }

        // 50. HTML comment clutter
        const commentCount = (html.match(/<!--[\s\S]*?-->/g) || []).length;
        if (commentCount <= 5) {
            results.push(pass('HTML comment clutter', `${commentCount} HTML comments. Clean build output. No debug notes leaking to production.`, `${commentCount} comments`));
        } else if (commentCount <= 10) {
            results.push(warn('HTML comment clutter', `${commentCount} HTML comments in the source. Some might be TODO notes or debug markers leaking to production.`, 'Strip HTML comments from production builds.', `${commentCount} comments`));
        } else {
            results.push(fail('HTML comment clutter', `${commentCount} HTML comments. Your source code is having a full conversation with itself in public.`, 'Configure your build tool to strip HTML comments in production.', `${commentCount} comments`));
        }

        return results;
    };

    /* ───── Scoring & grading ───── */

    const categoryDefs = [
        { key: 'first-impressions', label: 'First Impressions', shortLabel: 'First Impressions', start: 1, count: 7 },
        { key: 'speed', label: 'Speed Signals', shortLabel: 'Speed', start: 8, count: 7 },
        { key: 'seo', label: 'SEO Fundamentals', shortLabel: 'SEO', start: 15, count: 7 },
        { key: 'security', label: 'Security Posture', shortLabel: 'Security', start: 22, count: 7 },
        { key: 'ai', label: 'AI Readiness', shortLabel: 'AI Readiness', start: 29, count: 5 },
        { key: 'modern', label: 'Modern Web', shortLabel: 'Modern Web', start: 34, count: 6 },
        { key: 'trust', label: 'Trust & Credibility', shortLabel: 'Trust', start: 40, count: 6 },
        { key: 'techdebt', label: 'Tech Debt', shortLabel: 'Tech Debt', start: 46, count: 5 },
    ];

    const computeGrade = (score) => {
        if (score >= 950) return 'A+';
        if (score >= 900) return 'A';
        if (score >= 850) return 'A-';
        if (score >= 800) return 'B+';
        if (score >= 750) return 'B';
        if (score >= 700) return 'B-';
        if (score >= 650) return 'C';
        if (score >= 550) return 'D';
        return 'F';
    };

    const overallRoasts = {
        'A+': "Your website is basically perfect. I tried to roast it and got burned instead.",
        'A':  "Impressive. A few minor nits, but your site is in the top tier. Whoever built this knows what they're doing.",
        'A-': "Very solid work. You're close to perfection — just a few tweaks away from the big leagues.",
        'B+': "Good, not great. You've got strong fundamentals but some gaps are showing.",
        'B':  "Decent. Like a B student — you did the work but didn't go the extra mile.",
        'B-': "Passable. There's a solid foundation here, but it needs polish.",
        'C':  "Average. Your site works, but it's not winning any awards. Time for an audit.",
        'D':  "Below average. Multiple areas need attention. Your competitors are doing better.",
        'F':  "This site needs CPR. Almost everything needs fixing. The good news? There's nowhere to go but up."
    };

    /* ───── Radar chart helpers ───── */

    const radarPointCalc = (index, total, value, cx, cy, radius) => {
        const angle = (Math.PI * 2 * index / total) - Math.PI / 2;
        return {
            x: cx + radius * value * Math.cos(angle),
            y: cy + radius * value * Math.sin(angle)
        };
    };

    const escapeXml = (s) => String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&apos;');

    /* ───── Component ───── */

    return {
        url: '',
        busy: false,
        error: '',
        resultsReady: false,
        progressLabel: 'Fetching page...',
        checksCompleted: 0,
        expandedCheck: null,
        challengeCopied: false,

        totalScore: 0,
        letterGrade: '',
        overallRoast: '',
        passCount: 0,
        warnCount: 0,
        failCount: 0,
        categories: [],
        allChecks: [],
        radarSvg: '',

        gradeColorClasses() {
            const g = this.letterGrade;
            if (g.startsWith('A')) return 'border-green-500 text-green-600 bg-green-50';
            if (g.startsWith('B')) return 'border-blue-500 text-blue-600 bg-blue-50';
            if (g === 'C') return 'border-amber-500 text-amber-600 bg-amber-50';
            return 'border-red-500 text-red-600 bg-red-50';
        },

        dotClass(status) {
            if (status === 'pass') return 'bg-green-100 text-green-700 border border-green-300';
            if (status === 'warn') return 'bg-amber-100 text-amber-700 border border-amber-300';
            return 'bg-red-100 text-red-700 border border-red-300';
        },

        detailBorderClass(status) {
            if (status === 'pass') return 'border-green-200 bg-green-50';
            if (status === 'warn') return 'border-amber-200 bg-amber-50';
            return 'border-red-200 bg-red-50';
        },

        badgeClass(status) {
            if (status === 'pass') return 'bg-green-100 text-green-700';
            if (status === 'warn') return 'bg-amber-100 text-amber-700';
            return 'bg-red-100 text-red-700';
        },

        buildRadarSvg() {
            const cats = this.categories;
            const total = cats.length;
            if (total === 0) return '';

            const cx = 250, cy = 210, radius = 130;
            const point = (i, value) => radarPointCalc(i, total, value, cx, cy, radius);

            // Colour based on overall grade
            const g = this.letterGrade;
            let strokeColor = '#ef4444';  // red
            let fillColor = 'rgba(239,68,68,0.15)';
            if (g.startsWith('A')) {
                strokeColor = '#10b981';
                fillColor = 'rgba(16,185,129,0.2)';
            } else if (g.startsWith('B')) {
                strokeColor = '#3b82f6';
                fillColor = 'rgba(59,130,246,0.2)';
            } else if (g === 'C') {
                strokeColor = '#f59e0b';
                fillColor = 'rgba(245,158,11,0.2)';
            }

            let svg = '<svg viewBox="0 0 500 420" class="w-full max-w-md" xmlns="http://www.w3.org/2000/svg">';

            // Background concentric polygons
            [0.25, 0.5, 0.75, 1.0].forEach(level => {
                const pts = cats.map((_, i) => { const p = point(i, level); return `${p.x},${p.y}`; }).join(' ');
                svg += `<polygon points="${pts}" fill="${level === 1.0 ? '#f9fafb' : 'none'}" stroke="#e5e7eb" stroke-width="1"/>`;
            });

            // Axis lines
            cats.forEach((_, i) => {
                const p = point(i, 1.0);
                svg += `<line x1="${cx}" y1="${cy}" x2="${p.x}" y2="${p.y}" stroke="#e5e7eb" stroke-width="1"/>`;
            });

            // Percentage gridlines at 25/50/75/100
            [25, 50, 75, 100].forEach(pct => {
                const p = point(0, pct / 100);
                svg += `<text x="${p.x + 4}" y="${p.y - 2}" font-size="9" fill="#9ca3af" font-family="system-ui, sans-serif">${pct}%</text>`;
            });

            // Data polygon
            const dataPts = cats.map((cat, i) => { const p = point(i, cat.pct / 100); return `${p.x},${p.y}`; }).join(' ');
            svg += `<polygon points="${dataPts}" fill="${fillColor}" stroke="${strokeColor}" stroke-width="2.5"/>`;

            // Data points
            cats.forEach((cat, i) => {
                const p = point(i, cat.pct / 100);
                svg += `<circle cx="${p.x}" cy="${p.y}" r="4" fill="${strokeColor}"/>`;
            });

            // Labels — anchor based on horizontal position so left labels don't get clipped
            cats.forEach((cat, i) => {
                const p = point(i, 1.22);
                const label = cat.shortLabel || cat.label;
                const pctText = cat.pct + '%';

                // Horizontal offset/anchor based on where the point sits relative to centre
                const dx = p.x - cx;
                let anchor = 'middle';
                let xOffset = 0;
                if (dx < -20) { anchor = 'end'; xOffset = -4; }
                else if (dx > 20) { anchor = 'start'; xOffset = 4; }

                svg += `<text x="${p.x + xOffset}" y="${p.y - 4}" text-anchor="${anchor}" font-size="12" font-weight="600" fill="#374151" font-family="system-ui, sans-serif">${escapeXml(label)}</text>`;
                svg += `<text x="${p.x + xOffset}" y="${p.y + 12}" text-anchor="${anchor}" font-size="12" font-weight="700" fill="${strokeColor}" font-family="system-ui, sans-serif">${pctText}</text>`;
            });

            svg += '</svg>';
            return svg;
        },

        shareTwitter() {
            const text = `My website just got roasted: ${this.letterGrade} (${this.totalScore}/1000) on the Website Roast tool. 50 checks, zero mercy. Can you beat my score?\n\nhttps://urlcv.com/tools/website-roast`;
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}`, '_blank');
        },

        shareLinkedIn() {
            const text = `I just ran my website through the Website Roast tool — 50 checks across SEO, security, performance, AI readiness, and more.\n\nResult: ${this.letterGrade} (${this.totalScore}/1000)\n\nTry it free: https://urlcv.com/tools/website-roast`;
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent('https://urlcv.com/tools/website-roast')}&summary=${encodeURIComponent(text)}`, '_blank');
        },

        copyChallenge() {
            const text = `I scored ${this.totalScore}/1000 (${this.letterGrade}) on the Website Roast — 50 checks for your website across SEO, security, speed, and more. Think you can beat me? https://urlcv.com/tools/website-roast`;
            navigator.clipboard.writeText(text).then(() => {
                this.challengeCopied = true;
                setTimeout(() => this.challengeCopied = false, 2000);
            });
        },

        async runAudit() {
            const rawUrl = this.url.trim();
            if (!rawUrl) return;

            // Normalise URL
            let targetUrl = rawUrl;
            if (!/^https?:\/\//i.test(targetUrl)) {
                targetUrl = 'https://' + targetUrl;
            }

            this.busy = true;
            this.error = '';
            this.resultsReady = false;
            this.checksCompleted = 0;
            this.progressLabel = 'Fetching page...';
            this.expandedCheck = null;

            // Fetch
            const result = await fetchUrl(targetUrl);
            if (!result.ok) {
                this.error = result.error;
                this.busy = false;
                return;
            }

            this.progressLabel = 'Running 50 checks...';

            // Small delay so the UI updates
            await new Promise(r => setTimeout(r, 50));

            // Run checks
            const checks = runChecks(result.html, result.headers, result.finalUrl || targetUrl);
            this.allChecks = checks;

            // Animate progress
            for (let i = 0; i < checks.length; i++) {
                this.checksCompleted = i + 1;
                if (i % 10 === 9) await new Promise(r => setTimeout(r, 30));
            }

            // Compute scores
            this.totalScore = checks.reduce((sum, c) => sum + c.score, 0);
            this.letterGrade = computeGrade(this.totalScore);
            this.overallRoast = overallRoasts[this.letterGrade];
            this.passCount = checks.filter(c => c.status === 'pass').length;
            this.warnCount = checks.filter(c => c.status === 'warn').length;
            this.failCount = checks.filter(c => c.status === 'fail').length;

            // Build categories
            this.categories = categoryDefs.map(def => {
                const catChecks = checks.filter(c => c.id >= def.start && c.id < def.start + def.count);
                const maxScore = def.count * 20;
                const catScore = catChecks.reduce((sum, c) => sum + c.score, 0);
                return {
                    key: def.key,
                    label: def.label,
                    shortLabel: def.shortLabel,
                    checks: catChecks,
                    score: catScore,
                    maxScore,
                    pct: Math.round(catScore / maxScore * 100),
                };
            });

            // Pre-render the radar SVG now that categories and grade are set
            this.radarSvg = this.buildRadarSvg();

            this.progressLabel = 'Done!';
            this.busy = false;
            this.resultsReady = true;

            // Scroll down to the results so users know there's more to see
            this.$nextTick(() => {
                window.scrollTo({ top: window.scrollY + 300, behavior: 'smooth' });
            });
        },
    };
}
</script>
@endpush
