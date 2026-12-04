# 01 · Document Inventory and Astona SEO Knowledge Base

Sources read 4 Dec 2026. "Live" = read from astona.com.bd on 4 Dec 2026. "Docs" = the uploaded marketing documents. Documents are modelled desk research, and their own authors say so. The live site is what a searcher or AI sees today.

## 1. Document inventory

| # | Document | Date / author | What it gives SEO | Reliability |
| --- | --- | --- | --- | --- |
| 1 | Nimikh Ads Funnel & Targeting Keys | 9 Oct 2026, Marketing and sales | English/Bengali seed keywords by ad group, negatives, geo tiers, competitor prices, claim rules | Seeds only; "every number is a hypothesis" (its own words) |
| 2 | Marketing Strategy: Free-to-Paid Skills Institute | 9 Oct 2026 | Positioning, 6 segments, offer ladder, competitor weaknesses, objections, KPIs, partner list | Modelled; partners are "examples to approach, not agreements" |
| 3 | Targeting Specification: Meta, Google, YouTube | 9 Oct 2026 | Geo pins, languages (Bengali first), devices (mobile), policy limits, UTM naming | Platform settings are recommendations |
| 4 | Astona SEO Initialization Report | 1 Dec 2026, Nimikh | First audit, conflicts table, seeds, decisions | Browser-verified items marked; Ahrefs/GSC unavailable |
| 5 | Astona AEO and GEO Prompt and Work Pack | 2 Dec 2026, Nimikh | GPT prompt with hard rules, answer blocks, draft llms.txt, FAQ/Course JSON-LD, citation plan | Verified facts listed; open items marked CONFIRM |
| 6 | Repository `jmmohiuddin/astona` | last commit 7 Oct 2026 | The site's code: SEO/JSON-LD class, templates, seeder, blog SEO fields | Primary evidence for technical findings |

Not received: the 12 underlying research reports (two of which, the Competitive Intelligence Report and the Strategic Master Plan, were blank according to document 1), a company profile, course syllabi beyond the site, brand guidelines (`docs/BRANDING.md` in the repo was not reviewed for SEO), and pricing policy.

## 2. Business model: documents vs. live site

| Topic | Documents | Live site (4 Dec) | Status |
| --- | --- | --- | --- |
| Model | Free, subsidy-funded Phase 1 course, then paid Phase 2 specialisation (৳10,000–18,000) | All 12 courses labelled **পেইড কোর্স** (paid), all with **৪০% ছাড়** (40% off) and struck-through list prices | **Conflict.** Your decision |
| Lead courses | Skincare/Beauty and Caregiving; English for Work as a bundle only | Home "popular" block shows CBT&A L4, English for Work, Primary Health Care, Dementia | Conflict in emphasis |
| Delivery | Campus labs | Course pages: ট্রেনিং মোড **ক্যাম্পাস** (campus). FAQ: "Many courses have online or hybrid batches" | FAQ text is **seed placeholder** (`class-seeder.php:140`), so campus is likely correct. Confirm |
| Payment | 3 instalments, bKash/Nagad | FAQ: bKash "being enabled soon" (seed placeholder) | Confirm |
| Accreditation | Lead with BTEB/NSDA seals (CONFIRM) | About: "aligned with" the NSDA framework; CBT&A card: "NSDA-এর অধীনে" (under NSDA) | Conflicts with your no-NSDA content rule |
| Sister concern | Not mentioned | About names Crystal Rehabilitation Care (CRC) | Conflicts with your rule |
| Claims | No job/visa/salary guarantees | Home: "চাকরির সহায়তা" (job support), "বিদেশে কর্মসংস্থানের সুযোগ" (overseas jobs), "আন্তর্জাতিক মানের প্রশিক্ষণ" (international-standard training). Course pages: "বিদেশে সুযোগ" sections naming UK, Canada, Australia, Japan, Germany, Gulf | Unsourced. Recommend softening until backed by partners or data |
| Brand name | "Astona" | Page title "Astona – বিউটি ও স্কিল ট্রেনিং সেন্টার"; body uses "ASTONA" and "অ্যাস্টোনা"; footer (1 Dec) "Astona Beauty & Vocational Training Center" | Pick one canonical form |
| Course count | 5 launch courses | 12 course pages; About also lists a **"Beautification Diploma"** that has no page | Inconsistency |

## 3. Verified course catalogue (live, 4 Dec 2026)

Fees shown are the live discounted price (list price in brackets). **They are site facts, not owner-confirmed facts**, so do not put them into new copy or schema until decision 1 is made.

| Course (URL slug) | Category (site) | Hours · full-time | Entry (live) | Live fee | Notes |
| --- | --- | --- | --- | --- | --- |
| Dementia Caregiving L3 (`dementia-caregiving-level-3`) | Caregiver | 360 h · 3 mo (6 part-time) | Class 10; Gen. Caregiving L2 preferred | ৳7,200 (12,000) | 10 modules; 2 FAQs |
| Caregiving for Elderly Persons L3 (`caregiving-elderly-persons-level-3`) | Caregiver | 480 h · 4 mo | Class 10 (per 2 Dec pack) | ৳7,200 (12,000) | Includes attachment; page extract was partial today |
| Caregiving for Persons with Special Needs L3 (`caregiving-persons-with-special-needs-level-3`) | Caregiver | 365 h · 3 mo | Class 10 | ৳7,200 (12,000) | |
| Caregiving for Infants, Toddlers and Children L3 (`caregiving-infants-toddlers-children-level-3`) | Caregiver | 375 h · 3 mo | Class 10; "General Caregiving L2 preferred" | ৳7,200 (12,000) | Entry text identical to Dementia: check it is not copy-paste |
| Primary Health Care L2 (`primary-health-care-level-2`) | Caregiver | 360 h · 3 mo | Class 10, science preferred | ৳6,000 (10,000) | |
| English for Work L2 (`english-for-work-level-2`) | Language | 360 h · 3 mo | Class 8 + basic English | ৳9,600 (16,000) | 9 modules |
| Entrepreneurship L4 (`entrepreneurship-level-4`) | Business | 300 h · 3 mo | HSC/diploma/degree or business owner (2 Dec pack) | ৳9,000 (15,000) | |
| CBT&A L4 (`cbta-level-4`) | Business | **not shown** | **not shown** | ৳12,300 (20,500) | No hours, entry, syllabus or FAQ: thinnest course page. Names NSDA |
| Skin Care L2 & 3 (`skin-care-level-2-3`) | Beautification | 360 + 270 h | Class 8 (Class 10 preferred) | ৳21,000 (35,000) | |
| Beautification L2 & 3 (`beautification-level-2-3`) | Beautification | 360 + 360 h | not read | ৳21,000 (35,000) | Card copy: "পার্লারের সব জরুরি সার্ভিস" (all parlour services) |
| Makeup Art L2 & 3 (`makeup-art-level-2-3`) | Beautification | 375 + 290 h | Class 8 + basic art sense | ৳27,000 (45,000) | Covers bridal |
| Hair Care and Dressing L2 & 3 (`hair-care-and-dressing-level-2-3`) | Beautification | 270 + 360 h | not read | ৳21,000 (35,000) | |

Contact facts (verified 2 Dec, unchanged in header today): 21/F, 1st Floor, Block-D, Bashbari Main Road, Mohammadpur, Dhaka-1207 · 01410356991, 01410356992 · astona.com.bd@gmail.com · Sat–Thu 9:00 AM–8:00 PM.

## 4. Audiences and geography (from documents)

- **Market:** Bangladesh. Catchment: Mohammadpur, Lalmatia, Adabor, Shekhertek (core 3–4 km), plus Dhanmondi, Shyamoli, Agargaon, Farmgate (6–8 km). Japan/overseas offer: Dhaka-wide.
- **Segments:** (1) unemployed young women 18–28, (2) female graduates 20–26, (3) working salon helpers, (4) overseas job seekers 20–35, (5) BPO job seekers, (6) employers. **Guardians decide**: fathers, husbands and mothers hold the veto, so pages must answer safety, timing, female staff and certificate validity.
- **Language:** Bengali first, English course terms. Mobile-first (>94% of Meta clicks are mobile, per docs).
- **Pain points / objections:** "I can learn on YouTube", "Will I get a job?", "Too expensive" (meaning "unclear payoff"), "Is the certificate valid?", "My family won't allow it".
- **USPs the site could honestly own** (once evidenced): 70% practical classes (stated on site), small batches (stated), full-time and part-time options (stated), Mohammadpur location, transparent fees (stated).

## 5. Information gaps (must not be invented)

Certificate issuer and wording · accreditation numbers · instructors and credentials · batch dates (batch selector is empty on every course page) · real student results/testimonials · employer partners · placement data · payment methods and instalments · whether any course is free · CBT&A hours, entry and syllabus · the "Beautification Diploma" · Google Business Profile status · social profile URLs (footer "Social media" heading was empty on 1 Dec).

## 6. Hard content rules carried forward (from the 2 Dec pack)

No invented courses, prices, instructors, certificates, durations, testimonials, job guarantees or partnerships · do not name NSDA or Crystal Rehabilitation Care in new copy · no salon/parlour *service* promotion (training only) · no fake reviews, spam links or ranking promises · every number labelled VERIFIED or ESTIMATE.
