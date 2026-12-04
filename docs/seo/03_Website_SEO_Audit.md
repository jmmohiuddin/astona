# 02 · ASTONA_COMPLETE_WEBSITE_SEO_AUDIT

Audit date 4 Dec 2026. Nothing was changed on the site.

**How each finding was checked** (shown in the Evidence column):
- **Live-text**: read from the live page today through a text extractor. This shows headings, body text, links and `<title>`, but not meta tags, JSON-LD or alt attributes.
- **Code**: read in this repository, with file and line.
- **1-Dec browser**: verified in a real browser in the 1 Dec report and not re-tested today, because this environment cannot reach the site directly.
- **Unverified**: needs Search Console, a crawler or a paid Ahrefs plan.

## 1. Executive summary

The technical base is sound: HTTPS, one H1 per page, self-referencing canonicals, real 404s, a sitemap, the student portal noindexed, and JSON-LD already emitted by `CC_Seo`. The problems are about what the pages say, and what the code does not yet output:

- **Six of the 15 public pages are empty "coming soon" pages** (Faculty, Results, Success Stories, Gallery, Blog, Notices), and all six are in the navigation.
- **The FAQ page is seed placeholder text** from the codebase. It contradicts the course pages on delivery mode and payment.
- **No page has a hand-written meta description.** The code only supports one on blog articles. Titles are "Page – Astona", with no topic, Bengali term or location.
- **The `lang` attribute is en-US** on a Bengali-first site.
- **Structured data lacks** organisation contact details, breadcrumbs and FAQ markup, and course names carry an HTML-entity bug.
- **Indexation is unverified.** There is no Search Console access.

**Expected business impact (qualitative, not a forecast).** Fixing P0 and P1 makes every course page eligible to be understood and quoted for course + Dhaka queries. It also removes contradictions that both AI answer engines and parents would notice. Ranking movement cannot be predicted until Search Console gives a baseline.

**Website health: Fair.** The technical base works, while content and structured data are incomplete. No numeric health score is given, because Ahrefs Site Audit is not available on the Free plan.

## 2. Page inventory (15 indexable public pages + 12 courses)

Titles are as seen live today. "Proposed primary query" is a **seed without volume data** (see 04).

| URL | Live `<title>` | H1 (live) | Intent | Content state | Proposed primary query (seed) | Index? |
| --- | --- | --- | --- | --- | --- | --- |
| `/` | Astona – বিউটি ও স্কিল ট্রেনিং সেন্টার | নিজের দক্ষতা গড়ুন উজ্জ্বল ভবিষ্যৎ তৈরি করুন | Brand / navigational | Real content, but the hero slide's text repeats **4×** (one H1 + 3 identical H2s) | Astona Mohammadpur; স্কিল ট্রেনিং সেন্টার মোহাম্মদপুর | Yes |
| `/about/` | About Astona – Astona | About Astona | Brand / trust | ~1,500 words of Bengali; names NSDA and CRC; lists a "Beautification Diploma" with no page | Astona about | Yes, after edits |
| `/courses/` | Courses – Astona | আমাদের কোর্সসমূহ · Courses | Commercial hub | 12 course cards; filter empty-state text is in the HTML | কেয়ারগিভিং ও বিউটি কোর্স ঢাকা | Yes |
| `/courses/?category=*` | (filter URLs) | – | – | Parameter URLs found by the crawler map | – | Canonicalise to `/courses/` (verify) |
| `/faq/` | Frequently Asked Questions – Astona | Frequently Asked Questions | Informational | **4 English seed-placeholder Q&As** (`class-seeder.php:140`) | ভর্তি প্রশ্ন ও উত্তর | Yes, after rewrite |
| `/admissions/` | Admissions – Astona | অনলাইন ভর্তি আবেদন · Admissions | Transactional | Extracted text is mostly the **"thank you, application submitted"** message. The form appears to render with JS, so crawlers may read a success message rather than how to apply | ভর্তি প্রক্রিয়া Astona | Yes; fix crawlable copy |
| `/contact/` | Contact Us – Astona | যোগাযোগ · Contact us | Navigational / local | Extracted text shows the "Thank you" state; **no address or hours were visible in the extract** (1 Dec: hours not on Contact) | Astona address / phone | Yes; add NAP block |
| `/faculty/` | Faculty – Astona | আমাদের প্রশিক্ষকবৃন্দ | Trust | "Faculty profiles are coming soon" | – | **noindex until filled** |
| `/results/` | Results – Astona | Results | Trust | "Results will be published soon" | – | **noindex until filled** |
| `/success-stories/` | Success Stories – Astona | Student Success Stories | Trust | Empty | – | **noindex until filled** |
| `/gallery/` | Gallery – Astona | Gallery | Trust | "Photos are coming soon" | – | **noindex until filled** |
| `/blog/` | Articles – Astona | ব্লগ · Blog | Informational hub | "No articles yet" | – | **noindex until 3+ articles** |
| `/notices/` | Notices – Astona | নোটিশ · Notices | Navigational | "No public notices" | – | noindex while empty |
| `/terms/`, `/privacy/` | – | – | Legal | llms.txt says "not reviewed by a lawyer" | – | Yes (do not target) |
| `/courses/<12 slugs>/` | "<English course name> – Astona" | English course name only | Commercial / informational | Real content (see §5); CBT&A L4 thin | per course (see 04) | Yes |

Also seen: `/courses/feed`, `/faculty/feed`, `/blog/feed`, `/notices/feed` and `/success-stories/feed` are exposed (normal for WordPress, low risk). Third-party search indexes show `astona.com.bd?p=17` for the About page, so **confirm that `?p=` shortlinks 301 to the pretty URL** (Unverified).

## 3. Findings by priority

| ID | Priority | Finding | Evidence | Recommended fix | Owner (specialist) |
| --- | --- | --- | --- | --- | --- |
| T1 | **Critical** | Indexation unverified: no Search Console property in the signed-in account | 1-Dec browser | Verify domain property (DNS TXT), submit `wp-sitemap.xml`, read the Pages report | GSC Specialist; owner action |
| C1 | **Critical** | Live FAQ is seed placeholder text. It claims "online or hybrid batches" and "bKash being enabled soon", contradicting course pages ("ক্যাম্পাস") | Live-text + Code `wp-content/plugins/coaching-platform/includes/class-seeder.php:140` | Rewrite the FAQ in Bengali from confirmed facts (draft Q list in 04 §6). Also review the other seeded pages (Privacy/Terms contain "[OWNER TO CONFIRM]" text at `class-seeder.php:280`) | Content Strategist + owner |
| C2 | **High** | Six empty "coming soon" pages are indexable and linked in the nav: thin content and a weak trust signal | Live-text | `noindex,follow` (via `wp_robots` filter, as `class-portal-router.php:52` already does for the portal) **or** remove from the menu until populated. Needs approval | Indexation Specialist |
| T2 | **High** | `<html lang="en-US">` on Bengali pages | Code `wp-content/themes/coaching-theme/header.php:2` (`language_attributes()` follows the WP locale) + 1-Dec browser | Set Site Language to বাংলা (bn_BD), or filter `language_attributes` to `bn-BD` on the front end only so staff admin can stay English | Technical SEO |
| T3 | **High** | No meta description on any page or course. The code supports one only for blog articles (`class-blog.php:374`). On 1 Dec, 9+ pages carried the same 29-character tagline, probably injected by the Hostinger Tools plugin | Code + 1-Dec browser | Extend the blog's SEO-field pattern (`CC_Blog::META_DESC`) to `cc_course` and pages; write a unique Bengali description per page (drafts in 04 §5) | On-Page SEO + developer |
| T4 | **High** | Titles carry no topic, Bengali term or location ("Dementia Caregiving Level 3 – Astona") | Live-text | Course title pattern: `<English name> (<Bengali name>) কোর্স ঢাকা – Astona`. Drafts in 04 §5 | On-Page SEO |
| S1 | **High** | Course schema `name` is HTML-encoded: "Skin Care Level 2 &#038; 3" | 1-Dec browser; cause in Code `wp-content/plugins/coaching-platform/includes/class-seo.php:95`: `get_the_title()` applies `wptexturize`/entity encoding, then JSON-encoding keeps the entity | Use `html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' )` or `$post->post_title` | Schema Specialist |
| S2 | **High** | Organisation JSON-LD has only name and URL: no address, telephone, email, logo, openingHours or sameAs | Code `class-seo.php:50-57` | Feed from the Branches data (address, phone, hours already exist as fields; see README "Branches"); add `sameAs` once social URLs are confirmed. Keep NAP identical to the Contact page and Google Business Profile | Local SEO + Schema |
| S3 | High | No `BreadcrumbList` anywhere | Code (no match for "breadcrumb" in repo) | Add Home › Courses › <Course> on course pages | Schema Specialist |
| P1 | High | CBT&A L4 page has no hours, entry requirement, syllabus or FAQ, and names NSDA | Live-text | Owner to supply facts; remove or replace NSDA wording per rule | Content + owner |
| P2 | High | Batch selector is empty on every course page, so no dates exist. `Course` offers/`CourseInstance` are emitted only per open batch (`class-seo.php:110-125`), which means course rich results are likely ineligible | Live-text + Code | Publish real batches, or accept no course rich results for now. Check Google's current Course structured-data requirements before relying on them | Schema + owner |
| C3 | High | Unsourced "demand abroad" claims (UK, Canada, Australia, Japan, Germany, Gulf) on caregiving pages; home promises job support and overseas employment | Live-text | Rephrase as "skills used in…" or cite a source; keep claims within the documents' compliance rules | Content Editor |
| C4 | Medium | Home hero text appears 4× (slider): one H1 + 3 duplicate H2s | Live-text | Render the extra slides as non-heading text, or give each slide a distinct message | Front-end dev |
| C5 | Medium | Admissions and Contact pages expose the post-submit "thank you" text in crawlable HTML; how-to-apply steps are not in plain text on Admissions | Live-text | Put the "4 steps to apply", required documents and eligibility in static HTML; hide success text until submit (or inject it with JS) | Developer + Conversion |
| S4 | Medium | No FAQPage markup; course FAQ blocks are bold text in post content | 2-Dec pack + Code | Add FAQPage JSON-LD that mirrors visible Q&A. It aids machine reading; Google limits FAQ rich results, so expect no snippet | Schema |
| C6 | Medium | Course FAQs repeat the at-a-glance block (eligibility, duration) and add no new information | Live-text | 4–6 real questions per course (04 §6) | Content |
| C7 | Medium | About page lists a "Beautification Diploma" with no course page, and groups English for Work under caregiving | Live-text | Remove or create the page; fix grouping | Content |
| B1 | Medium | Brand name varies: Astona / ASTONA / অ্যাস্টোনা / "Astona Beauty & Vocational Training Center" / "বিউটি ও স্কিল ট্রেনিং সেন্টার" | Live-text + 1-Dec | Choose one display name and one Bengali form; use them in title, schema, llms.txt, GBP and social | Entity SEO + owner |
| A1 | Medium | `llms.txt` is generated by the Hostinger Tools plugin: page links only, tagline "বিউটি ও স্কিল ট্রেনিং সেন্টার", FAQ entry with a question but no answer | Live-text | Replace with the 2-Dec draft once decisions are made; confirm the plugin will not overwrite it | AEO Specialist |
| I1 | Medium | Images: 14 of 15 on home had no alt text (1 Dec). Course card images are 768×428 JPG | 1-Dec browser + Live-text | Alt text in Bengali describing the real scene; WebP is already supported by the media rules (`includes/media/`) | On-Page SEO |
| R1 | Medium | **Repo vs. live drift.** Live course pages show Bengali section headings ("কোর্সটি এক নজরে", "দেশে কর্মসংস্থান", "কোর্স সম্পর্কে (About this course)") that are not in `themes/coaching-theme/single-cc_course.php` (which has "About this course", "Syllabus", "Your instructors") | Live-text vs. Code | Confirm with Nimikh which code is deployed **before** any code fix, so fixes land on the real version | Technical SEO Director |
| L1 | Low | Header phone shows "01410356991 (92)" | Live-text | "01410356991 / 01410356992" | Local SEO |
| L2 | Low | Gmail address as the public email | 1-Dec | Branded domain email when possible | Owner |
| T5 | Low | Filter URLs `/courses/?category=…` were discovered by crawlers | Live-text (map) | Confirm canonical points to `/courses/`, or create real category landing pages if keyword data justifies them | Technical SEO |

## 4. Technical checklist

| Item | Result | Evidence |
| --- | --- | --- |
| HTTPS | Pass | 1-Dec browser |
| robots.txt | Blocks only `/wp-admin/`, declares sitemap | 1-Dec browser (could not refetch today) |
| XML sitemap | `wp-sitemap.xml`: 9 pages, 12 courses, 4 categories | 1-Dec browser |
| Canonicals | Self-referencing | 1-Dec browser |
| 404 handling | True 404 | 1-Dec browser |
| Portal noindex | `/student/*` noindex + `X-Robots-Tag` | Code `includes/portal/class-portal-router.php:108-119` |
| Redirects (http→https, www) | **Not tested** | – |
| Broken links | **Not tested** (needs a crawler) | – |
| Core Web Vitals | **No field data**. One lab load on 1 Dec: 797 ms, LCP 644 ms | 1-Dec browser |
| Mobile rendering | **Not tested** | – |
| Hreflang | Not needed: one language version per URL, with mixed Bengali/English on the page | Analysis |
| JS rendering | Admissions form appears JS-rendered (see C5) | Live-text |

## 5. Course-page pattern (applies to all 12)

What works: answer-first summary line, "at a glance" block (level, hours, duration, entry, audience), 9–10 module syllabus, two FAQs, related-course links, sticky fee + apply CTA.

What is missing, in the order a parent or searcher asks: **certificate** (who issues it) · **fee clarity** (is the discount permanent, instalments) · **next batch date and timing** (daytime batches for women, per the docs) · **instructor** · **safety / female staff** (guardian objection) · **real outcomes** · **location line** ("মোহাম্মদপুর, ঢাকা", with a map link).

## 6. Implementation order (each item needs approval; none applied)

| Phase | Items | Blocked by |
| --- | --- | --- |
| P0: this week, no business decisions needed | T1 (GSC), T2 (lang), S1 (entity bug), C2 (noindex empty pages), C4, L1, R1 check | Your approval; GSC needs owner |
| P1: after decisions 1–3 | C1 (FAQ rewrite), T3/T4 (titles and descriptions), S2, S3, S4, C3, C5, C7, B1, A1 | Fees, accreditation wording, beauty scope |
| P2: needs owner content | P1 (CBT&A facts), P2 (batches), faculty, results, certificate section, I1 photos | Owner content |

## 7. Addendum, 4 Dec: independent cross-check and new findings

The `searchfit-seo` **seo-auditor** agent audited the same code without seeing this report. It agreed with T2, T3, S1, S2, S3 and S4 and with the portal noindex result. These are the findings it **added**; I re-checked the first two in the code myself.

| ID | Priority | Finding | Evidence | Recommended fix | Validation |
| --- | --- | --- | --- | --- | --- |
| S5 | **High** | `Offer.category` holds the delivery mode (`physical`/`online`). Google's Course info expects `Paid`/`Free`/`Partially Free`/`Subscription` | Code `class-seo.php:114` (checked) | Set `'category' => 'Paid'`, or `'Free'` when the price is 0 | Rich Results Test on a course URL once batches exist |
| S6 | **High** | CourseInstance has neither `courseSchedule` nor `courseWorkload` (Google requires one), nor `inLanguage` or `instructor` | Code `class-seo.php:135-148` (checked) | Add `courseWorkload` (e.g. `PT360H` from the hours field) and `inLanguage: bn` | Rich Results Test |
| S7 | Medium | More entity leaks: the description keeps `&hellip;` from excerpts, and the site name comes from `get_bloginfo('name')` | Code `class-seo.php:54,63,96,100` | Decode every string with the existing `CC_Blog::plain()` | View-source JSON-LD shows plain text |
| N1 | **High (check first)** | The theme's fallback contact details are placeholders (`+880 1700-000000`, `info@astona.example`, `Sample address`). They print in the footer, Contact and Admissions pages unless the `astona_contact` filter is set in production. The 4 Dec page extract did not show any address or email text on the Contact page | Code `themes/coaching-theme/functions.php:128-134`, `footer.php:3` (checked) | Confirm what the live footer shows. If it shows placeholders, set the real NAP in one option and reuse it in the schema | Look at the live footer and Contact page on a phone |
| N2 | **High** | **The same phone numbers are publicly attached to another business at an Agargaon address** (a sister concern's Facebook post). Google and AI engines may merge the two entities or show the wrong address | GEO research, 08 §1 | Owner decision: separate numbers, or a clear and consistent Mohammadpur NAP on every Astona profile. Do not name the other business in Astona copy | Search the numbers in Google; check the GBP knowledge panel |
| O1 | **High** | Open Graph and Twitter tags exist only on blog articles, so course and home links shared on Facebook (the main channel) get no controlled preview | Code `class-blog.php:398-415` | `og:title/description/url/image/type`, `og:locale=bn_BD` on all public templates, with a logo fallback | Facebook Sharing Debugger |
| T6 | Medium | Archive filter URLs (`/courses/?category=&mode=`) have no canonical to the clean archive, and the ItemList ignores the active filter | Code `archive-cc_course.php:4-8`, `class-seo.php:26` | Canonical to `/courses/`, `noindex,follow` when `mode` is set; link category cards to `/course-category/{slug}/` | GSC → Pages → "Duplicate without user-selected canonical" |
| T7 | Medium | Category archives and faculty profiles fall back to `index.php` (generic `<h1>Archives</h1>`) but are in the sitemap | Code (no `taxonomy-cc_category.php` / `single-cc_faculty.php`) | Add the two templates, or make `cc_faculty` non-queryable until profiles exist | Live check of a category URL |
| T8 | Low | WordPress default content may still be in the sitemap ("Hello world!", "Sample Page", "Uncategorized") | Agent report; **not verified live** (sitemap fetch blocked) | Delete them | Open `wp-sitemap.xml` |
| T9 | Low | `?cc_portal=login` turns any URL into a noindexed portal page (200) | Code `class-portal-router.php:72-75` | Honour it only on `^student/` rules | Request `/?cc_portal=login` |
| T10 | Low | No guard against "Discourage search engines" being copied from staging to production | Code review | Admin notice when production has `blog_public=0` | – |
| A2 | Medium | **The live `llms.txt` lists no courses**, lists the empty Results and Gallery pages, and publishes the "not reviewed by a lawyer" notes from Terms and Privacy as descriptions | Tavily extract of `/llms.txt`, 4 Dec | Replace it with the curated draft in `07 GEO` (courses first, no internal notes) | Fetch `/llms.txt` |
| I2 | Low | Instructors on course pages and faculty cards are not linked; blog articles never link to courses; related courses use only the first category | Code `single-cc_course.php:32,111-116` | Internal-link plan in `10 Content Strategy` | Crawl: every course gets ≥3 internal links in |

**Updated P0 (no business decision needed):** T1, T2, S1+S7, **S5, S6**, C2, C4, L1, R1, **N1 (check)**, **A2**. **N2** needs an owner decision before the Google Business Profile is set up.
