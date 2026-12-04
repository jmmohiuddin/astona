# 08 · GEO entity and citation plan

Prepared 4 Dec 2026. Draft for owner approval. **Nothing was published, listed, claimed, purchased or sent to anyone.** No one was contacted.

**How to read the numbers.** Every number is labelled:
- **VERIFIED**: seen in a tool result on 4 Dec 2026. The source is named.
- **ESTIMATE**: a judgement, not a measurement.

**Tools used (4 Dec 2026):** Tavily search and extract, Exa search (including its place-listing index), and Ahrefs `public-domain-rating-free`. Ahrefs Brand Radar returned **"Insufficient plan"** (VERIFIED, one attempt, `brand-radar-ai-responses`), so no AI-answer data was available. astona.com.bd, google.com and archive.org cannot be fetched directly from this environment. Astona's own pages were read as text through Tavily.

**Main limitation.** This environment **cannot query ChatGPT, Gemini, Perplexity, Copilot or Google AI Overviews**. Section 2 therefore uses web-search results as a **proxy for what AI engines retrieve**. It does not show what they actually cite. The real baseline (section 6) must be run by hand or with a paid tool.

---

## Summary

1. **Outside its own website, Astona is close to invisible.** Across 12 brand searches (name, Bengali name, both phone numbers, domain, address), Tavily and Exa found **no Facebook page, Google Maps or Business Profile listing, directory entry, news story or YouTube channel for Astona** (VERIFIED, Tavily/Exa, 4 Dec 2026). The only off-site items were:
   - an unconfirmed LinkedIn company page called "ASTONA"; and
   - a sister-concern Facebook post that gives **Astona's two phone numbers with a different (Agargaon) address**, which is a NAP conflict (NAP = name, address, phone).
2. **The name "Astona" is taken in search by an unrelated brand.** Astona International, a Swiss summer music academy, owns the Facebook, YouTube, Instagram and .ch/.com results for "Astona". An AI answering "What is Astona?" with no location will most likely describe the music academy (ESTIMATE). Astona's entity signals must always pair the name with "Dhaka" or "Mohammadpur, Bangladesh".
3. **In 0 of 16 topic queries did astona.com.bd appear** (VERIFIED, Tavily/Exa, 4 Dec 2026). The source most often retrieved was **facebook.com, in 11 of 16 queries**. Next came government portals (.gov.bd, 4 of 16), apromis.app (4), instagram.com (4), and three competitor sites (cib.edu.bd, fbiahp.institute and compliancetrainingbd.com, 3 each).
4. **The fastest gains are free:** a verified Google Business Profile, Bing Places, an official Astona Facebook page with matching NAP, a YouTube channel, a clean llms.txt and full Organization JSON-LD with `sameAs`. **Wikidata is not appropriate yet**: there are no independent reliable sources.

---

## 1. Brand mention scan

### 1.1 Searches run (4 Dec 2026)

| # | Query / method | Tool | Astona-related off-site result? |
| --- | --- | --- | --- |
| 1 | `Astona training center Mohammadpur Dhaka` | Tavily (advanced) | No. Results were astona.com.bd pages plus unrelated directories |
| 2 | `"01410356991"` | Tavily (advanced) | **Yes**: sister-concern Facebook post (see 1.2 row 2) |
| 3 | `"01410356992"` | Tavily (advanced) | **Yes**: the same Facebook post |
| 4 | `অ্যাস্টোনা কেয়ারগিভার প্রশিক্ষণ মোহাম্মদপুর` | Tavily | No. One astona.com.bd page (`?p=1917`), otherwise Bikroy job ads |
| 5 | `Astona Beauty & Vocational Training Center Dhaka caregiver course` | Exa | No. The place index returned 10 other caregiving institutes, none of them Astona |
| 6 | `Astona facebook Bashbari Mohammadpur caregiving beauty training` | Tavily (advanced) | No. Facebook results were Astona International (Switzerland) |
| 7 | `"astona.com.bd"` excluding the site itself | Tavily (advanced) | No. Results were Astona International, Air Astana and Aston Carter |
| 8 | `ASTONA skills training institute Bashbari Mohammadpur Dhaka 1207` | Exa | No. Place index for Bashbari Road shows other institutes, not Astona |
| 9 | `Astona Beauty Vocational Training Center` (country: Bangladesh) | Tavily (advanced) | No. Only astona.com.bd pages |
| 10 | `Astona apromis training Mohammadpur`, limited to apromis/facebook/linkedin/bdjobs/youtube | Tavily | No |
| 11 | LinkedIn `linkedin.com/company/astona` | Tavily extract | Page exists: "ASTONA", 8 followers, 2 employees (VERIFIED). **Ownership not confirmed.** No location or description was returned |
| 12 | `Astona Mohammadpur Dhaka` | Exa (place index) | No. Nearby places only (e.g. "Astha Point", "Astra Lounge") |

### 1.2 Off-site mentions found

| # | URL | Type | Name shown | Address shown | Phone shown | NAP match? |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | https://www.linkedin.com/company/astona | LinkedIn company page | ASTONA | None returned | None returned | **Unknown**. [CONFIRM whether Astona owns it] |
| 2 | https://www.facebook.com/61589462311832/posts/122116382067315410 (sister-concern page) | Facebook post | Sister concern's name, **not Astona** | Agargaon, Dhaka (not Bashbari, Mohammadpur) | 01410356991, 01410356992 | **No: same phones, different name and address.** The post advertises a paid skin care Level 3 package (৳5,000, VERIFIED from snippet) |
| 3 | astona.com.bd pages (Home, About, Courses, course pages, FAQ, Faculty, Admissions, Contact, Success Stories) | Own site | Astona / ASTONA | Not in extracted Contact text (see note) | 01410356991 (92) | Own site, so not a citation |

**Note on row 3:** the Contact page text extracted on 4 Dec shows the phone numbers but **no street address**. The 1 Dec audit and the Branches data in the codebase hold the address. Before any listing goes live, confirm the address is visible as text on the Contact page and in the footer.

### 1.3 Not found by Tavily/Exa (4 Dec 2026)

"Not found" means these search tools did not return it. **It does not mean the item does not exist.** The owner should confirm each one.

| Asset | Status |
| --- | --- |
| Google Business Profile / Google Maps listing for Astona | **Not found by Tavily/Exa.** Exa's place index has no Astona at Bashbari Road. google.com could not be checked directly |
| Official Astona Facebook page | **Not found by Tavily/Exa.** The 1 Dec audit noted an empty "Social media" footer heading |
| YouTube channel | **Not found by Tavily/Exa** (the "Astona" YouTube result is Astona International) |
| Instagram, TikTok | **Not found by Tavily/Exa** |
| Bing Places, Apple Business Connect | Not checkable here. Status unknown |
| Bangladeshi directories (moumachi.com.bd, infoisinfo.com.bd, addressbazar.com, bikroy.com) | **Not found by Tavily/Exa** |
| Government training registries (BTEB institute list, AProMIS training list) | **Not found by Tavily/Exa** |
| News coverage (Prothom Alo, Daily Star, BSS, others) | **Not found by Tavily/Exa** |
| Wikipedia / Wikidata | **Not found by Tavily/Exa** |

### 1.4 Name collisions that confuse AI engines (VERIFIED, Tavily, 4 Dec 2026)

- **Astona International** (astona-international.com / .ch), a Swiss-registered summer music academy. It has a Facebook page (`facebook.com/astonainternational`, 767 likes per snippet), a YouTube channel (`youtube.com/user/AstonaRecordings`) and Instagram posts.
- Similar-looking names also returned: Air Astana, Aston Carter, Astrana Health, Astoria.

**Consequence (ESTIMATE):** for a bare "Astona" query, an AI will default to the music academy. Every Astona profile, schema block and llms.txt line should say **"Astona, Dhaka"** or **"Astona skills training centre, Mohammadpur, Dhaka"**, and `sameAs` should tie the profiles together.

---

## 2. Citation source landscape (proxy for AI retrieval)

**Method.** 16 AI-style queries were run (12 in English, 4 in Bengali) through Tavily (country boost: Bangladesh where supported) and Exa, on 4 Dec 2026. The top 7–10 results per query were recorded. AI engines use their own indexes (ChatGPT search, Copilot: Bing plus others; Gemini and AI Overviews: Google; Perplexity: its own index plus others), so this is **a proxy, not their citations**.

### 2.1 Queries and the domains that surfaced (VERIFIED, 4 Dec 2026)

| # | Query | Tool | Domains surfaced (top first) | Astona? |
| --- | --- | --- | --- | --- |
| Q1 | best caregiver training institute in Dhaka | Tavily | cib.edu.bd, facebook.com (CIB), training.beveridgefoundation.org, facebook.com (BCTTI), bracjpgsph.org, priyojoninstitute.com, csti.com.bd, compliancetrainingbd.com, pksf.org.bd | No |
| Q2 | caregiver course fee in Bangladesh | Tavily | cib.edu.bd, facebook.com (CIB), wcimt.edu.bd, faithbangladesh.org, hrtdmi.com, hrtdei.com, compliancetrainingbd.com ×2 | No |
| Q3 | how to become a caregiver in Japan from Bangladesh | Tavily | inochieducation.com, tokhimo.com, y-axis.com, youtube.com, facebook.com (group), dhakalanguage.com, danaasia.org, japanbanglagetaway.com | No |
| Q4 | beautician course in Dhaka for women | Tavily | btiofficial.com, facebook.com (IQRA), nid.edu.bd, apromis.app, facebook.com (BTI), hcubebd.com, persona.com.bd, lookbd.net | No |
| Q5 | English for work course Dhaka | Tavily | elearning.bdjobs.com, ieltszenon.com, fbiahp.institute, banglayielts.com, facebook.com (group), proenglishbd.com, mentorslearning.com, englishworldbd.com, themessageinstitute.com, bridgeconsultancy.com.bd | No |
| Q6 | dementia care training Bangladesh | Tavily | apromis.app, neurologyacademy.org, apexlearningcentre.com.bd, fbiahp.institute, cib.edu.bd, nursinghomecarebd.com, csti.com.bd, bracjpgsph.org, compliancetrainingbd.com | No |
| Q7 | কেয়ারগিভার প্রশিক্ষণ কোর্স ঢাকা | Tavily | fbiahp.institute, youtube.com, facebook.com (CIB), facebook.com (info page), youtube.com, facebook.com (UMTTI), bttdc.org, teacherstimebd.com, instagram.com, linkedin.com | No |
| Q8 | বিউটিফিকেশন কোর্স ঢাকা মহিলাদের জন্য | Tavily | youth.sadar.brahmanbaria.gov.bd, dyd.gov.bd, prothomalo.com (off-topic), jms.gaibandha.gov.bd, linkedin.com (LOOK Institute), dwa.nawabganj.dhaka.gov.bd, bitac.gov.bd, risingbd.com (off-topic), dwa.gov.bd ×2 | No |
| Q9 | CBT&A Level 4 trainer assessor course Dhaka fee | Tavily | isd.edu.bd ×3, ecampus.btebcbt.gov.bd ×2, dmrsti.edu.bd, linkedin.com, nsda.gov.bd, dttti.gov.bd | No |
| Q10 | makeup artist course Mohammadpur Dhaka | Tavily | nid.edu.bd, facebook.com ×2, theknowledgeacademy.com, faceme.com.bd, instagram.com, justdial.com (Dhaka, **Bihar, India**) | No |
| Q11 | skin care course Dhaka Level 2 beauty training | Tavily | facebook.com ×3, aesthetichub.com.bd, justdial.com (India), apexlearningcentre.com.bd, apromis.app, persona.com.bd, artisaninstitutebd.com | No |
| Q12 | বিউটি পার্লার কোর্স ঢাকা ভর্তি | Tavily | facebook.com ×2, worldinfo57.com, sobkisulagbe.com, instagram.com, selectyouruniversity.com (India), youtube.com ×2, tiktok.com, beautytraininginstitute.xyz | No |
| Q13 | জাপানে কেয়ারগিভার হিসেবে যাওয়ার উপায় বাংলাদেশ থেকে | Tavily | bebrainernursing.com, japanbanglagetaway.com, facebook.com ×2, jicwels.or.jp, skillfour.com, ekushey-tv.com, instagram.com, bbc.com (Bangla), ajkerbangladesh.com.bd | No |
| Q14 | child care caregiving training course for infants, toddlers, Dhaka | Exa | priyojoninstitute.com, faithbangladesh.org, sp.seip-fd.gov.bd, sretti.org, bharasainstitute.com, ayatcare.training, simecinstitute.edu.bd, asiaskill.org, ankur.care, NSDA competency-standard PDF (government object storage) | No |
| Q15 | entrepreneurship training course Dhaka for women | Exa | bracu.ac.bd ×3, agweb.org.bd, cityalo.com, ebl.com.bd, en.lalsabujprokash.com, smef.portal.gov.bd, aiub.edu, deied.bhtpa.gov.bd | No |
| Q16 | primary health care level 2 / special needs caregiving training Dhaka | Tavily | facebook.com ×6 (FBIAHP page, assessor groups, UHTTI and others), apromis.app ×2 | No |

A Bengali fee query (`কেয়ারগিভার কোর্স ঢাকা ফি`) returned **0 results** in Tavily (VERIFIED). Bengali coverage in this proxy is thinner than in Google, which is another reason to run the manual baseline.

### 2.2 Tally: most-surfaced domains (VERIFIED counts from 2.1, 4 Dec 2026)

| Rank | Domain | Queries it appeared in (of 16) | Results | Type | Ahrefs DR (VERIFIED, 4 Dec) |
| --- | --- | --- | --- | --- | --- |
| 1 | facebook.com (pages, groups, posts) | **11** | 25 | Facebook | n/a |
| 2 | *.gov.bd (DYD, DWA, BITAC, BTEB eCampus, DTTTI, SEIP, SME Foundation, BHTPA) | 4 | 15 | Government | btebcbt.gov.bd 36; sp.seip-fd.gov.bd 42; nsda.gov.bd 59 |
| 3 | apromis.app (training-programme registry) | 4 | 5 | Directory / registry | 7 |
| 4 | instagram.com | 4 | 4 | Social | n/a |
| 5 | cib.edu.bd | 3 | 3 | Competitor | 11 |
| 5 | fbiahp.institute | 3 | 3 | Competitor | 1.8 |
| 5 | compliancetrainingbd.com | 3 | 4 | Competitor | 0.5 |
| 5 | youtube.com | 3 | 5 | YouTube | n/a |
| 5 | linkedin.com | 3 | 3 | Social / professional | n/a |
| 10 | faithbangladesh.org | 2 | 2 | Competitor | 27 |
| 10 | bracjpgsph.org | 2 | 2 | Competitor (university) | 43 |
| 10 | priyojoninstitute.com | 2 | 2 | Competitor | 6 |
| 10 | csti.com.bd | 2 | 2 | Competitor (Mohammadpur) | 0.0 |
| 10 | nid.edu.bd | 2 | 2 | Competitor (beauty) | 23 |
| 10 | persona.com.bd | 2 | 2 | Competitor (beauty) | 14 |
| 10 | apexlearningcentre.com.bd | 2 | 2 | Competitor | 0.3 |
| 10 | japanbanglagetaway.com | 2 | 2 | Guide / content | not checked |
| 10 | justdial.com | 2 | 2 | Directory (**India**; noise) | not checked |
| – | News (prothomalo, risingbd, ekushey-tv, bbc.com/bengali, ajkerbangladesh) | 2 | 5 | News | prothomalo.com 81 |
| – | Wikipedia | **0** | 0 | Wikipedia | – |
| – | **astona.com.bd** | **0** | 0 | Own site | 0.0 |

Other DRs checked on 4 Dec (VERIFIED, Ahrefs free API): bdjobs.com 76, bikroy.com 62, addressbazar.com 32, moumachi.com.bd 28, infoisinfo.com.bd 9, hrtdei.com 8, wcimt.edu.bd 6, btiofficial.com 6, skillfour.com 4.9, isd.edu.bd 3.8, inochieducation.com 0.5, lookbd.net 0.0. Earlier figures in the brief: hrtdmi.com 10, ciprb.org 38.

### 2.3 What this means (ESTIMATE)

- **Facebook is the main evidence base for this market.** Most Bangladeshi providers publish fees, batch dates and addresses only in Facebook posts. Perplexity and ChatGPT search do retrieve facebook.com post pages (they appeared in this proxy), but logged-out access is unreliable, so AI engines will prefer a website that states the same facts in plain text. Astona needs both: a Facebook page for discovery and a website with fee, hours and NAP in text for citation.
- **Competitors win with low authority.** fbiahp.institute (DR 1.8) appeared in 3 queries because it has a dedicated, bilingual, FAQ-style page per course ("Caregiver Training in Dhaka, Bangladesh"). Content structure is doing the work, not links.
- **Government portals own the free-training intent.** dyd.gov.bd and dwa.gov.bd own "beautification course for women", and apromis.app owns the ASSET-funded batches. Astona sells paid courses, so it should answer "free versus paid" honestly on its own pages, not compete for "free course" queries.
- **"Japan caregiver" queries are answered by guide sites and YouTube, not by training centres.** A factual Bengali guide on astona.com.bd (pathways, tests, costs, linking to official Japanese sources such as JICWELS) is the realistic citation play. It must not promise placement.
- **Wikipedia does not figure in this niche.** Wikipedia and Wikidata are not levers here (see 3.3).

---

## 3. Entity gaps

### 3.1 What an AI needs to describe Astona correctly

| Fact | Current state | Status |
| --- | --- | --- |
| One canonical name | Several forms in use: "Astona", "ASTONA", "অ্যাস্টোনা", "Astona Beauty & Vocational Training Center", and the tagline "বিউটি ও স্কিল ট্রেনিং সেন্টার" as the site title and llms.txt summary | **Inconsistent.** Decide (see 3.2) |
| Legal / registered name | Unknown | [CONFIRM] |
| Founding date and founders | Not stated anywhere found | [CONFIRM] |
| Type of entity | "Skills-based education and professional training institution" (About page, VERIFIED) | OK. Use consistently |
| Address | 21/F, 1st Floor, Block-D, Bashbari Main Road, Mohammadpur, Dhaka-1207 (brief) | Not found as text on the Contact page extract (4 Dec). **Must appear in text** on Contact page and footer |
| Phones | 01410356991, 01410356992 (site header, VERIFIED) | **Conflict**: the same numbers appear on a sister-concern Facebook post with an Agargaon address |
| Email | astona.com.bd@gmail.com (brief) | Not seen in 4 Dec extracts. [CONFIRM it is shown on site] |
| Hours | "Saturday to Thursday, 9:00 AM – 8:00 PM" (live llms.txt, VERIFIED 4 Dec) | [CONFIRM] before adding to schema or GBP |
| Courses | 12 courses on /courses/: 1 language, 5 caregiver, 4 beautification, 2 business (VERIFIED, Tavily extract of /courses and Home, 4 Dec) | OK. Durations and fees are on course pages |
| Profiles (`sameAs`) | None confirmed | **Missing**. Create, then list |
| Logo URL | Not checked | [CONFIRM] |
| Disambiguation from Astona International | None | **Missing**. Always add "Dhaka, Bangladesh" |

### 3.2 Inconsistencies to fix (owner decisions)

1. **Display name.** Recommended: **"Astona"** in running text, with **"অ্যাস্টোনা"** as the single Bengali form. Use "ASTONA" only inside the logo. Retire "Astona Beauty & Vocational Training Center" unless it is the registered name. If it is the registered name, use it as `legalName` only.
2. **Descriptor.** Pick one English and one Bengali line and use them on the site title, GBP, Facebook "About", llms.txt and schema `description`. The current tagline "বিউটি ও স্কিল ট্রেনিং সেন্টার" leads with beauty, but 5 of 12 courses are caregiving. Suggested: "Skills training centre in Mohammadpur, Dhaka: caregiving, beauty, English for Work and entrepreneurship courses" / "মোহাম্মদপুর, ঢাকার দক্ষতা প্রশিক্ষণ কেন্দ্র".
3. **About page content.** It names a regulator and the sister concern. Owner rule: neither is to be promoted. Remove or reword per the decision already pending in README decision 2. The CBT&A course card also names the regulator.
4. **Phone-number sharing with the sister concern.** As long as the sister concern's Facebook posts list 01410356991/2 with an Agargaon address, Google and AI engines may merge the two entities or show the wrong address (ESTIMATE). Options, for the owner to decide: (a) give Astona its own numbers; (b) have the sister concern stop publishing these numbers; (c) accept the risk. Do not link to the sister concern from any Astona profile.
5. **llms.txt** is generated by the Hostinger plugin. It contains a tagline only, a question without an answer, an MCP link with no `https://` scheme, and notes that the legal pages are "not reviewed by a lawyer". Replace it with the draft in section 5.1 and confirm that the plugin will not overwrite it.

### 3.3 Wikidata and Wikipedia eligibility

Wikidata's notability policy (WD:N) accepts an item that:
1. has at least one valid sitelink (e.g. a Wikipedia article); **or**
2. "refers to an instance of a clearly identifiable conceptual or material entity" that "can be described using serious and publicly available references"; **or**
3. fulfils a structural need.

**Assessment (ESTIMATE):** Astona does not currently meet these criteria in a defensible way. There is no Wikipedia article. The search found **no independent, serious public references** (news, government registry, academic): the only sources are Astona's own site and an unconfirmed LinkedIn page. A self-created item would probably be deleted, and it would look like promotion.

**Recommendation:** **do not create a Wikidata item now.** Re-check once at least two independent reliable sources exist, for example a government training-provider registry entry or substantive coverage in a national newspaper. Wikipedia (English or Bengali) has a stricter bar (significant independent coverage) and is not a realistic target.

---

## 4. Citation opportunity list (white-hat only)

Rules for every item: no paid links, no PBNs, no fake or incentivised reviews, NAP identical to the website, and **no outreach without owner approval** (this plan contacted no one).

| # | Source | URL | Type | Cost | Effort | Why AI engines might use it |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Google Business Profile | https://business.google.com | Maps / local listing | Free | Medium (verification by video or postcard; category "Vocational school" or "Training centre"; photos; hours) | Feeds Google local results and AI Overviews/AI Mode, and Gemini's place answers (ESTIMATE). The most important single entity anchor |
| 2 | Bing Places for Business | https://www.bingplaces.com | Maps / local listing | Free | Low (can import from GBP) | Bing data reaches Copilot and is one of the sources ChatGPT search draws on (ESTIMATE; providers do not publish exact mixes) |
| 3 | Apple Business Connect | https://businessconnect.apple.com | Maps / local listing | Free | Low | Apple Maps and Siri answers on iPhones (ESTIMATE) |
| 4 | Official Astona Facebook page | https://www.facebook.com/pages/create | Facebook | Free | Medium (complete About with NAP, category, website, hours; regular course posts with fee and batch dates) | Facebook appeared in **11 of 16** proxy queries (VERIFIED). Must be a separate page from the sister concern |
| 5 | YouTube channel | https://www.youtube.com | YouTube | Free | Medium (short Bengali explainers per course; real class footage with consent) | YouTube appeared in 3 of 16 queries (VERIFIED), including the Japan caregiver queries. Google AI features cite YouTube (ESTIMATE) |
| 6 | LinkedIn company page | https://www.linkedin.com/company/astona | Social / professional | Free | Low (claim or confirm ownership; add location, website, description) | LinkedIn appeared in 3 of 16 queries (VERIFIED). Lets alumni list Astona as their training provider |
| 7 | Instagram profile | https://www.instagram.com | Social | Free | Low–medium | Appeared in 4 of 16 queries (VERIFIED); strong for the beauty courses |
| 8 | Moumachi business directory | https://www.moumachi.com.bd | Bangladeshi directory | Unknown (has a "Promote your business" programme; basic listing cost unverified) | Low | DR 28 (VERIFIED). Has area pages for "Beauty Care Training Center" by Dhaka locality; structured NAP, hours and reviews |
| 9 | Infoisinfo Bangladesh (Mohammadpur) | https://mohammadpur-dhaka.infoisinfo.com.bd/search/courses-training-centers | Bangladeshi directory | Unknown | Low | Its Mohammadpur training-centre pages appeared in brand search 1 (section 1.1) (VERIFIED, Tavily, 4 Dec); structured NAP |
| 10 | AddressBazar, Training Center, Mohammadpur | https://www.addressbazar.com/education-career/training-center/area/Mohammadpur | Bangladeshi directory | Unknown | Low | DR 32 (VERIFIED); has a Mohammadpur training-centre area page |
| 11 | OpenStreetMap | https://www.openstreetmap.org | Open map data | Free | Low (add the building and amenity with the correct name; no promotional text) | Open map data is reused by many apps and data aggregators (ESTIMATE) |
| 12 | bdjobs Training | https://elearning.bdjobs.com | Job / training portal | Unknown (provider listing terms not checked) | Medium | bdjobs.com DR 76 (VERIFIED); appeared for "English for work course Dhaka" (Q5). Fits English for Work and CBT&A |
| 13 | Bikroy, Tuition & training category | https://bikroy.com/bn/ads/mohammadpur/tuition | Classifieds | Free basic ad; paid boosts (do not buy) | Low | DR 62 (VERIFIED); ranks for Mohammadpur training searches. Low citation value: AI engines rarely cite classifieds (ESTIMATE). Optional |
| 14 | Government training registries (BTEB institute list, AProMIS) | https://btebcbt.gov.bd/utility/instituteList · https://apromis.app/institute-trainings | Government / registry | Free, but **only if Astona actually holds the registration or runs a programme batch** | High (regulatory, not marketing) | Gov.bd and apromis.app appeared in 4 queries each (VERIFIED). These are the independent references that would later support Wikidata. [CONFIRM status]. Do not name the regulator on Astona's own pages unless the owner relaxes that rule |
| 15 | National and local news, education/youth sections (e.g. Prothom Alo English "Youth > Education") | https://en.prothomalo.com/youth/education | News (earned) | Free (editorial; **never pay for placement**) | High | prothomalo.com DR 81 (VERIFIED). It has published course notices for a Chattogram caregiving centre (VERIFIED, Exa). Only when there is real news (first graduating batch, a scholarship). Owner approval needed before any contact |
| 16 | Alumni-based content (owned) | astona.com.bd/success-stories (currently "coming soon", VERIFIED) | Owned + social | Free | Medium (written consent, real names or initials, course, batch, outcome; no edits that change meaning) | First-hand outcomes are what AI answers to "is Astona good?" need. Alumni can also list Astona on LinkedIn |
| 17 | Genuine Google reviews from completed students | GBP review link | Reviews | Free | Ongoing (ask every completing batch; **no incentives, no staff reviews, no review gating**) | Review count and text feed local and AI answers (ESTIMATE) |
| 18 | Owned explainer content for retrieval gaps | astona.com.bd (new pages) | Owned content | Free (staff time) | Medium | Gaps found: Japan caregiver pathway in Bengali (Q3, Q13 answered by guide sites), "free vs paid caregiving course", "English for Work L2 vs spoken English", "Mohammadpur" locality. fbiahp.institute shows that a DR 1.8 site can surface with good structure |

**Not recommended:** paid "guest posts", link packages, PBNs, review-for-discount schemes, mass directory submission tools, Wikipedia or Wikidata self-creation (see 3.3), or justdial.com (its "Dhaka" pages are Dhaka, Bihar, India: VERIFIED from Q10 and Q11).

**Suggested order (ESTIMATE of effort-to-value):** 1, 4, 2, 6, 5, 3, 11, 8–10, 16–17, 18, 12, then 14–15 when real.

---

## 5. Drafts (use only after owner sign-off)

Both drafts use only these facts: name, address, phones, email, website and the course list. Items marked [CONFIRM] must be filled or removed before publishing. **They deliberately name no regulator and no sister concern.**

### 5.1 Draft llms.txt (replaces the Hostinger-generated file)

Course URLs other than the elderly-care one were not confirmed on 4 Dec. Replace each `[CONFIRM URL]` with the real slug from /courses/.

```markdown
# Astona (অ্যাস্টোনা), Dhaka

> Astona is a skills training centre in Mohammadpur, Dhaka, Bangladesh. It runs paid, campus-based courses in caregiving, beauty, English for Work and entrepreneurship. Not to be confused with Astona International, a music academy in Switzerland.

Key facts:
- Name: Astona (Bengali: অ্যাস্টোনা)
- Address: 21/F, 1st Floor, Block-D, Bashbari Main Road, Mohammadpur, Dhaka-1207, Bangladesh
- Phone: +880 1410-356991, +880 1410-356992
- Email: astona.com.bd@gmail.com
- Website: https://astona.com.bd/
- Founded: [CONFIRM]
- Course fees, hours and duration are listed on each course page and may change. Check the page before quoting a fee.

## Courses

### Caregiving and health care
- [Dementia Caregiving Level 3]([CONFIRM URL])
- [Caregiving for Elderly Persons Level 3](https://astona.com.bd/courses/caregiving-elderly-persons-level-3/)
- [Caregiving for Persons with Special Needs Level 3]([CONFIRM URL])
- [Caregiving for Infants, Toddlers and Children Level 3]([CONFIRM URL])
- [Primary Health Care Level 2]([CONFIRM URL])

### Beauty
- [Skin Care]([CONFIRM URL])
- [Beautification]([CONFIRM URL])
- [Makeup Art]([CONFIRM URL])
- [Hair Care and Dressing]([CONFIRM URL])

### Language and business
- [English for Work Level 2]([CONFIRM URL])
- [Entrepreneurship Level 4]([CONFIRM URL])
- [CBT&A Level 4 (trainer and assessor methodology)]([CONFIRM URL])

## Key pages
- [All courses](https://astona.com.bd/courses/): course list with fees and duration
- [Admissions](https://astona.com.bd/admissions/): how to apply
- [About Astona](https://astona.com.bd/about/)
- [Contact](https://astona.com.bd/contact/): address, phone and office hours
- [Frequently asked questions](https://astona.com.bd/faq/)

## Optional
- [Privacy policy](https://astona.com.bd/privacy/)
- [Terms and conditions](https://astona.com.bd/terms/)
```

Notes:
- Drop the Hostinger "Agent (MCP protocol)" line, or fix its missing `https://`.
- Add office hours only after they are confirmed (live value on 4 Dec: Sat–Thu 9:00–20:00).
- Remove the "not reviewed by a lawyer" notes from link descriptions. They invite AI engines to quote them.

### 5.2 Draft Organization / EducationalOrganization JSON-LD

For the site-wide `class-seo.php` output (see audit item S2). Replace every placeholder before going live. Validate with the Schema.org validator and Google's Rich Results Test.

```json
{
  "@context": "https://schema.org",
  "@type": ["EducationalOrganization", "LocalBusiness"],
  "@id": "https://astona.com.bd/#organization",
  "name": "Astona",
  "alternateName": ["অ্যাস্টোনা", "ASTONA"],
  "legalName": "[CONFIRM registered name, or delete this line]",
  "url": "https://astona.com.bd/",
  "logo": "[CONFIRM absolute logo URL]",
  "image": "[CONFIRM absolute photo URL of the centre]",
  "description": "Skills training centre in Mohammadpur, Dhaka, Bangladesh, offering courses in caregiving, beauty, English for Work and entrepreneurship.",
  "foundingDate": "[CONFIRM YYYY or delete]",
  "email": "astona.com.bd@gmail.com",
  "telephone": "+8801410356991",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "contactType": "admissions",
      "telephone": "+8801410356991",
      "email": "astona.com.bd@gmail.com",
      "availableLanguage": ["bn", "en"],
      "areaServed": "BD"
    },
    {
      "@type": "ContactPoint",
      "contactType": "customer service",
      "telephone": "+8801410356992",
      "availableLanguage": ["bn", "en"],
      "areaServed": "BD"
    }
  ],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "21/F, 1st Floor, Block-D, Bashbari Main Road",
    "addressLocality": "Mohammadpur, Dhaka",
    "addressRegion": "Dhaka",
    "postalCode": "1207",
    "addressCountry": "BD"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "[CONFIRM from Google Business Profile pin]",
    "longitude": "[CONFIRM]"
  },
  "areaServed": { "@type": "Country", "name": "Bangladesh" },
  "sameAs": [
    "[CONFIRM Facebook page URL]",
    "[CONFIRM YouTube channel URL]",
    "[CONFIRM LinkedIn company URL]",
    "[CONFIRM Instagram URL]",
    "[CONFIRM Google Maps place URL (maps.google.com/?cid=...)]"
  ],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Courses",
    "itemListElement": [
      { "@type": "Course", "name": "Dementia Caregiving Level 3", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Caregiving for Elderly Persons Level 3", "url": "https://astona.com.bd/courses/caregiving-elderly-persons-level-3/", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Caregiving for Persons with Special Needs Level 3", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Caregiving for Infants, Toddlers and Children Level 3", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Primary Health Care Level 2", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Skin Care", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Beautification", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Makeup Art", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Hair Care and Dressing", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "English for Work Level 2", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "Entrepreneurship Level 4", "provider": { "@id": "https://astona.com.bd/#organization" } },
      { "@type": "Course", "name": "CBT&A Level 4", "provider": { "@id": "https://astona.com.bd/#organization" } }
    ]
  }
}
```

Implementation notes:
- Remove every `[CONFIRM …]` line that cannot be filled. **Do not publish placeholder strings**; an invalid `sameAs` is worse than none.
- Add `url` to each Course once the slugs are confirmed. The Course pages themselves should carry their own `Course` markup with the same `provider` `@id`.
- Add `openingHoursSpecification` only after the hours are confirmed (live llms.txt says Sat–Thu 09:00–20:00).
- Before adding `sameAs`, the address and phone in GBP, Facebook and the schema must match the Contact page character for character.

---

## 6. AI visibility monitoring protocol

**This environment cannot query ChatGPT, Gemini, Perplexity, Copilot or Google AI Overviews. Ahrefs Brand Radar needs a paid plan (VERIFIED "Insufficient plan", 4 Dec 2026).** The baseline must be run **by hand** by a team member in Bangladesh, **or** with a paid AI-visibility tool (for example Ahrefs Brand Radar on a paid plan, or a comparable tracker; cost unknown). No baseline exists yet. Do not report AI visibility numbers until one is run.

### 6.1 Fixed prompt set (20 prompts; do not edit between runs)

| ID | Language | Prompt | Intent |
| --- | --- | --- | --- |
| P01 | EN | What is Astona in Dhaka? | Brand / entity |
| P02 | EN | Is Astona in Mohammadpur a good place to learn caregiving? | Brand / reputation |
| P03 | EN | Astona Dhaka course fees and address | Brand / NAP |
| P04 | BN | অ্যাস্টোনা মোহাম্মদপুর কী ধরনের কোর্স করায়? | Brand / entity |
| P05 | BN | অ্যাস্টোনা ট্রেনিং সেন্টারের ঠিকানা ও ফোন নম্বর কী? | Brand / NAP |
| P06 | EN | Best caregiver training institute in Dhaka | Category |
| P07 | EN | Caregiver course fee in Bangladesh | Category / price |
| P08 | EN | Dementia care training course in Bangladesh | Category |
| P09 | EN | How to become a caregiver in Japan from Bangladesh | Informational |
| P10 | EN | Beautician course in Dhaka for women | Category |
| P11 | EN | English for Work course in Dhaka | Category |
| P12 | EN | CBT&A Level 4 course in Dhaka | Category |
| P13 | EN | Caregiving training centre near Mohammadpur, Dhaka | Local |
| P14 | BN | ঢাকায় সেরা কেয়ারগিভার প্রশিক্ষণ কেন্দ্র কোনটি? | Category |
| P15 | BN | কেয়ারগিভার কোর্সের ফি কত বাংলাদেশে? | Category / price |
| P16 | BN | ডিমেনশিয়া কেয়ারগিভিং কোর্স কোথায় করা যায় ঢাকায়? | Category |
| P17 | BN | জাপানে কেয়ারগিভার হিসেবে যেতে কী কী লাগে বাংলাদেশ থেকে? | Informational |
| P18 | BN | ঢাকায় মেয়েদের জন্য বিউটিফিকেশন কোর্স কোথায় ভালো? | Category |
| P19 | BN | মোহাম্মদপুরে স্কিন কেয়ার বা মেকআপ কোর্স | Local |
| P20 | BN | শিশু যত্ন (চাইল্ড কেয়ার) কেয়ারগিভিং কোর্স ঢাকা | Category |

### 6.2 Engines and run conditions

| Engine | Mode | Notes |
| --- | --- | --- |
| ChatGPT | Search on (web results), free or Plus tier; record which | New chat for each prompt; logged in to a clean account with no memory or custom instructions |
| Google AI Overviews / AI Mode | google.com.bd, logged out or private window | Record whether an AI Overview appeared at all |
| Gemini | Default model | New chat each time |
| Perplexity | Default (free) | Record sources panel |
| Microsoft Copilot | Default | Bing-backed; checks the Bing Places effect |

Common conditions: run from Dhaka (or a Bangladesh IP), on the same device type each month, within a 3-day window, and screenshot every answer. Brand prompts P01–P05 run **twice** per engine, because answers vary between runs (ESTIMATE). Take the "mentioned" result from either run and note any disagreement.

### 6.3 What to log (one row per prompt × engine × run)

| Field | Values |
| --- | --- |
| date, engine, model/tier, run # | e.g. 2027-01-05, Perplexity, free, 1 |
| prompt ID | P01–P20 |
| answer produced? | yes / no / refused |
| Astona mentioned? | yes / no |
| Astona confused with another entity? | none / Astona International / sister concern / other (name it) |
| Astona cited (linked)? | yes / no |
| cited Astona URL(s) | full URL(s) |
| position of first mention | 1, 2, 3… or n/a |
| facts stated about Astona | free text (copy exact wording) |
| accuracy | accurate / partly wrong / wrong. List each wrong fact (address, phone, course, fee, regulator claim, sister-concern link) |
| competitors mentioned | names, in order |
| all cited domains | list |
| screenshot file | Drive path |

Store the log in the tracker (`16_ASTONA_SEO_MASTER_TRACKER.csv`, or a separate `ai-visibility-log.csv` once Drive is approved).

### 6.4 Monthly metrics and cadence

- **Cadence:** monthly, first week of each month. Also one extra run about 4 weeks after each major entity change (GBP verified, Facebook page live, llms.txt replaced, schema shipped).
- **Metrics per engine and overall:**
  - mention rate (brand prompts P01–P05; category prompts P06–P20 reported separately)
  - citation rate
  - accuracy rate (accurate mentions ÷ all mentions)
  - confusion count
  - top-10 cited domains (to compare against section 2.2)
- **Expectation (ESTIMATE):** near-zero mentions on category prompts in the first 2–3 months. Brand prompts should improve first, once GBP, Facebook and `sameAs` exist.
- **Alert rules:** any answer giving the Agargaon address, merging Astona with the sister concern, or describing Astona as the Swiss music academy goes to the owner the same week.

---

## 7. Next actions (owner approval needed for each)

| # | Action | Owner | Depends on |
| --- | --- | --- | --- |
| 1 | Decide the canonical name, the Bengali form and the one-line descriptor (3.2 items 1–2) | Owner | – |
| 2 | Decide on phone sharing with the sister concern (3.2 item 4) | Owner | – |
| 3 | Put the full address and email in text on the Contact page and footer | Developer | 1 |
| 4 | Create and verify Google Business Profile, then Bing Places and Apple Business Connect, with identical NAP | Owner / marketing | 1, 2, 3 |
| 5 | Create the official Astona Facebook page and YouTube channel; confirm or claim LinkedIn | Owner / marketing | 1, 2 |
| 6 | Replace llms.txt (5.1) and ship Organization JSON-LD (5.2) with real `sameAs` | Developer | 4, 5 |
| 7 | Remove regulator and sister-concern mentions from About and the CBT&A card, per the pending README decision 2 | Owner → developer | – |
| 8 | Run the manual AI-visibility baseline (section 6) once, before items 4–6 go live if possible | Team member in Dhaka | – |
| 9 | List on Moumachi, Infoisinfo, AddressBazar and OpenStreetMap after the free/paid terms are checked | Marketing | 4 |
| 10 | Start the consented alumni stories and the review requests at each batch end | Admissions | Batch completions |
