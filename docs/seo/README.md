# Astona SEO Initialization (First Assignment)

Prepared 4 December 2026 for owner approval. **Nothing on astona.com.bd was changed, published, purchased or sent to anyone.** All files here are drafts.

This builds on two earlier deliverables: the *Astona SEO Initialization Report* (1 Dec 2026) and the *AEO and GEO Prompt and Work Pack* (2 Dec 2026). Where this pack confirms or corrects them, it says so.

## Summary

1. **The live site runs this repository's code**, but its page content was never finalised. The live FAQ page is word for word the placeholder text in `wp-content/plugins/coaching-platform/includes/class-seeder.php:140`. So the "online/hybrid batches" and "bKash coming soon" answers that conflict with the course pages are demo data, not business decisions. Several SEO fixes are therefore code changes in this repo, not plugin settings.
2. **The site is thin and unproven where searchers decide.** 12 course pages hold the only real content. Faculty, Results, Success Stories, Gallery, Blog and Notices are all live "coming soon" pages. There are no instructors, certificate wording, batch dates or student proof, while every competitor in search shows fees, hours and certification.
3. **No search data exists yet.** The Ahrefs connector works but is on the **Free plan**: Keywords Explorer and SERP Overview both return "Insufficient plan", and only Domain Rating is available. Search Console and GA4 are not connected, and AnswerMyQuest could not be reached. Every keyword in this pack is a **seed without volume**. None was invented as data.

## What is in this folder

| File | Contents | Maps to brief section |
| --- | --- | --- |
| [01-knowledge-base.md](01-knowledge-base.md) | Document inventory, business model, courses (verified from live pages), audiences, information gaps, document-vs-site conflicts | 2, 23.1–4 |
| [02-website-seo-audit.md](02-website-seo-audit.md) | **ASTONA_COMPLETE_WEBSITE_SEO_AUDIT**: page inventory, technical and code findings with file:line, page-by-page issues, priorities | 3, 10, 11, 23.5–6, 23.14 |
| [03-competitor-analysis.md](03-competitor-analysis.md) | Competitors found in live search, classified, with Ahrefs DR and what each page shows | 6, 23.9, 23.15 |
| [04-keyword-and-question-plan.md](04-keyword-and-question-plan.md) | Master keyword research plan, clusters, page map (anti-cannibalisation), Bengali/English/Banglish seeds, question bank | 5, 7, 8, 9, 16, 23.10–13, 23.16 |
| [05-roadmap-access-and-drive.md](05-roadmap-access-and-drive.md) | Roadmap with gates, missing access and permissions, proposed Google Drive structure, decisions needed | 17, 18, 19, 21, 23.17–20 |
| [ASTONA_SEO_MASTER_TRACKER.csv](ASTONA_SEO_MASTER_TRACKER.csv) | Tracker with the columns from the brief, pre-filled with the actionable items | 19 |
| [keyword-seeds.csv](keyword-seeds.csv) | Seed keyword database (no volumes: blank until a data source is connected) | 7 |

## Tool access, as tested today

| Tool | Status | What I could do |
| --- | --- | --- |
| Ahrefs (MCP connector) | Connected, **Free plan** | Domain Rating for Astona and 20 competitors. Keywords Explorer, SERP Overview, Site Explorer, Site Audit, Rank Tracker, Content Gap, Link Intersect and Brand Radar need a paid plan |
| astona.com.bd | Not reachable directly from this environment (network policy) | Read all public pages through a page-extraction service (Tavily): text, headings, links. **Raw HTML (meta tags, JSON-LD, alt text) not visible**, so those items are taken from the codebase or the 1 Dec browser audit and marked as such |
| Codebase (`jmmohiuddin/astona`) | Read in full where SEO-relevant | Code-level findings with file and line |
| AnswerMyQuest | **Not reachable** (fetch failed through two services; no search results for the domain) | Nothing. Substitutes used: live search results and the documents' own questions |
| Google Search Console / GA4 | Not connected | Nothing. Indexation is **unverified** |
| Google Drive | Connector available | **Not used**: folder creation held for your approval |
| Live web search (Tavily) | Working | Competitor discovery and SERP snapshots, read as snippets unless stated |

## Decisions needed from you (short list; detail in 05)

1. Fees and the 40% discount: are the struck-through prices and "৪০% ছাড়" permanent? Is any course free (the documents' Phase 1 model)?
2. Certificate and accreditation wording. Your rule bans naming NSDA and Crystal Rehabilitation Care in copy, yet the live About page and the CBT&A course description both name NSDA, and About names CRC. Remove them, or relax the rule?
3. Are the four beauty courses in SEO scope? They are training courses, but the rule against promoting salon or parlour services needs your reading.
4. Upgrade Ahrefs (at least Lite) **or** approve Google Keyword Planner and Search Console as the data source.
5. Verify astona.com.bd in Search Console and grant GA4 read access.
6. Approve (a) creating the Drive folder and tracker, and (b) the P0 change list in the audit for Nimikh to implement.
