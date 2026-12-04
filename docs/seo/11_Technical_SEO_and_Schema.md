# 11 · Technical SEO and Structured Data: Implementation Specs

These are proposed changes for the developer (Nimikh). **None has been applied.** Each needs your approval, and first the **R1 check** (is the repo the deployed code?). File paths are in `jmmohiuddin/astona`. Issue IDs refer to `03_Website_SEO_Audit.md`.

## 1. P0 technical tickets (no business decision needed)

| # | Issue | Change | File(s) | Acceptance / validation |
| --- | --- | --- | --- | --- |
| TS-1 | T2 lang | Front end only: `add_filter('language_attributes', fn($o) => is_admin() ? $o : 'lang="bn-BD"')`, or set the Site Language to bn_BD | `themes/coaching-theme/functions.php` | View source: `<html lang="bn-BD">` on the home, course and FAQ pages |
| TS-2 | S1/S7 entities | Run every string in the JSON-LD through `CC_Blog::plain()` (it already decodes entities and strips tags) | `includes/class-seo.php:54,63,83,95,96,100` | JSON-LD shows "Skin Care Level 2 & 3", not `&#038;` |
| TS-3 | S5 Offer.category | `'category' => ( (float) $batch['price'] > 0 ) ? 'Paid' : 'Free'` | `class-seo.php:114` | Rich Results Test → Course info: no category error |
| TS-4 | S6 workload | Add `'courseWorkload' => 'PT' . (int) $hours . 'H'` and `'inLanguage' => 'bn'` to each CourseInstance; hours come from the course duration meta | `class-seo.php:135-148` | Rich Results Test: no missing schedule/workload warning |
| TS-5 | C2 empty pages | `wp_robots` filter: `noindex, follow` on faculty, results, success-stories, gallery, blog and notices while each is empty (the filter already exists in the portal router) | new mu-plugin or `class-seo.php` | Meta robots on each page; GSC "Excluded by noindex" |
| TS-6 | A2 llms.txt | Disable the Hostinger Tools llms.txt generator, then upload the curated file (draft in `07_GEO_Entity_and_Citation_Plan.md` §5.1) after facts are confirmed | Hostinger plugin setting + file | `/llms.txt` lists courses and no "not reviewed by a lawyer" text |
| TS-7 | N1 NAP | Set the real NAP via the `astona_contact` filter (or an option) and reuse it in the schema | `functions.php:128-134` | Footer and Contact show the real address on mobile |
| TS-8 | C4 hero | Render slides 2–4 as `<p>`, not `<h2>` | front-page template | One H1, no duplicate H2s |
| TS-9 | L1 phone label | "01410356991 / 01410356992" | header.php | Visual check |

## 2. P1 tickets (after owner decisions 1–3, 7)

| # | Issue | Change | Validation |
| --- | --- | --- | --- |
| TS-10 | T3/T4 titles and descriptions | Add a meta box for `cc_course` and `page` that reuses `CC_Blog::META_DESC` and the title override; output `<meta name="description">`. Copy per course is in `05 Course SEO` | View source; GSC → titles rewritten? |
| TS-11 | O1 Open Graph | og:title / description / url / image (course thumbnail or logo) / type / `og:locale=bn_BD` on all public templates | Facebook Sharing Debugger |
| TS-12 | S2 Organisation | Full EducationalOrganization + LocalBusiness node (draft `07_GEO_Entity_and_Citation_Plan.md` §5.2); Course `provider` → `{"@id": "https://astona.com.bd/#organization"}` | Schema validator: one org node, referenced by id |
| TS-13 | S3 Breadcrumbs | Visible breadcrumb + BreadcrumbList: Home › Courses › {Category} › {Course} | Rich Results Test: Breadcrumbs valid |
| TS-14 | S4 FAQPage | FAQPage on `/faq/` that mirrors visible Q&A only (draft in `06 AEO`; 3 Qs held until facts are confirmed). Expect no FAQ rich result: Google limits it to government and health sites | Validator passes; visible text = JSON-LD text |
| TS-15 | T6 archive canonical | `rel=canonical` to `/courses/` on filtered views; `noindex,follow` when `mode` is set; ItemList respects the filter | GSC duplicate-canonical report |
| TS-16 | T7 templates | `taxonomy-cc_category.php` (category landing page with an intro) and `single-cc_faculty.php`, or make `cc_faculty` non-queryable | Category URL shows a real H1 and intro |
| TS-17 | C5 forms | Static "How to apply" steps and documents in HTML; success text rendered only after submit | Tavily/GSC rendered text has no "ধন্যবাদ" before submit |
| TS-18 | T8 | Delete "Hello world!", "Sample Page", "Uncategorized" if they are present | `wp-sitemap.xml` |
| TS-19 | T9/T10 | Restrict the `cc_portal` query var; production `blog_public` admin notice | `/?cc_portal=login` → normal home |

## 3. Course schema target (per course page, verified properties only)

```json
{
  "@context": "https://schema.org",
  "@type": "Course",
  "@id": "https://astona.com.bd/courses/dementia-caregiving-level-3/#course",
  "name": "Dementia Caregiving Level 3",
  "alternateName": "ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩",
  "description": "<plain-text summary from the page>",
  "inLanguage": "bn",
  "educationalLevel": "Level 3",
  "timeRequired": "PT360H",
  "coursePrerequisites": "Class 10 pass",
  "provider": { "@id": "https://astona.com.bd/#organization" },
  "hasCourseInstance": [{
    "@type": "CourseInstance",
    "courseMode": "onsite",
    "courseWorkload": "PT360H",
    "location": { "@id": "https://astona.com.bd/#organization" }
  }],
  "offers": [{ "@type": "Offer", "category": "Paid", "price": "[CONFIRM: decision 1]", "priceCurrency": "BDT" }]
}
```

Rules: no `aggregateRating` or `review` until genuine reviews are shown on the page; no `educationalCredentialAwarded` until the certificate wording is confirmed (decision 2); `offers` only after decision 1; `startDate` only for a real batch.

## 4. Checks that need tools I don't have here

PageSpeed / CWV (API key, or pagespeed.web.dev) · Rich Results Test and validator.schema.org (blocked here) · a crawl for broken links and redirects (Screaming Frog free ≤500 URLs, or Ahrefs Site Audit) · robots.txt and sitemap re-check (fetch failed here) · mobile usability on a real Android phone over 4G.
