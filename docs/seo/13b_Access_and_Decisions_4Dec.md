# 05 · SEO Roadmap, Missing Access, Google Drive Structure, Decisions

## 1. Roadmap (phases from the brief, with gates)

| Phase | Status 4 Dec | Next actions | Gate to move on |
| --- | --- | --- | --- |
| 1 Discovery | **Done** | – | – |
| 2 Audit | **Done to the extent of access**: content, code, schema and structure. Not done: indexation, crawl/broken links, CWV field data, backlinks | GSC verification; Ahrefs Site Audit (paid) or a Screaming Frog crawl | GSC Pages report read |
| 3 Keyword research | **Seeds only** (blocked by data access) | Run seeds in Ahrefs/Keyword Planner; manual SERP checks for P1 clusters | Volumes and SERP owners recorded for all P1/P2 seeds |
| 4 Strategy | Draft (clusters, URL map, schema plan) | Re-prioritise with real data; final keyword map | Owner approves keyword map |
| 5 Implementation | Not started (needs approval per change) | P0 list in audit §6 | Each change approved, then verified live |
| 6 Content | Not started | FAQ rewrite; course-page certificate, batch and instructor sections; first 3 articles | Owner supplies facts |
| 7 Authority | Not started | Google Business Profile; consistent NAP on Facebook and directories; education listings; no outreach without approval | GBP verified |
| 8 Monitoring | Not started | GSC + GA4 baseline; monthly AI-visibility check (2 Dec protocol) | 4 weeks of GSC data before targets |
| 9 Optimisation | – | Monthly | – |

**Suggested first 30 days**
- Week 1: GSC + GA4 access; P0 technical fixes (lang, entity bug, noindex on empty pages, phone label); confirm which code is deployed (audit R1).
- Week 2: Owner decisions 1–3; FAQ rewrite; Organisation schema with full NAP; Google Business Profile claimed.
- Week 3: Titles and descriptions for 12 courses + home; Breadcrumb + FAQPage markup; new llms.txt.
- Week 4: Keyword data run (if access); caregiving hub page brief; first article; first monthly report with the GSC baseline.

## 2. Missing access, information and permissions

| Need | Why | Who | Cost / effort |
| --- | --- | --- | --- |
| Ahrefs paid plan (Lite or above) **or** approval to use Google Keyword Planner | Volumes, KD, SERP owners, competitor keywords, Site Audit, Rank Tracker | Owner | Ahrefs: subscription. Keyword Planner: free with a Google Ads account (ranges only without spend) |
| Search Console: verify `astona.com.bd` (domain property) and add me as a user | Indexation, queries, CWV | Owner / Nimikh (DNS TXT at Hostinger) | Free |
| GA4: Viewer access | Organic sessions and conversions. Note: the plugin already emits consent-gated GA4 events (`includes/analytics/class-ga4.php`), so confirm the measurement ID is set in production | Owner / Nimikh | Free |
| Google Business Profile status | Local pack, NAP consistency | Owner | Free |
| Facebook page URL and other social profiles | `sameAs`, entity consistency | Owner | – |
| Correct AnswerMyQuest address, or approval of substitutes | The given domain did not load through two services | Owner | – |
| Which code is deployed (repo vs. live drift) | Fixes must land on the real version | Nimikh | – |
| Network access from this environment to astona.com.bd | To read raw HTML, meta tags and JSON-LD directly instead of via an extractor | Environment setting (optional) | – |
| Owner facts | Certificate wording, instructors, batch dates, CBT&A details, payment methods, permanent price | Owner | – |

## 3. Proposed Google Drive structure (NOT created; awaiting approval)

```
Astona SEO/
├── 01 SEO Strategy/          Master SEO Strategy · SEO Roadmap · SEO Goals and KPIs
├── 02 Website Audits/        Technical SEO Audit · On-Page SEO Audit · Content Audit · Website Architecture Audit
├── 03 Keyword Research/      Master Keyword Database · Course · Bengali · English · Banglish · Long-Tail · Competitor · Clusters
├── 04 Question Research/     AnswerMyQuest Research · Ahrefs Questions · Google SERP Questions · FAQ Opportunities
├── 05 Competitor Analysis/   Competitor SEO Reports · Content Gaps · Backlinks · Keyword Analysis
├── 06 Content Strategy/      Topic Clusters · Content Calendar · Article Briefs · SEO Landing Page Briefs
├── 07 SEO Content/           Published · Drafts · Course Page Optimization · FAQ · Bengali · English
├── 08 Technical SEO/         Recommendations · Schema Markup · Indexation · Page Speed · Internal Linking
├── 09 Off-Page SEO/          Backlink Opportunities · Outreach Prospects · Link Building Reports
├── 10 Analytics & Reporting/ Monthly · Ranking · Traffic · Conversion · Performance Analysis
├── 11 AEO & GEO/             AI Search Research · Brand Visibility · AI Question Research · AI Citation Opportunities
└── 12 QA & Approval/         Pending Review · Approved · Revisions · Final Reports
```

On approval, I would create it with the Drive connector. Files would go in as follows: 01-knowledge-base and 05 to *01 SEO Strategy*; 02 audit to *02 Website Audits*; 03 to *05 Competitor Analysis*; 04 and keyword-seeds to *03 Keyword Research*; the tracker CSV as the Google Sheet **ASTONA_SEO_MASTER_TRACKER** at the root. I would mark each file done only after confirming its upload.

## 4. KPIs (baseline first; no targets until 4 weeks of GSC data)

Visibility: impressions, clicks, CTR, average position, non-brand share · Traffic: organic sessions, course-page landings · Business: admission form starts and submits, call and WhatsApp clicks (events already exist: `begin_admission` in `header.php`) · Technical: indexed pages, critical issues, CWV · Authority: referring domains (Ahrefs DR is 0.0 today, VERIFIED 4 Dec), brand mentions · AI: monthly mention, citation and accuracy check per the 2 Dec protocol.

## 5. Decisions needed from the owner

1. **Pricing:** are the 40% discount and struck-through list prices permanent? Is any course free? (Affects titles, schema `offers`, FAQ and the documents' free-to-paid model.)
2. **Accreditation wording:** what may be said about certificates? Remove the NSDA mentions (About; CBT&A card and description) and the CRC mention (About), or relax the rule?
3. **Beauty scope:** are Skin Care, Beautification, Makeup Art and Hair Care in SEO scope as training courses?
4. **Delivery and payment:** campus only? Which payment methods and instalments? (Replaces the seed FAQ.)
5. **Empty pages:** noindex them, or remove them from the menu, until content exists?
6. **Unsourced claims:** may the "demand abroad" sections and "job support / overseas employment" lines be softened?
7. **Brand form:** one display name (e.g. "Astona") and one Bengali form.
8. **Data access:** Ahrefs upgrade or Keyword Planner; GSC and GA4 access.
9. **Drive:** create the folder and tracker as above?
10. **Implementation:** approve the P0 list for Nimikh.
