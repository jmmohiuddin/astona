# 08 · Local SEO Strategy: Mohammadpur, Dhaka, Bangladesh

Evidence date: 4 Dec 2026. Every external fact is from Tavily/Exa searches or Keyword Planner (see `06` and `07 GEO`). **No profile was created and no one was contacted.**

## 1. Situation (VERIFIED unless marked)

- **Google Business Profile (GBP): not found by Tavily or Exa.** The owner needs to confirm whether one exists (unverified, claimed by someone else, or none).
- **Local keyword demand is in Maps, not in "Mohammadpur" keywords.** Keyword Planner returned no volume for "training center mohammadpur". It returned 20/month for "caregiver course near me" and 90/month for "technical training center near me" (BD). "Near me" searches are answered from GBP.
- **NAP conflict (critical):** 01410356991 and 01410356992 appear publicly with an **Agargaon** address under another business name (a sister concern's Facebook post). Astona's site says Mohammadpur. Google can merge the two entities or reject a GBP verification.
- **Name collision:** "Astona" on its own returns a Swiss music academy (Astona International). Every listing should read **"Astona, Dhaka"** / **"অ্যাস্টোনা, ঢাকা"** in its description, and the business name must not be stuffed with keywords.
- **The website shows no address on the Contact page** in the 4 Dec extract, and the theme's fallback is a placeholder (audit N1). Check this before any listing goes live.

## 2. Canonical NAP (one form, used everywhere: decision needed)

| Field | Proposed value | Status |
| --- | --- | --- |
| Name | Astona (অ্যাস্টোনা) | [CONFIRM: owner decision 7; use the registered name if it differs] |
| Address | 21/F, 1st Floor, Block-D, Bashbari Main Road, Mohammadpur, Dhaka-1207 | VERIFIED on the site header, 2 Dec |
| Phone | 01410356991 (primary), 01410356992 | VERIFIED; **conflict N2** |
| Email | astona.com.bd@gmail.com | VERIFIED; a domain email is recommended |
| Hours | Sat–Thu 9:00 AM–8:00 PM, Friday closed | VERIFIED on site; [CONFIRM] for GBP |
| Website | https://astona.com.bd/ | VERIFIED |
| Map pin | [CONFIRM exact building pin] | – |

## 3. Google Business Profile plan (owner executes; nothing done)

1. **Fix the NAP conflict first** (N2). Either use separate phone numbers for each business, or document clearly that the two share numbers but have different addresses. Do not create a second listing at the Agargaon address under Astona's name.
2. **Claim or create** a profile at the Mohammadpur address. **Primary category:** "Vocational school" (fits a training centre; check the category list in-app). Possible secondary categories: "Training centre", "Language school" (English for Work), "Beauty school" (only if beauty is in scope, decision 3). Don't use "Beauty salon": no salon services are offered or promoted.
3. **Description (≤750 characters, Bengali first):** courses by family, campus training, full-time and part-time options, the area served. No "best", no job or visa promises, no NSDA naming.
4. **Products/Services:** one entry per course, with the course page URL. Show the fee only once decision 1 is made.
5. **Photos:** real classroom and lab photos, the entrance and the signboard. These double as consent-checked content for the site.
6. **Reviews:** ask every completing batch with a plain link. **No incentives, no staff reviews, no review gating.** Reply to every review.
7. **Q&A and posts:** post each new batch start date. Seed Q&A only with real questions from the call log.
8. **UTM-tag the website link** (`?utm_source=google&utm_medium=organic&utm_campaign=gbp`) so GA4 can count GBP visits.

## 4. Other local citations (white-hat; full list in `07_GEO_Entity_and_Citation_Plan.md` §4)

Order: GBP → Facebook page About section (NAP identical) → Bing Places (imports from GBP) → Apple Business Connect → OpenStreetMap → Moumachi (DR 28), AddressBazar Mohammadpur training-centre page (DR 32), Infoisinfo Mohammadpur → LinkedIn company page (8 followers today; ownership [CONFIRM]). Skip justdial: its "Dhaka" pages are Dhaka, Bihar, India.

## 5. Website local signals (each needs approval)

| Change | Where | Note |
| --- | --- | --- |
| Full NAP in plain text in the footer and on Contact; embedded map | footer.php / page-contact.php (via the `astona_contact` filter) | Fixes N1 |
| `EducationalOrganization` + `LocalBusiness` JSON-LD with address, geo, telephone, openingHours, sameAs | class-seo.php (draft in `07_GEO_Entity_and_Citation_Plan.md` §5.2) | `sameAs` only for confirmed profiles |
| A "How to reach us" block: landmarks, nearby areas (Mohammadpur, Lalmatia, Adabor, Shyamoli), bus stops [CONFIRM] | Contact page | One real location, so **no neighbourhood doorway pages** |
| A location line on every course page: "ক্লাস হয় মোহাম্মদপুর ক্যাম্পাসে" | Course template | Matches the "training mode: campus" fact |

## 6. Measuring

GBP Insights (searches, calls, direction requests) monthly · GA4 sessions with `utm_campaign=gbp` · call clicks (`begin_admission`/tel events already exist in the theme) · manual local-pack check for 5 queries ("caregiver course near me", "parlour course near me", "spoken english course mohammadpur", "training centre mohammadpur", "কেয়ারগিভার কোর্স") from a Dhaka phone, logged monthly. No targets until there are 4 weeks of data.
