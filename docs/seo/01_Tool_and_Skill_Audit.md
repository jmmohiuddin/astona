# 01 · Tool and Skill Audit: Astona SEO + AEO + GEO

Checked 4 Dec 2026 in this Claude Code cloud session. Each row says what was **actually tested** and what happened. "Not tested" means only that the tool is listed.

## 1. Data tools (MCP connectors and web access)

| Tool | Status | Tested how / result | What it's used for here |
| --- | --- | --- | --- |
| **Google Keyword Planner** (via the AdWhispr connector) | **Working** | 9 runs with geo = Bangladesh: monthly volume, paid competition and CPC came back | Real BD search volumes → `03_All_Course_Keyword_Research` |
| Google Keyword Planner (via Supermetrics) | Not connected | Google Ads source `AW` is `NOT_AUTHENTICATED` | Spare route if a Google Ads account is linked |
| **Ahrefs** | **Free plan only** | `public-domain-rating-free` works. `keywords-explorer-overview`, `serp-overview` and `management-projects` returned "Insufficient plan" | Competitor DR only. No KD, SERP owners, backlinks, site audit, Brand Radar or GSC data |
| Google Search Console | **Not available** | No GSC connector in the session. Ahrefs' GSC tools need a paid project | Blocked: the owner must verify the site and grant access |
| Google Analytics 4 | **Not available** | Supermetrics GA4 source is `NOT_AUTHENTICATED` | Blocked: the site already sends GA4 events (code); access is needed |
| AnswerMyQuest | **Unreachable** | answermyquest.com is blocked by this environment's network; Exa fetch failed | Substituted with Tavily/Exa question mining (see `06 AEO`) |
| PageSpeed Insights API | **Reachable, no quota** | googleapis.com answered with HTTP 429 (the shared anonymous daily quota is used up) twice | Needs a free API key, or a manual run at pagespeed.web.dev |
| Google Rich Results Test / Schema validator | Not reachable | search.google.com and validator.schema.org are blocked by the network policy | Schema drafts were checked against schema.org by reading. Validate manually before release |
| Bing Webmaster Tools | Not reachable / no connector | – | Recommended (free) after GSC |
| Semrush, Screaming Frog, Similarweb | Not installed / failed to connect | Similarweb's plugin MCP failed to connect (proxy) | Not needed now; Tavily map + code review cover the crawl |
| **Tavily** (search, extract, map) | **Working** | Read astona.com.bd page text and llms.txt; competitor and question SERPs | Site content audit, SERP proxy, AEO questions, brand mentions |
| **Exa** | Working (search) | Fetching answermyquest.com failed | Second search index for GEO checks |
| Direct fetch of astona.com.bd (curl, headless Chromium) | **Blocked** | Proxy refuses astona.com.bd, google.com and archive.org. robots.txt and wp-sitemap.xml failed through Tavily too | Raw HTML, headers, robots and sitemap must be checked from the owner's browser or GSC |
| **GitHub repo** `jmmohiuddin/astona` | **Working** | Full code read | Technical SEO code audit (templates, JSON-LD, robots) |
| **Google Drive** | **Working** | Found the `ASTONA ` folder and existing content and marketing files | Deliverables go into `Astona SEO/` (created in this session) |
| Hostinger connector | Available, not used | Hosting operations only | Out of scope: no hosting or DNS change without approval |
| ChatGPT / Gemini / Perplexity / Copilot | **No access from here** | No connector can query these engines | The AI-visibility baseline must be run manually (protocol in `07 GEO`) |

## 2. Installed SEO / AEO / GEO skills and agents

| Plugin / skill | Capability (from its own description) | Used? | How |
| --- | --- | --- | --- |
| `searchfit-seo` agents: **seo-auditor**, competitor-analyzer, content-strategist | Autonomous audit / competitor / content plan | **seo-auditor: yes** | Independent cross-check of the code audit, given the code but not my conclusions |
| `searchfit-seo` skills: keyword-clustering, internal-linking, schema-markup, content-brief, on-page-seo, technical-seo, ai-visibility | Methods and checklists | Yes (methods) | Clustering K1–K16, internal-link plan, schema drafts, course page briefs |
| `seo-aeo-geo-ultimate` (27 skills: seo orchestrator, seo-geo, seo-aeo, seo-local, seo-schema, seo-technical, seo-plan, seo-action-plan, ai-search-research, ai-visibility-monitor, optimise-seo …) | Evidence-labelled SEO/AEO/GEO workflows; `optimise-seo` implements only approved changes | Yes (method) | Evidence labels, access-gap reporting, approval-gated action plan. `optimise-seo` **not used**: no change is approved |
| `seo-audit` plugin: technical-seo-code-audit, seo-fix-plan, search-console-data-review | Code audit → ticketed fix plan; GSC export analysis | Yes / pending | Code audit (`03`), fix plan (`13`). GSC review waits for an export |
| `aeo:aeo`, `aeotester:audit`, `aeo-brand-scan:scan` | AEO/GEO checklists; brand scan needs live engine access | Checklist only | The brand scan would need ChatGPT/Perplexity access, which this session doesn't have |
| `seo-writers` (draft-article, audit-eeat, audit-tone-honesty …) | Article drafting and editorial QA | **Not yet** | For Phase 5 articles, once facts are approved. No drafts published |
| `marketing:seo-audit`, `small-business:seo-ai-visibility`, `seo-geo-consultant` | Overlapping general audits | Not used | They duplicate the skills above, so I didn't run them twice |
| general-purpose agents | Research delegation | Yes | AEO question research; GEO entity and citation research; course strategies |

**Nothing was installed.** The skills already present cover every SEO, AEO and GEO area in the brief, so a new plugin would only duplicate them.

## 3. What would unlock the most (in order)

1. **Search Console** (free): verify `astona.com.bd` and add the analyst. This unlocks indexing, queries and the CWV baseline.
2. **GA4 Viewer access** (free): organic conversions.
3. **Google Business Profile** status and access (free): local pack.
4. **PageSpeed Insights API key** (free): CWV lab data from here.
5. **Ahrefs Lite** (paid; owner decision): KD, SERP owners, competitor keywords and backlinks, Site Audit, Brand Radar (AI visibility).
6. **Network allowance** for astona.com.bd in this environment (optional): raw HTML, robots and sitemap checks.
