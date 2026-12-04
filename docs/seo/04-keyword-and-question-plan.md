# 04 · Master Keyword Research Plan, Clusters and Question Bank

**Status: seeds only.** No keyword below has a verified search volume, KD or traffic potential. Ahrefs Keywords Explorer returned "Insufficient plan" on 4 Dec 2026. Seeds come from the documents, the live course pages, and phrases competitors use in live search results (marked *SERP*). Bengali is analysed separately, not as a translation of English.

## 1. Method, once data access exists

1. **Load seeds** (`keyword-seeds.csv`) into Ahrefs Keywords Explorer, country **BD**. In parallel, run Google Keyword Planner (free with a Google Ads account) for Bengali and Banglish, where Ahrefs coverage is weaker.
2. **Expand** each seed with Matching Terms, Related Terms, Search Suggestions, Questions and Also Rank For. Record keyword, volume, KD, traffic potential, parent topic, intent, CPC, SERP owners and trend.
3. **Validate the SERP manually** for every P1 keyword: who ranks, the page type (course page, directory or Facebook), and SERP features (local pack, PAA, AI Overview).
4. **Cluster** by parent topic and SERP overlap (two keywords sharing 3+ top-10 URLs go on one page).
5. **Score** each cluster: relevance × intent × business value × feasibility (DR gap, content we can honestly produce) × conversion potential, then assign P1–P4.
6. **Map** one primary intent to one URL (table §3). Track in Rank Tracker (paid) or in GSC once verified.

Do not drop a keyword for low volume alone. Bangladesh volumes are small and course queries convert well. Do not treat low KD as easy. Treat all Ahrefs figures as estimates.

## 2. Topic clusters (seed level)

| # | Cluster (pillar topic) | Pillar page | Supporting pages | Priority (provisional) | Why |
| --- | --- | --- | --- | --- | --- |
| K1 | Caregiver training in Dhaka (কেয়ারগিভার প্রশিক্ষণ) | **New:** Caregiving courses hub, or `/courses/?category=caregiver` upgraded to a real landing page | 5 caregiving course pages + guides (§4) | **P1** | Documents' lead category; 5 pages; crowded but low-DR field |
| K2 | Dementia care course | Dementia L3 page | Article: what a dementia caregiver does; dementia vs. elderly care | P1 | Specific intent; few dedicated pages (fbiahp, CIHT) |
| K3 | Elderly care / বয়স্ক সেবা | Elderly L3 page | Elderly care at home guide (informational, family audience) | P2 | Family-searcher demand as well as learner demand |
| K4 | Special needs / shadow teacher | Special Needs L3 page | How to become a shadow teacher in Bangladesh | P2 | Docs flag niche, high value. Mind ad-policy limits on targeting people by condition |
| K5 | Child care / চাইল্ড কেয়ার / day-care worker | Infants, Toddlers & Children L3 | Day-care job skills guide | P2 | |
| K6 | Primary health care / patient care assistant | PHC L2 page | Vital signs and first-aid explainer (no clinical overclaim, never "nursing") | P1 | Docs: health ladder converts best |
| K7 | Skin care / beautician course (স্কিন কেয়ার কোর্স, বিউটিশিয়ান কোর্স) | Skin Care L2&3 | Skin therapist vs. beautician guide | **P1 if beauty is in scope** (decision 3) | Docs' lead category; Facebook-dominated SERP |
| K8 | Makeup artist / bridal makeup course | Makeup Art L2&3 | – | P3 pending scope | Docs call standalone bridal makeup weak |
| K9 | Parlour / beautification course (পার্লার কোর্স) | Beautification L2&3 | – | P3 pending scope | Rule on parlour promotion |
| K10 | Hair dressing course | Hair Care L2&3 | – | P3 pending scope | |
| K11 | English for work / spoken English for job | English for Work L2 | Interview English guide | P2 | SERP is Facebook RPL posts at ৳3,000. Astona's 360-hour course is a different product; content must make that difference clear |
| K12 | Trainer and assessor course (CBT&A L4) | CBT&A L4 | – | P2 (blocked: page has no facts, and wording must avoid naming NSDA per rule) | Exact-match pages exist; professional audience |
| K13 | Entrepreneurship course Dhaka | Entrepreneurship L4 | – | P3 | Not in the documents at all |
| K14 | Local / brand: skill training centre Mohammadpur | Home + Contact + GBP | – | **P1** | Cheapest wins; supports every course |
| K15 | Free / government training (ফ্রি প্রশিক্ষণ) | – | – | **Hold** | Only if a free course exists (decision 1). Otherwise targeting it misleads |
| K16 | Japan caregiver / overseas | – | – | **Hold** | No page exists; legal limits on overseas-job copy (Targeting Spec §6) |

## 3. Keyword-to-URL map (prevents cannibalisation)

The five caregiving pages are close in topic. Each gets one distinct primary intent, and generic "caregiver course" queries go only to the hub (K1), never to a single course.

| URL | Primary seed (EN) | Primary seed (BN) | Banglish seed | Must NOT target |
| --- | --- | --- | --- | --- |
| Caregiving hub (new) | caregiver course dhaka | কেয়ারগিভার কোর্স ঢাকা | caregiver course dhaka koto taka | specific course names |
| Dementia L3 | dementia caregiver course | ডিমেনশিয়া কেয়ারগিভার কোর্স | dementia care course bd | "caregiver course" generic |
| Elderly L3 | elderly care training dhaka | বয়স্ক ব্যক্তির সেবা প্রশিক্ষণ | elderly care course dhaka | dementia |
| Special Needs L3 | special needs caregiver course | বিশেষ চাহিদাসম্পন্ন শিশুর কেয়ারগিভার কোর্স | shadow teacher training bd | autism therapy (clinical) |
| Infants/Children L3 | child care course bangladesh | শিশু যত্ন প্রশিক্ষণ কোর্স | baby care course dhaka | – |
| PHC L2 | primary health care course dhaka | প্রাইমারি হেলথ কেয়ার কোর্স | patient care course dhaka | nursing, diploma in nursing |
| English for Work L2 | english for work course dhaka | চাকরির জন্য ইংরেজি কোর্স | spoken english course mohammadpur | IELTS |
| CBT&A L4 | cbt&a level 4 course dhaka | ট্রেইনার ও অ্যাসেসর কোর্স | cbta course dhaka | – |
| Entrepreneurship L4 | entrepreneurship course dhaka | উদ্যোক্তা উন্নয়ন কোর্স | – | – |
| Skin Care L2&3 | skin care course dhaka | স্কিন কেয়ার কোর্স ঢাকা | skin care course mohammadpur | facial service, parlour price |
| Makeup Art L2&3 | makeup artist course dhaka | মেকআপ আর্টিস্ট কোর্স | bridal makeup course dhaka | makeup price |
| Beautification L2&3 | beautician course dhaka | বিউটিশিয়ান কোর্স | parlour course dhaka | parlour services |
| Hair Care L2&3 | hair dressing course dhaka | হেয়ার ড্রেসিং কোর্স | – | haircut price |
| Home | skill training centre mohammadpur | মোহাম্মদপুরে কারিগরি প্রশিক্ষণ কেন্দ্র | astona mohammadpur | course-level terms |

Negative / out-of-scope terms (from the documents, extended): nursing, BSc nursing, diploma in nursing, MBBS, medical college admission, job circular, visa agent, pdf, udemy, "makeup price", "parlour price", "salon near me".

## 4. Supporting content ideas (one article per *group* of questions, not per question)

| Working title (BN-first) | Cluster | Intent | Feeds course |
| --- | --- | --- | --- |
| কেয়ারগিভার কোর্স: লেভেল ২ আর লেভেল ৩-এর পার্থক্য কী, কোনটা আপনার জন্য | K1 | Compare | all caregiving |
| ডিমেনশিয়া কেয়ারগিভার কী করেন: দায়িত্ব, দক্ষতা ও প্রশিক্ষণ | K2 | Informational | Dementia |
| বাসায় বয়স্ক মানুষের যত্ন: পরিবারের জন্য ১০টি জরুরি দক্ষতা | K3 | Informational (family) | Elderly |
| শ্যাডো টিচার কীভাবে হবেন | K4 | How-to | Special Needs |
| স্কিন থেরাপিস্ট বনাম বিউটিশিয়ান: কাজ, প্রশিক্ষণ ও সময় | K7 | Compare | Skin Care (if in scope) |
| ফুলটাইম না পার্টটাইম: কাজ বা পড়াশোনার পাশাপাশি কোর্স করবেন কীভাবে | K14 | Decision | all |
| চাকরির ইন্টারভিউতে যে ইংরেজি লাগে | K11 | How-to | English for Work |

Rules: original, written or reviewed by a named instructor (E-E-A-T), no invented salaries or placement figures, internal link to exactly one course page as the primary CTA. The blog module already has SEO title and meta description fields (`includes/blog/class-blog.php`).

## 5. Draft titles and meta descriptions (verified facts only; fees deliberately omitted)

| Page | Title (≤ 60 chars where possible) | Meta description (Bengali, ≤ 155 chars) |
| --- | --- | --- |
| Home | Astona: কেয়ারগিভিং, স্বাস্থ্যসেবা ও স্কিল ট্রেনিং, মোহাম্মদপুর | মোহাম্মদপুর, ঢাকায় কেয়ারগিভিং, প্রাইমারি হেলথ কেয়ার, ইংলিশ ফর ওয়ার্ক ও উদ্যোক্তা কোর্স। ৭০% ব্যবহারিক ক্লাস, ফুলটাইম ও পার্টটাইম ব্যাচ। |
| Dementia L3 | ডিমেনশিয়া কেয়ারগিভিং কোর্স লেভেল ৩, ঢাকা – Astona | ৩৬০ ঘণ্টার ডিমেনশিয়া কেয়ারগিভিং কোর্স: ফুলটাইমে ৩ মাস, পার্টটাইমে ৬ মাস। ভর্তির যোগ্যতা দশম শ্রেণি পাস। মোহাম্মদপুর, ঢাকা। |
| Elderly L3 | বয়স্ক সেবা (এল্ডারলি কেয়ার) কোর্স লেভেল ৩, ঢাকা – Astona | ৪৮০ ঘণ্টার কোর্স, যার মধ্যে বাস্তব অ্যাটাচমেন্ট রয়েছে। ফুলটাইমে ৪ মাস। দশম শ্রেণি পাস হলে ভর্তি। মোহাম্মদপুর, ঢাকা। |
| Special Needs L3 | বিশেষ চাহিদাসম্পন্নদের কেয়ারগিভিং কোর্স লেভেল ৩ – Astona | ৩৬৫ ঘণ্টা, ফুলটাইমে ৩ মাস বা পার্টটাইমে ৬ মাস। দশম শ্রেণি পাস হলে ভর্তি। সম্মান ও সহমর্মিতার সঙ্গে যত্ন নেওয়ার ব্যবহারিক প্রশিক্ষণ। |
| Infants/Children L3 | শিশু যত্ন (চাইল্ড কেয়ার) কোর্স লেভেল ৩, ঢাকা – Astona | ৩৭৫ ঘণ্টায় শিশুর যত্ন, পুষ্টি, নিরাপত্তা ও বিকাশের ব্যবহারিক প্রশিক্ষণ। ফুলটাইমে ৩ মাস। মোহাম্মদপুর, ঢাকা। |
| PHC L2 | প্রাইমারি হেলথ কেয়ার কোর্স লেভেল ২, ঢাকা – Astona | ভাইটাল সাইন, প্রাথমিক চিকিৎসা ও কমিউনিটি স্বাস্থ্য শেখার ৩৬০ ঘণ্টার কোর্স। দশম শ্রেণি পাস (বিজ্ঞান হলে ভালো)। |
| English for Work L2 | English for Work Level 2: চাকরির ইংরেজি কোর্স, ঢাকা – Astona | ইন্টারভিউ, অফিস ও গ্রাহকসেবার ইংরেজি, ৩৬০ ঘণ্টায়। অষ্টম শ্রেণি পাস ও প্রাথমিক ইংরেজি জানলেই ভর্তি। মোহাম্মদপুর, ঢাকা। |
| Skin Care L2&3 | স্কিন কেয়ার কোর্স লেভেল ২ ও ৩, ঢাকা – Astona | ত্বক চেনা থেকে ফেসিয়াল ও অ্যাস্থেটিক যন্ত্রের ব্যবহার পর্যন্ত, লেভেল ২ (৩৬০ ঘণ্টা) ও লেভেল ৩ (২৭০ ঘণ্টা)। অষ্টম শ্রেণি পাস হলে ভর্তি। |
| CBT&A L4 | [CONFIRM after facts supplied] | [CONFIRM] |

Before publishing, a Bengali editor should check every line, and each one must match the visible page.

## 6. Question bank (AnswerMyQuest unavailable; sources: documents, live course FAQs, competitor SERP phrasing)

Grouped by user decision. Each group becomes **one FAQ block or one article**, not one page per question. Answers about fee, certificate, instructors or jobs wait for owner facts.

| Group | Example questions (BN / EN) | Audience | Format | Page | Answerable now? |
| --- | --- | --- | --- | --- | --- |
| Eligibility | কেয়ারগিভিং কোর্সে ভর্তির যোগ্যতা কী? · Can I join after Class 8? · বয়সসীমা আছে কি? | Learner | Course FAQ | Each course | Partly (class level yes; age limit [CONFIRM]) |
| Duration / schedule | কোর্সটি কত দিনের? · Is there a part-time batch? · ক্লাস কখন হয়? | Learner, guardian | Course FAQ | Each course | Partly (months yes; class times [CONFIRM]) |
| Cost | কোর্স ফি কত? · কিস্তিতে দেওয়া যায়? · Is the 40% off permanent? | Learner, guardian | Course FAQ + fee explainer | Each course | **No**, decision 1 |
| Certificate | সার্টিফিকেট কে দেয়? · Is it valid abroad? | Learner, guardian | Course FAQ | Each course | **No**, decision 2 |
| Outcomes | কোর্স শেষে কোথায় কাজ করা যায়? · Will I get a job? | Learner | Course section | Each course | Workplaces yes (listed on pages); no guarantees, ever |
| Choosing | ডিমেনশিয়া না এল্ডারলি কেয়ার, কোনটা করব? · Level 2 vs Level 3? | Learner | Article | Hub | Yes |
| Safety / family | মেয়েদের জন্য নিরাপদ? · নারী প্রশিক্ষক আছেন? | Guardian | FAQ page | FAQ | **No**, needs facts |
| Logistics | কোথায় অবস্থিত? · অফিস কখন খোলা? · কীভাবে আবেদন করব? | All | FAQ page + Contact | FAQ, Contact | Yes (address, hours, phone) |
| Practical | ব্যবহারিক ক্লাস কতটা? · ল্যাব আছে? | Learner | Course section | Each course | 70% practical stated; lab details [CONFIRM] |
| Online | অনলাইনে করা যায়? | Learner | FAQ | FAQ | **No**: live FAQ (seed) says yes, course pages say campus |

For the full AEO answer blocks and the monthly AI-visibility protocol, see the 2 Dec AEO/GEO Work Pack. Those drafts remain valid and are not repeated here.
