<?php

declare(strict_types=1);

namespace URLCV\WebsiteRoast\Laravel;

use App\Tools\Contracts\ToolInterface;

class WebsiteRoastTool implements ToolInterface
{
    public function slug(): string
    {
        return 'website-roast';
    }

    public function name(): string
    {
        return 'Website Roast';
    }

    public function summary(): string
    {
        return '50 checks for tool #50. Enter any URL and get a brutal-but-beautiful report card with a score out of 1000, letter grade, and sharp roast commentary.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Website Roast — 50 Checks for Tool #50

Enter any URL and get an instant, brutally honest report card grading your website across **50 dimensions**:

- **First Impressions** — title, meta, favicon, Open Graph
- **Speed Signals** — scripts, stylesheets, images, page weight
- **SEO Fundamentals** — headings, canonical, structured data
- **Security Posture** — HTTPS, HSTS, CSP, security headers
- **AI Readiness** — semantic HTML, structured data, heading hierarchy
- **Modern Web** — viewport, responsive images, charset, deprecated tags
- **Trust & Credibility** — privacy, terms, contact, social links
- **Tech Debt Signals** — jQuery, inline handlers, HTML comments

### How it works

1. Enter a URL — the page is fetched server-side (bypasses CORS)
2. All 50 checks run instantly in your browser
3. Get a score out of 1000, a letter grade (A+ to F), and a radar chart
4. Every check includes a roast comment and a fix suggestion
5. Share your score — challenge your friends to beat it

### Why this tool?

This is **tool #50** in the URLCV daily tools challenge. "50 checks for tool #50" — the narrative writes itself.
MD;
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function categories(): array
    {
        return ['web', 'security', 'seo'];
    }

    public function tags(): array
    {
        return ['website-audit', 'seo', 'security', 'performance', 'roast', 'report-card', 'grader'];
    }

    public function inputSchema(): array
    {
        return [
            'url' => [
                'type'        => 'text',
                'label'       => 'Website URL',
                'placeholder' => 'https://example.com',
                'required'    => true,
                'max_length'  => 2048,
            ],
        ];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function rateLimitPerMinute(): int
    {
        return 20;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 100;
    }

    public function frontendView(): ?string
    {
        return 'website-roast::website-roast';
    }
}
