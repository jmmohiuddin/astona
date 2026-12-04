# 02 · Astona Knowledge Base (document inventory, verified facts, course profiles)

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
| Caregiving for Elderly Persons L3 (`caregiving-elderly-persons-level-3`) | Caregiver | 480 h incl. 120 h attachment · 4 mo (8 part-time) | Class 10; Gen. Caregiving L2 preferred | ৳7,200 (12,000) | Corrected 4 Dec from the full page read (course file 02) |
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


## 7. Course profiles (all 12, from the live pages read in full on 4 Dec 2026)
Each profile is section A of the course's strategy file in `05_Course_SEO/`. Status column: LIVE = on the live page; DERIVED = written from the modules; [CONFIRM] = missing, needs the owner. Live fees are **site facts, not approved for new copy** (decision 1). Keywords, questions, competitors and page plans for each course are in the same file (§B–§J).

### Course SEO 01 · Dementia Caregiving Level 3

_Source: `05_Course_SEO/course-01-dementia-caregiving-level-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name (live H1) | Dementia Caregiving Level 3 | LIVE |
| Tagline | স্মৃতি হারানো মানুষের পাশে ধৈর্য ও মর্যাদার সঙ্গে থাকার বিশেষ দক্ষতা। | LIVE |
| Category | Caregiver (site taxonomy); "কেয়ারগিভিং ও স্বাস্থ্যসেবা" in the at-a-glance block | LIVE |
| Level | Level 3 | LIVE |
| Hours / duration | 360 hours · 3 months full-time / 6 months part-time | LIVE |
| Delivery | ক্যাম্পাস (campus), Mohammadpur | LIVE |
| Eligibility | দশম শ্রেণি পাস (Class 10 pass); General Caregiving Level 2 "হলে ভালো" (preferred, not stated as required) | LIVE. Age limit [CONFIRM]. Whether L2 is ever required [CONFIRM] |
| Curriculum (10 modules, as on page) | 01 কর্মক্ষেত্রে যোগাযোগে নেতৃত্ব · 02 দলগত কাজে নেতৃত্ব · 03 ডিজিটাল দক্ষতা প্রয়োগ · 04 কেয়ারগিভিংয়ে সংক্রমণ নিয়ন্ত্রণ · 05 রোগীর নিরাপত্তা ও হাতে সামলানোর কৌশল · 06 ডিমেনশিয়ার ধরন ও ধাপ বোঝা · 07 ডিমেনশিয়া-সেবায় যোগাযোগে সহায়তা · 08 ডিমেনশিয়া রোগীর দৈনন্দিন কাজে (ADL) সহায়তা · 09 আচরণগত লক্ষণ (BPSD) সামলানো · 10 ডিমেনশিয়ায় প্যালিয়েটিভ ও জীবনের শেষ পর্যায়ের সহায়তা | LIVE |
| Learning outcomes | Not stated on the page. Module-derived: communicate with people who have memory and thinking problems; support daily living (bathing, eating, dressing); move people safely and prevent falls; follow infection control and PPE; respond calmly to agitation, wandering and evening restlessness; support comfort care and families at the end of life; keep digital care records | DERIVED. Owner/instructor to approve wording [CONFIRM] |
| Stated inclusions | ৭০% ব্যবহারিক ক্লাস · অভিজ্ঞ প্রশিক্ষক / আধুনিক ল্যাব · Internship এর সুযোগ · চাকরি ও কর্মসংস্থানের সুযোগ (দেশে ও বিদেশে) | LIVE site claims. Lab, internship host and "experienced trainer" details are not evidenced [CONFIRM] |
| Target audiences (live "কাদের জন্য") | People interested in health care · people who already care for a patient at home · care assistants · people who want to work as caregivers abroad | LIVE |
| Additional audiences (from `01` §4) | Unemployed young women 18–28 · guardians who approve the decision · families looking for a trained carer (searcher, not learner) | Docs |
| Search intent | Commercial-investigational ("which dementia course, how long, what fee, where"); a large Bengali informational pool around ডিমেনশিয়া itself | Keyword data (B) |
| URL | https://astona.com.bd/courses/dementia-caregiving-level-3/ | LIVE (verified by extract) |
| Live fee | ৳7,200 shown, list ৳12,000 struck through, "৪০% ছাড়" | Live fee (unconfirmed for new copy) |
| Content gaps | Certificate issuer and wording [CONFIRM] · next batch date and class times [CONFIRM] · days per week / hours per day [CONFIRM] · instalments and payment methods [CONFIRM] · instructor name and credentials [CONFIRM] · where the internship/practice happens [CONFIRM] · age limit [CONFIRM] · language of instruction (Bangla assumed) [CONFIRM] · female trainers / women's batch (guardian objection) [CONFIRM] | – |

### Course SEO 02 · Caregiving for Elderly Persons Level 3

_Source: `05_Course_SEO/course-02-caregiving-elderly-persons-level-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name (live H1) | Caregiving for Elderly Persons Level 3 | LIVE |
| Tagline | বিশ্বে দ্রুত বাড়তে থাকা পেশা। বাস্তব অ্যাটাচমেন্টসহ দীর্ঘ কোর্স। | LIVE (first sentence is an unsourced claim, see D) |
| Category | Caregiver; "কেয়ারগিভিং ও জেরিয়াট্রিক কেয়ার" | LIVE |
| Level | Level 3 | LIVE |
| Hours / duration | **480 hours, including 120 hours of clinical/institutional attachment** · 4 months full-time / **8 months part-time** | LIVE |
| Delivery | ক্যাম্পাস (campus) + attachment at "হাসপাতাল/নার্সিং হোম" | LIVE. Attachment venues [CONFIRM] |
| Eligibility | দশম শ্রেণি পাস (General Caregiving Level 2 preferred) | LIVE. Age limit [CONFIRM] |
| Curriculum (10 modules, as on page) | 01 দলগত কাজে নেতৃত্ব · 02 কর্মক্ষেত্রে উদ্ভাবনী চর্চা · 03 ডিজিটাল যোগাযোগ প্রয়োগ · 04 স্বাস্থ্যসেবায় সংক্রমণ প্রতিরোধ বজায় রাখা · 05 জরুরি প্রাথমিক চিকিৎসা ও বেসিক লাইফ সাপোর্ট · 06 প্রবীণের স্বাস্থ্য ও চলাচলের সক্ষমতা মূল্যায়ন · 07 প্রবীণের ব্যক্তিগত পরিচ্ছন্নতা ও চলাফেরায় সহায়তা · 08 বার্ধক্যজনিত দীর্ঘমেয়াদি রোগ ব্যবস্থাপনা · 09 মানসিক-সামাজিক ও স্মৃতি-চিন্তাশক্তির সহায়তা · 10 বয়স্ক-সেবায় ক্লিনিক্যাল/প্রাতিষ্ঠানিক অ্যাটাচমেন্ট (120 h) | LIVE |
| Learning outcomes | Not stated. Module-derived: personal hygiene and bed bathing; wheelchair transfer and pressure-sore prevention; vital signs and mobility checks; CPR and choking response; helping with medicines as instructed and with feeding; companionship and dementia-aware support; working in a care team; 120 hours of supervised practice | DERIVED [CONFIRM wording] |
| Stated inclusions | ৭০% ব্যবহারিক ক্লাস · অভিজ্ঞ প্রশিক্ষক / আধুনিক ল্যাব · Internship এর সুযোগ · চাকরি ও কর্মসংস্থানের সুযোগ | LIVE claims [CONFIRM evidence] |
| Target audiences (live) | Geriatric care assistants ("জেরিয়াট্রিক নার্সিং সহকারী" on page), care-home workers, clinical assistants, people wanting to work in health care abroad | LIVE |
| Additional audiences | Family members caring for an older parent (informational searchers); young women 18–28 and guardians (`01` §4) | Docs |
| Search intent | Commercial (course choice) + a family-care informational pool | B |
| URL | https://astona.com.bd/courses/caregiving-elderly-persons-level-3/ | LIVE |
| Live fee | ৳7,200, list ৳12,000, −40% ("সম্পূর্ণ কোর্স ফি (Course fee)") | Live fee (unconfirmed for new copy) |
| Content gaps | Attachment venues and supervision [CONFIRM] · certificate [CONFIRM] · batch date, class days/times [CONFIRM] · instalments [CONFIRM] · instructor [CONFIRM] · age limit [CONFIRM] · female trainers [CONFIRM] | – |

**Page-level differentiator (verified):** 480 hours with a 120-hour attachment is the longest caregiving L3 on the site and longer than competitor L3 listings seen today (300–360 h, C). This is a factual, quotable point; it is not a claim about quality.

### Course SEO 03 · Caregiving for Persons with Special Needs Level 3

_Source: `05_Course_SEO/course-03-caregiving-persons-with-special-needs-level-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name (live H1) | Caregiving for Persons with Special Needs Level 3 | LIVE |
| Tagline | বিশেষ চাহিদার মানুষের জীবনে পরিবর্তন আনার দক্ষতা ও মানবিক দায়িত্ব। | LIVE |
| Category | Caregiver; "কেয়ারগিভিং ও ইনক্লুসিভ স্বাস্থ্যসেবা" | LIVE |
| Level | Level 3 | LIVE |
| Hours / duration | 365 hours · 3 months full-time / 6 months part-time | LIVE |
| Delivery | ক্যাম্পাস; module 10 is an attachment at a disability-care institution | LIVE. Venue and hours of attachment [CONFIRM] |
| Eligibility | দশম শ্রেণি পাস (General Caregiving Level 2 preferred) | LIVE. Same wording on all four L3 caregiving pages: check it is intended (`01` §3) [CONFIRM] |
| Curriculum (10 modules, as on page) | 01 দলগত কাজে নেতৃত্ব · 02 সমস্যা সমাধান · 03 ডিজিটাল দক্ষতা · 04 নিরাপদ স্থানান্তর ও সহায়ক যন্ত্র পরিচালনা · 05 বিশেষ যত্নে সংক্রমণ প্রতিরোধ · 06 বুদ্ধি ও শারীরিক প্রতিবন্ধী ব্যক্তিদের সহায়তা (অটিজম, সেরিব্রাল পালসি, ডাউন সিনড্রোম) · 07 বিকল্প ও সহায়ক যোগাযোগ (AAC) প্রয়োগ (পেকস বোর্ড, ইশারা-সহায়তা, AAC যন্ত্র) · 08 দৈনন্দিন জীবন ও চলাচলের সহায়ক উপকরণে সহায়তা · 09 আচরণগত হস্তক্ষেপ ও সংবেদনশীল যত্ন (উত্তেজনা প্রশমন, সেন্সরি রুম) · 10 বিশেষ চাহিদার কেয়ার প্রতিষ্ঠানে অ্যাটাচমেন্ট | LIVE |
| Learning outcomes | Not stated. Module-derived: support people with autism, cerebral palsy and Down syndrome in daily living; use wheelchairs, hoists and orthotic aids safely; communicate with picture boards (PECS), signs and AAC devices; respond calmly to distress and sensory overload; follow hygiene rules; work in a multidisciplinary care team | DERIVED [CONFIRM] |
| Stated inclusions | ৭০% ব্যবহারিক · অভিজ্ঞ প্রশিক্ষক / আধুনিক ল্যাব · Internship · চাকরি ও কর্মসংস্থানের সুযোগ | LIVE claims [CONFIRM] |
| Target audiences (live) | Special-care assistants, inclusive-school support staff, rehabilitation workers, people wanting to be caregivers abroad | LIVE |
| Additional audiences | Parents and family of a child with special needs (informational, high empathy); people asking about "shadow teacher" roles (`04` K4) | Docs |
| Search intent | Commercial (niche) + informational from parents | B |
| URL | https://astona.com.bd/courses/caregiving-persons-with-special-needs-level-3/ | LIVE |
| Live fee | ৳7,200, list ৳12,000, −40% | Live fee (unconfirmed for new copy) |
| Content gaps | Attachment venue/hours [CONFIRM] · certificate [CONFIRM] · batch date/times [CONFIRM] · instructor with special-needs experience [CONFIRM] · whether the course prepares for school support (shadow-teacher) roles [CONFIRM] · age limit [CONFIRM] | – |

### Course SEO 04 · Caregiving for Infants, Toddlers and Children Level 3

_Source: `05_Course_SEO/course-04-caregiving-infants-toddlers-children-level-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name (live H1) | Caregiving for Infants, Toddlers and Children Level 3 | LIVE |
| Tagline | ছোট্ট শিশুর নিরাপদ বেড়ে ওঠার পেছনের মানুষটি আপনি হতে পারেন। | LIVE |
| Category | Caregiver; "কেয়ারগিভিং ও শিশুস্বাস্থ্য" | LIVE |
| Level | Level 3 | LIVE |
| Hours / duration | 375 hours · 3 months full-time / 6 months part-time | LIVE |
| Delivery | ক্যাম্পাস; module 10 is practical observation at a day-care centre | LIVE. Venue [CONFIRM] |
| Eligibility | দশম শ্রেণি পাস (General Caregiving Level 2 preferred) | LIVE. `01` flagged the identical wording on Dementia as possible copy-paste; it is in fact identical on all four L3 caregiving pages [CONFIRM intended] |
| Curriculum (10 modules, as on page) | 01 দলগত কাজে নেতৃত্ব · 02 ডিজিটাল যোগাযোগ প্রয়োগ (শিশুযত্নের রেকর্ড) · 03 কর্মক্ষেত্রের সমস্যা সমাধান (শিশুর আচরণ সামলানো) · 04 শিশু-সংক্রমণ প্রতিরোধ ও প্রাথমিক চিকিৎসা (শিশুর সিপিআর, জ্বরে করণীয়) · 05 শিশুর নিরাপত্তা ও সঠিক শারীরিক ভঙ্গি · 06 নবজাতক ও শিশুর পরিচ্ছন্নতা ও খাওয়ানো · 07 শৈশবকালীন বিকাশের ধাপ পর্যবেক্ষণ · 08 বয়সোপযোগী খেলা ও শেখার কার্যক্রম পরিকল্পনা (মন্টেসরি খেলা) · 09 শিশুর স্বাস্থ্য ও ওষুধ খাওয়ানোয় সহায়তা · 10 শিশুযত্নের ব্যবহারিক অ্যাটাচমেন্ট ও পর্যবেক্ষণ (ডে কেয়ার সেন্টারে) | LIVE |
| Learning outcomes | Not stated. Module-derived: bathe, feed and keep newborns and children clean; sterilise feeding items; make a room child-safe; give infant/child CPR; observe developmental milestones; plan age-appropriate play; keep care records; help with medicines as instructed by a parent or doctor | DERIVED [CONFIRM] |
| Stated inclusions | ৭০% ব্যবহারিক · অভিজ্ঞ প্রশিক্ষক / আধুনিক ল্যাব · Internship · চাকরি ও কর্মসংস্থানের সুযোগ | LIVE claims [CONFIRM] |
| Target audiences (live) | People wanting a child-care career, day-care workers, people wanting child-care work abroad | LIVE |
| Additional audiences | Parents and families looking for a trained nanny/carer (searcher, not learner); young women 18–28 and guardians (`01` §4) | Docs |
| Search intent | Commercial (course) + family informational | B |
| URL | https://astona.com.bd/courses/caregiving-infants-toddlers-children-level-3/ | LIVE |
| Live fee | ৳7,200, list ৳12,000, −40% | Live fee (unconfirmed for new copy) |
| Content gaps | Day-care attachment venue and hours [CONFIRM] · certificate [CONFIRM] · batch date/times [CONFIRM] · instructor [CONFIRM] · child-safeguarding policy for trainees on placement [CONFIRM] · age limit [CONFIRM] | – |

### Course SEO 05 · Primary Health Care Level 2

_Source: `05_Course_SEO/course-05-primary-health-care-level-2.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name (live H1) | Primary Health Care Level 2 | LIVE |
| Tagline | স্বাস্থ্যসেবার প্রথম ধাপে দাঁড়িয়ে মানুষের পাশে থাকার দক্ষতা। | LIVE |
| Category | Caregiver (site taxonomy); "স্বাস্থ্যসেবা" in the at-a-glance block | LIVE. Arguably its own "Health care" category [CONFIRM] |
| Level | Level 2 (the only L2 among these five; an entry point before the L3 caregiving specialisations) | LIVE |
| Hours / duration | 360 hours · 3 months full-time / 6 months part-time | LIVE |
| Delivery | ক্যাম্পাস | LIVE |
| Eligibility | দশম শ্রেণি পাস (বিজ্ঞান বিভাগ হলে ভালো: science preferred) | LIVE. Age limit [CONFIRM] |
| Curriculum (10 modules, as on page) | 01 যোগাযোগ গ্রহণ ও সাড়া দেওয়া · 02 দলে কাজ করা · 03 পেশাগত স্বাস্থ্য ও নিরাপত্তা (OSH) চর্চা · 04 স্বাস্থ্যসেবায় পরিচ্ছন্নতা ও জীবাণুমুক্তকরণ · 05 চিকিৎসা-নৈতিকতা ও রোগীর অধিকার · 06 ভাইটাল সাইন পরীক্ষা ও লিপিবদ্ধ করা (রক্তচাপ, পালস, তাপমাত্রা, গ্লুকোজ) · 07 প্রাথমিক চিকিৎসা ও ট্রায়াজ ব্যবস্থাপনা (সিপিআর, পোড়া, ট্রায়াজ) · 08 মা ও শিশুস্বাস্থ্য কাউন্সেলিংয়ে সহায়তা · 09 বাসায় মৌলিক স্বাস্থ্যসেবা ও ক্ষতের ড্রেসিং · 10 কমিউনিটি স্বাস্থ্য-শিক্ষা ও রোগ প্রতিরোধ | LIVE |
| Learning outcomes | Not stated. Module-derived: measure and record blood pressure, pulse, temperature and blood glucose; give CPR and basic first aid; apply bandages and simple dressings; keep equipment clean and handle clinical waste safely; respect patient privacy and rights; support maternal and child-health awareness sessions; help with community health education | DERIVED [CONFIRM wording; all "under supervision"] |
| Stated inclusions | ৭০% ব্যবহারিক · অভিজ্ঞ প্রশিক্ষক / আধুনিক ল্যাব · Internship · চাকরি ও কর্মসংস্থানের সুযোগ | LIVE claims [CONFIRM] |
| Target audiences (live) | Community health workers, clinic assistants, pharmacy workers, NGO health workers | LIVE |
| Additional audiences | School leavers (science) choosing a first health-sector skill; caregivers who want a health base before L3; family members (`01` §4: "health ladder converts best") | Docs |
| Search intent | Commercial (course) with confusion risk toward nursing/paramedic intent | B |
| URL | https://astona.com.bd/courses/primary-health-care-level-2/ | LIVE |
| Live fee | ৳6,000, list ৳10,000, −40% | Live fee (unconfirmed for new copy) |
| Content gaps | Certificate [CONFIRM] · practice/internship venue [CONFIRM] · batch date/times [CONFIRM] · instructor and their health qualification [CONFIRM] · lab equipment (BP machines, glucometers, mannequins) [CONFIRM] · age limit [CONFIRM] · official standard name ("Primary Health Care **Services**"?) [CONFIRM] | – |

### Course 06 · English for Work Level 2: SEO strategy

_Source: `05_Course_SEO/course-06-english-for-work-level-2.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | English for Work Level 2 | VERIFIED-LIVE |
| Category (site) | Language (card); at-a-glance says "ভাষা ও পেশাগত দক্ষতা" | VERIFIED-LIVE |
| Level | Level 2 | VERIFIED-LIVE |
| Hours / duration | 360 hours · 3 months full-time / 6 months part-time | VERIFIED-LIVE |
| Training mode | Campus (ক্যাম্পাস) | VERIFIED-LIVE |
| Eligibility | Class 8 pass and basic English (অষ্টম শ্রেণি পাস ও প্রাথমিক ইংরেজির ধারণা) | VERIFIED-LIVE. Age limit [CONFIRM] |
| Curriculum (9 modules, as on page) | 01 কর্মক্ষেত্রের যোগাযোগে অংশগ্রহণ · 02 পেশাগত আচরণ ও ক্যারিয়ার-দক্ষতা · 03 পেশাগত স্বাস্থ্য ও নিরাপত্তা (OSH) বিধি প্রয়োগ · 04 ডিজিটাল যোগাযোগ ও কাজের টুলস · 05 পেশাদার শিষ্টাচার ও গ্রাহকের সঙ্গে আন্তঃব্যক্তিক দক্ষতা · 06 কর্মক্ষেত্রের মৌখিক ইংরেজি ও শুভেচ্ছা বিনিময় · 07 ব্যবসায়িক পাঠ ও কারিগরি বিষয় বোঝা · 08 পেশাদার ইমেইল ও ব্যবসায়িক লেখা · 09 কাজের উপস্থাপনা ও পেশাগত আলোচনা | VERIFIED-LIVE |
| Learning outcomes (derived from module lines on page) | Workplace conversation and listening; phone calls and customer Q&A; greeting customers and resolving disagreements; workplace email, incident reports and business notes; reading manuals and SOPs; safety vocabulary and signs; short talks and team meetings | VERIFIED-LIVE (module descriptions). Formal outcome statements [CONFIRM] |
| Target audience (page) | Job seekers, customer service and front-desk staff, overseas-bound workers | VERIFIED-LIVE |
| Workplaces listed (page) | Call centre/BPO, customer service desks, corporate front office, hotel and hospitality, travel agencies, garment buying houses, foreign NGOs | VERIFIED-LIVE (sector list only, no outcome data) |
| Fee | ৳9,600 (list ৳16,000, "৪০% ছাড়") | LIVE, UNCONFIRMED (decision 1). Not used in proposed copy |
| Search intent | Local commercial ("spoken/English speaking course in Dhaka") with a job angle; the searcher often expects a short spoken class | Analysis |
| Content gaps | Class days and times [CONFIRM] · batch start dates (selector empty) [CONFIRM] · instructor name and qualifications [CONFIRM] · certificate issuer and wording [CONFIRM, decision 2] · placement/proficiency test at entry? [CONFIRM] · class size [CONFIRM] · language of instruction (English with Bengali support?) [CONFIRM] · what "Internship এর সুযোগ" means for this course [CONFIRM] · instalments/payment methods [CONFIRM, decision 4] · is any IELTS content included? (assume **no**; do not target IELTS) | |

### Course 07 · Entrepreneurship Level 4: SEO strategy

_Source: `05_Course_SEO/course-07-entrepreneurship-level-4.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | Entrepreneurship Level 4 | VERIFIED-LIVE |
| Category (site) | Business & Entrepreneurship; at-a-glance "ব্যবসা ও ব্যবস্থাপনা" | VERIFIED-LIVE |
| Level | Level 4 | VERIFIED-LIVE |
| Hours / duration | 300 hours · 3 months full-time / 6 months part-time | VERIFIED-LIVE |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | HSC / diploma / graduate, **or** owner of a running business (এইচএসসি/ডিপ্লোমা/স্নাতক অথবা চলমান ব্যবসার মালিক) | VERIFIED-LIVE |
| Curriculum (9 modules, as on page) | 01 কর্মক্ষেত্রে যোগাযোগে নেতৃত্ব · 02 দলের কাজের চাপ ব্যবস্থাপনা · 03 ব্যবসা পরিচালনায় আইটির ব্যবহার (accounting software, CRM, ERP basics) · 04 প্রতিষ্ঠানের ঝুঁকি ব্যবস্থাপনা (risk, crisis, insurance) · 05 আর্থিক ও হিসাব ব্যবস্থাপনা (bookkeeping, P&L, cash flow) · 06 ব্যবসার সুযোগ ও সম্ভাব্যতা যাচাই (market research, competitor analysis, SWOT) · 07 পূর্ণাঙ্গ ব্যবসা পরিকল্পনা তৈরি (operations plan, financial forecast, pitching) · 08 মার্কেটিং, বিক্রয় ও ডিজিটাল প্রচার · 09 বাংলাদেশে ব্যবসার আইন-কানুন ও লাইসেন্স (trade licence, TIN, BIN, RJSC, labour law) | VERIFIED-LIVE |
| Learning outcomes (derived) | Assess a business idea; write a full business plan with forecast and pitch; keep accounts, read P&L and manage cash flow; use basic business software; plan marketing and sales; know licences and registrations needed in Bangladesh; manage team workload and risk | VERIFIED-LIVE (module lines). Formal outcomes [CONFIRM] |
| Target audience (page) | Aspiring entrepreneurs, small business owners, start-up founders, vocational graduates | VERIFIED-LIVE |
| Use areas listed (page) | Own business in retail, e-commerce, beauty parlour, health care, IT, manufacturing and trade | VERIFIED-LIVE |
| Fee | ৳9,000 (list ৳15,000, "৪০% ছাড়") | LIVE, UNCONFIRMED (decision 1) |
| Search intent | Mixed: informational ("entrepreneurship in business") far outweighs course intent | Analysis (`06`) |
| Content gaps | Class times and batch dates [CONFIRM] · instructor (business practitioner?) [CONFIRM] · certificate [CONFIRM, decision 2] · does the learner finish with a written business plan? [CONFIRM] · any mentoring or finance-access help (do **not** imply loans) [CONFIRM] · Bengali-language delivery [CONFIRM] · what "Internship এর সুযোগ" means for entrepreneurs [CONFIRM] | |

### Course 08 · CBT&A Level 4 (Competency Based Training & Assessment): SEO strategy

_Source: `05_Course_SEO/course-08-cbta-level-4.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | CBT&A Level 4 (Competency Based Training and Assessment) | VERIFIED-LIVE |
| Category (site) | Business & Entrepreneurship | VERIFIED-LIVE. Better fit: a "Trainer development" or "Professional" category [owner choice] |
| Level | Level 4 | VERIFIED-LIVE |
| Hours / duration | **Not shown** | [CONFIRM] |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | **Not shown** | [CONFIRM] (e.g. minimum education, prior skill qualification or work experience in a trade) |
| Curriculum | **Not shown.** Page has no syllabus section and no FAQ section | [CONFIRM]. Internal reference only: the public national CBLM file list (seen in search) has 11 units: working in the skills sector; OSH in a CBT&A environment; ICT for training and assessment; inclusivity; maintaining training equipment; professional competence; designing learning materials; organising sessions; delivering sessions; designing assessment; conducting assessment. **Do not publish this list until the owner confirms Astona teaches it.** |
| Learning outcomes (page, About paragraph) | Plan competency-based training; run classes; assess learner competence correctly | VERIFIED-LIVE |
| Target audience (page) | People who want to work as trainers and assessors | VERIFIED-LIVE. Likely also: skilled workers in a trade, vocational instructors, Astona's own graduates [CONFIRM] |
| Fee | ৳12,300 (list ৳20,500, "৪০% ছাড়") | LIVE, UNCONFIRMED (decision 1) |
| Search intent | Commercial, professional audience; often searching for batch date, fee, and assessment registration | Analysis |
| Content gaps (all [CONFIRM]) | Total hours and number of sessions · full-time/part-time options · class days and time (competitors offer evenings) · entry requirements · syllabus units · what assessment involves (portfolio, demonstration) · whether assessment/registration fees are separate · certificate issuer and wording (decision 2) · instructor (should be a qualified assessor) · batch dates | |

**Live description problem:** the lead line reads "NSDA-এর অধীনে প্রশিক্ষক ও অ্যাসেসর হিসেবে কাজ করার জন্য… আন্তর্জাতিক মানদণ্ড অনুযায়ী…". It names the regulator (rule conflict, decision 2) and claims "international standard" (unsourced). It also appears on the Entrepreneurship page's related card and on `/courses/`.

### Course 09 · Skin Care Level 2 & 3: SEO strategy

_Source: `05_Course_SEO/course-09-skin-care-level-2-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | Skin Care Level 2 & 3 | VERIFIED-LIVE |
| Category (site) | Beautification; at-a-glance "বিউটি ও অ্যাস্থেটিকস" | VERIFIED-LIVE |
| Level | Level 2 and Level 3 (one page) | VERIFIED-LIVE |
| Hours / duration | L2: 360 h, 3 months · L3: 270 h, 2.5 months (full-time); part-time "double" | VERIFIED-LIVE |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | Class 8 pass (Class 10 preferred); Level 2 completed for Level 3 | VERIFIED-LIVE |
| Curriculum (19 modules, as on page) | **L2:** 01 যোগাযোগ গ্রহণ ও সাড়া দেওয়া · 02 দলে কাজ করা · 03 OSH চর্চা · 04 পরিচ্ছন্নতা ও স্বাস্থ্যবিধি · 05 অ্যাস্থেটিক যন্ত্রপাতি ব্যবহার (facial steamer) · 06 ত্বকের ধরন নির্ণয় ও বিশ্লেষণ (Fitzpatrick scale) · 07 গভীর পরিষ্কার ও এক্সফোলিয়েশন · 08 হাতে ফেসিয়াল ম্যাসাজ · 09 ফেস মাস্ক ও আর্দ্রতা · 10 ট্রিটমেন্ট-পরবর্তী যত্ন ও রোদ থেকে সুরক্ষার পরামর্শ. **L3:** 11 দলগত কাজে নেতৃত্ব · 12 ডিজিটাল দক্ষতা (digital skin analysis device) · 13 সমস্যা সমাধান (skin reactions) · 14 ক্লিনিক্যাল স্বাস্থ্যবিধি ও জীবাণুমুক্তকরণ · 15 ত্বকের উন্নত শারীরবিদ্যা ও রোগতত্ত্ব · 16 মাইক্রোডার্মাব্রেশন ও পিল (AHA) · 17 ইলেকট্রোথেরাপি ফেসিয়াল · 18 অ্যান্টি-এজিং ও পিগমেন্টেশন ট্রিটমেন্ট · 19 অ্যাস্থেটিক ক্লিনিক পরিচালনা ও ক্লায়েন্ট সেবা | VERIFIED-LIVE |
| Learning outcomes (derived) | Identify skin types; perform cleansing, exfoliation, facial massage and masks hygienically; use a facial steamer and (L3) electrotherapy and microdermabrasion equipment; give aftercare and sun-protection advice; manage reactions; run clinic bookings and records | VERIFIED-LIVE (module lines). Formal outcomes [CONFIRM] |
| Target audience (page) | Aspiring skin-care specialists, facialists, parlour workers, cosmetic consultants | VERIFIED-LIVE |
| Roles listed (page) | Skin care technician, facialist, beauty consultant (parlour and skin clinic), aesthetic clinic technician | VERIFIED-LIVE (role list only) |
| Fee | ৳21,000 (list ৳35,000, "৪০% ছাড়"); unclear if this covers both levels | LIVE, UNCONFIRMED (decision 1) [CONFIRM scope] |
| Search intent | Commercial (course) is small; Bengali "স্কিন কেয়ার" (390) is mostly consumer how-to | Analysis (`06`) |
| Content gaps | Can a learner enrol in Level 2 only? [CONFIRM] · fee per level [CONFIRM] · class days/time (daytime batches for women per docs) [CONFIRM] · female instructors/staff (guardian question) [CONFIRM] · instructor qualifications [CONFIRM] · practice on models or each other? [CONFIRM] · what equipment the lab has [CONFIRM] · certificate (decision 2) · whether L3 procedures (peels, microdermabrasion) are practised under supervision and their scope limits [CONFIRM] | |

### Course 10 · Beautification Level 2 & 3: SEO strategy

_Source: `05_Course_SEO/course-10-beautification-level-2-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | Beautification Level 2 & 3 (About paragraph also says "Professional Beautification Training") | VERIFIED-LIVE |
| Category (site) | Beautification; at-a-glance "বিউটি কেয়ার" | VERIFIED-LIVE |
| Level | Level 2 and Level 3 | VERIFIED-LIVE |
| Hours / duration | 360 h per level; 3 months full-time / 6 months part-time per level | VERIFIED-LIVE (the knowledge base listed entry as "not read"; now read) |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | Class 8 pass (Class 10 preferred); Level 2 completed for Level 3 | VERIFIED-LIVE |
| Curriculum (22 modules, as on page) | **L2 (01–12):** কর্মক্ষেত্রের যোগাযোগ · দলগত পরিবেশে কাজ · কর্মমূল্যবোধ (ethics, punctuality, client confidentiality) · OSH (chemical safety, emergencies) · পরিচ্ছন্নতা ও স্বাস্থ্যবিধি · বিউটি যন্ত্রপাতি ব্যবহার (steamer, steriliser) · ত্বক বিশ্লেষণ · ফেসিয়াল ট্রিটমেন্ট · লোম অপসারণ / থ্রেডিং ও ওয়াক্সিং · ম্যানিকিউর ও পেডিকিউর · ডে ও ইভনিং মেকআপ · মৌলিক হেয়ার কেয়ার ও স্টাইলিং. **L3 (13–22):** ছোট দলে নেতৃত্ব · পরিবেশসম্মত কাজের মান · ডিজিটাল টুলস (salon software, digital client records) · উন্নত স্বাস্থ্যবিধি ও জীবাণুমুক্তকরণ (autoclave) · ক্লায়েন্ট যত্ন ও পরামর্শ (patch test, complaints) · উন্নত ফেসিয়াল ও ইলেকট্রো-থেরাপি · উন্নত ব্রাইডাল ও গালা মেকআপ (airbrush, photo/video) · নেইল আর্ট ও এক্সটেনশন · বডি ম্যাসাজ ও রিল্যাক্সেশন থেরাপি · স্যালন ব্যবসা ব্যবস্থাপনা ও বিক্রয় | VERIFIED-LIVE |
| Learning outcomes (derived) | All-round beautician skills (skin, hair removal, nails, make-up, basic hair) at L2; team leadership, advanced hygiene, client consultation, advanced facials, bridal make-up, nail extensions, body massage and salon management at L3 | VERIFIED-LIVE (module lines) |
| Target audience (page) | Parlour workers, aspiring beauticians, people who want to open their own parlour | VERIFIED-LIVE |
| Roles listed (page) | Beauty parlour, aesthetic clinic, bridal studio, TV channel, fashion house; own parlour or home service; senior beautician, salon supervisor, parlour manager | VERIFIED-LIVE (role list only) |
| Fee | ৳21,000 (list ৳35,000, "৪০% ছাড়"); unclear if both levels | LIVE, UNCONFIRMED (decision 1) |
| Search intent | Commercial: "parlour course", "beautification course", fee-checking | Analysis |
| Content gaps | Fee per level and L2-only enrolment [CONFIRM] · daytime batches and female instructors [CONFIRM] · practice on models? [CONFIRM] · instructor [CONFIRM] · certificate (decision 2) · the About page's "Beautification Diploma" with no page: same course or different? [CONFIRM] (audit C7) · body-massage module: female-only clients/learners? [CONFIRM, sensitive for guardians] | |

### Course 11 · Makeup Art Level 2 & 3: SEO strategy

_Source: `05_Course_SEO/course-11-makeup-art-level-2-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | Makeup Art Level 2 & 3 | VERIFIED-LIVE |
| Category (site) | Beautification; at-a-glance "বিউটি কেয়ার" | VERIFIED-LIVE |
| Level | Level 2 and Level 3 | VERIFIED-LIVE |
| Hours / duration | L2: 375 h, 3 months · L3: 290 h, 2.5 months (full-time); part-time double | VERIFIED-LIVE |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | Class 8 pass and basic art sense (প্রাথমিক শিল্পবোধ); Level 2 completed for Level 3 | VERIFIED-LIVE |
| Curriculum (19 modules, as on page) | **L2 (01–10):** যোগাযোগ (client welcome and advice) · দলে কাজ · OSH চর্চা · মেকআপের স্বাস্থ্যবিধি (brush sanitising, cosmetic safety) · ক্লায়েন্ট প্রস্তুতি ও ত্বক বিশ্লেষণ (priming) · বেস ও ফাউন্ডেশন (colour matching, blending) · চোখ ও ভ্রুর মেকআপ · কনটুর, হাইলাইট ও ব্লাশিং · ডে ও ইভনিং গ্ল্যামার মেকআপ · ব্রাইডাল মেকআপের মৌলিক বিষয়. **L3 (11–19):** দলগত কাজে নেতৃত্ব · সমস্যা সমাধান (cosmetic reactions) · ডিজিটাল প্রচারের মৌলিক বিষয় (social-media portfolio) · স্যালন ও স্টুডিওর পরিচ্ছন্নতা ব্যবস্থাপনা · উচ্চমানের কসমেটিক পণ্য বিশ্লেষণ (cosmetic chemistry, skin sensitivity) · উন্নত ব্রাইডাল ও ঐতিহ্যবাহী মেকওভার (traditional and reception looks) · ফ্যাশন ও এডিটোরিয়াল মেকআপ · এইচডি মিডিয়া ও ফটোগ্রাফি মেকআপ (4K camera, studio lighting) · স্পেশাল ইফেক্ট ও পিরিয়ড মেকআপের মৌলিক বিষয় | VERIFIED-LIVE |
| Learning outcomes (derived) | Hygienic client preparation; base, eye, brow, contour; day/evening/party looks; bridal basics (L2) and advanced traditional/reception bridal (L3); fashion/editorial, HD camera make-up, basic SFX; building a social-media portfolio | VERIFIED-LIVE (module lines) |
| Target audience (page) | Aspiring make-up artists, freelance beauty professionals, parlour owners | VERIFIED-LIVE |
| Roles listed (page) | Beauty parlour, bridal studio, TV network, freelance bridal make-up; senior bridal make-up artist, TV/film make-up technician | VERIFIED-LIVE (role list only) |
| Fee | ৳27,000 (list ৳45,000, "৪০% ছাড়") | LIVE, UNCONFIRMED (decision 1) |
| Search intent | Commercial ("makeup classes", "makeup course in dhaka"); the Bengali head "মেকআপ" (1,300) is consumer how-to | Analysis (`06`) |
| Content gaps | Kit included or bought separately? [CONFIRM] · practice on models? [CONFIRM] · portfolio photos taken during course? [CONFIRM] · class time and female instructors [CONFIRM] · instructor portfolio [CONFIRM] · certificate (decision 2) · L2-only enrolment and fee per level [CONFIRM] | |

### Course 12 · Hair Care and Dressing Level 2 & 3: SEO strategy

_Source: `05_Course_SEO/course-12-hair-care-and-dressing-level-2-3.md`_

| Field | Value | Status |
| --- | --- | --- |
| Name | Hair Care and Dressing Level 2 & 3 | VERIFIED-LIVE |
| Category (site) | Beautification; at-a-glance "বিউটি কেয়ার" | VERIFIED-LIVE |
| Level | Level 2 and Level 3 | VERIFIED-LIVE |
| Hours / duration | L2: 270 h, 2.5 months · L3: 360 h, 3 months (full-time); part-time double | VERIFIED-LIVE |
| Training mode | Campus | VERIFIED-LIVE |
| Eligibility | Class 8 pass and basic literacy (প্রাথমিক সাক্ষরতা); Level 2 completed for Level 3 | VERIFIED-LIVE (knowledge base said "not read"; now read) |
| Curriculum (19 modules, as on page) | **L2 (01–09):** যোগাযোগ · দলে কাজ · OSH চর্চা · স্যালনের পরিচ্ছন্নতা · হেয়ার ট্রিটমেন্টের জন্য ক্লায়েন্ট প্রস্তুত করা (draping, scalp assessment) · মৌলিক হেয়ার কাটিং (solid form, graduated cut) · শ্যাম্পু ও ব্লো-ড্রাই (blow-out, roller setting) · হেয়ার রিবন্ডিং ও স্মুদিং (chemical straightening) · মৌলিক হেয়ার কালার (global colour, grey coverage). **L3 (10–19):** দলগত কাজে নেতৃত্ব · ডিজিটাল দক্ষতা (salon booking software) · সমস্যা সমাধান (client complaints) · উন্নত স্বাস্থ্যবিধি ও যন্ত্রের রক্ষণাবেক্ষণ (chemical safety, autoclave) · ক্লায়েন্ট পরামর্শ ও ট্রাইকোলজি (চুলের বিজ্ঞান) · উন্নত প্রিসিশন কাটিং (asymmetric, texturised) · ক্রিয়েটিভ কেমিক্যাল টেক্সচারিং ও পার্মিং · ক্রিয়েটিভ কালারিং ও হাইলাইটিং (balayage, ombré, colour correction) · উন্নত স্টাইলিং ও আপডু (bridal updo) · হেয়ার স্যালন পরিচালনা ও খুচরা বিক্রয় | VERIFIED-LIVE |
| Learning outcomes (derived) | Safe client preparation and scalp assessment; basic and precision cutting; blow-dry and setting; chemical straightening, perming; colouring from global to balayage and correction; bridal updos; salon bookings, complaints, retail | VERIFIED-LIVE (module lines) |
| Target audience (page) | Aspiring hair stylists, parlour workers, salon owners | VERIFIED-LIVE |
| Roles listed (page) | Junior stylist in beauty parlours **and barber salons**; senior stylist in luxury salons, fashion studios, media production; salon manager | VERIFIED-LIVE (role list only) |
| Fee | ৳21,000 (list ৳35,000, "৪০% ছাড়") | LIVE, UNCONFIRMED (decision 1) |
| Search intent | Small commercial demand; "women's hairdressing" (90) is mixed consumer/salon intent | Analysis (`06`) |
| Content gaps | Is the course open to men? The page mentions barber salons; the docs target women [CONFIRM] · women's vs men's cutting covered? [CONFIRM] · practice on mannequin heads or live models? [CONFIRM] · tools/kit [CONFIRM] · chemical-safety training and patch tests [CONFIRM explicit] · class time, female instructors [CONFIRM] · instructor · certificate (decision 2) · L2-only and fee per level [CONFIRM] | |
