# urlcv/website-roast

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Enter any URL and get a brutal-but-beautiful report card grading your website across 50 dimensions with a score out of 1000, a letter grade (A+ to F), and sharp roast commentary.

> **Live demo:** [urlcv.com/tools/website-roast](https://urlcv.com/tools/website-roast)
> This package powers the free Website Roast tool on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## Features

- **50 checks** across 8 categories: First Impressions, Speed Signals, SEO Fundamentals, Security Posture, AI Readiness, Modern Web, Trust & Credibility, Tech Debt Signals
- **Score out of 1000** with letter grade (A+ to F)
- **SVG radar chart** showing strengths and weaknesses
- **Roast commentary** — witty, opinionated, technically accurate feedback for every check
- **Fix suggestions** — actionable advice for every failing check
- **Share button** — pre-populated social post with score
- **Challenge button** — copy a link to send to friends
- **Fully client-side** — all 50 checks run in your browser after a single server-side fetch
- **Mobile responsive** — works on all screen sizes

---

## Why "50 checks for tool #50"?

This is tool #50 in the URLCV daily tools challenge. The biggest, most shareable, most ambitious tool yet.

---

## How it works

1. User enters a URL
2. The page HTML and headers are fetched via a server-side proxy (bypasses CORS)
3. All 50 checks run client-side in Alpine.js
4. A score, letter grade, radar chart, and roast commentary are rendered
5. Users can share their score or challenge friends

---

## Free online tool

Use the free online version at:

**[urlcv.com/tools/website-roast](https://urlcv.com/tools/website-roast)**

Enter any URL and get your website's report card instantly. No signup required.

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT — see [LICENSE](LICENSE).
