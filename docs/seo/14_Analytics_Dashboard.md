# 14 · Analytics and Performance Dashboard (specification)

**No baseline numbers exist yet.** GSC is not verified for this account, GA4 access is not granted, and there is no GBP. This page specifies what to track and where it comes from. Nothing below has been measured, and no number on this page is a result.

## Data sources

| Source | Access status (4 Dec) | Used for |
| --- | --- | --- |
| Google Search Console | Not available | Clicks, impressions, CTR, position, indexed pages, queries per course page |
| GA4 (the site already sends events: `begin_admission`, form submits, calls) | Not available | Organic sessions, landing pages, conversions, AI referrals |
| Google Business Profile Insights | No GBP | Calls, direction requests, profile views |
| Ahrefs (Free) | DR only | Domain Rating, referring domains (paid for detail) |
| Manual AI-visibility log (`07_GEO_Entity_and_Citation_Plan.md` §6) | Protocol ready | Mentions, citations, accuracy, competitor mentions |
| Admissions log (front desk / CRM) | [CONFIRM what exists] | Enquiry → admission by source |

## Dashboard layout (Looker Studio, free; one page per section)

| Section | Metric | Source | Breakdown |
| --- | --- | --- | --- |
| SEO | Organic clicks, impressions, CTR, avg position | GSC | Page group: home / caregiving / beauty / English / business / FAQ / blog |
| SEO | Indexed pages vs. sitemap | GSC Pages | – |
| SEO | Organic sessions and landing pages | GA4 (session default channel = Organic Search) | Course page |
| SEO | Tracked keywords (the P1 list in 04_Keyword_to_Page_Mapping) | GSC query filter (free) or Ahrefs Rank Tracker (paid) | Keyword |
| AEO | Question coverage: share of the 85 bank questions answered on the site | 06 AEO sheet | Course family |
| AEO | FAQ page clicks, and impressions for question-style queries (regex `^(কি|কী|কিভাবে|how|what|koto)`) | GSC | – |
| GEO | AI mentions / citations / accuracy per engine | Manual log | Engine, prompt |
| GEO | AI referral sessions (referrers chatgpt.com, perplexity.ai, gemini.google.com, copilot.microsoft.com) | GA4 | Referrer |
| Local | Calls, directions, profile views | GBP | Month |
| Business | Admission form starts and submits, call and WhatsApp clicks | GA4 events | Channel, course |
| Business | Enquiry → admission rate, organic | Admissions log + GA4 | Course |

## Rules

Baseline first (4 weeks of GSC/GA4 data), then monthly comparisons. Keep tracking separate from the ads funnel's UTMs (`utm_medium=organic` for GBP, `utm_medium=social` for profile bio links). Label every number with its source and date range.
