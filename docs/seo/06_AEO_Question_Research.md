# 07 · AEO Question Research: Question Bank, Snippet Opportunities and Draft FAQ Blocks

**Status:** research draft, 4 Dec 2026. Nothing here is published. Every Astona fact outside the verified list below is marked **[CONFIRM]**. No search-volume data exists for these questions (see 04 §1: Ahrefs Keywords Explorer returned "Insufficient plan"). Priority is therefore judged on evidence of real asking, commercial fit and how safely Astona can answer, not on volume.

---

## 1. Method and sources

### 1.1 What was done

1. **Seed list.** Seeds came from 04_Keyword_Clusters_and_Question_Plan.md and the brief: four course families (caregiving and health, beauty, English for Work, entrepreneurship and CBT&A) plus cross-cutting themes (fees, certificate validity, jobs abroad, Japan caregiver route, timing and safety for women, part-time, eligibility).
2. **Search.** 27 queries and extractions in Bengali, English and Banglish, run through Tavily (search and extract) and Exa (web search). Queries targeted Facebook posts and their comment threads, Quora, forum and group posts, competitor course and FAQ pages, news (Prothom Alo, Financial Express, BBC Bangla) and "People also ask"-style phrasing (questions such as "Can I…", "কত টাকা…", "কি কি লাগবে").
3. **Harvest.** Real questions were collected word for word where they existed (Facebook comments, published FAQ blocks, Quora titles). Where a competitor page answered a topic without phrasing it as a question, the question was written in the audience's language and marked **T** (topic evidence) rather than **Q** (question asked verbatim).
4. **Classify.** Each question has a language, course family, intent and target URL. Where Astona cannot answer honestly (visa outcomes, home-care service prices), the target is a trust article or "out of scope".
5. **Prioritise.** The top 20 got draft answers. Priority = evidence of real asking × fit with an Astona course × whether we can answer from verified facts × conversion closeness.

### 1.2 Access gaps (read before trusting coverage)

| Gap | Effect | Workaround used |
| --- | --- | --- |
| **AnswerMyQuest (answermyquest.com) unreachable.** The session proxy blocks it, and an Exa fetch also failed. Per the brief it was not retried. | No AnswerMyQuest question clusters, so there is no autocomplete-derived question tree. | Tavily and Exa searches with question phrasing; Facebook comment threads as a proxy for real Bengali and Banglish questions. |
| google.com blocked for direct fetch | No live People-also-ask boxes, autocomplete or AI Overview capture. Questions in §3 are PAA-*style*, not observed PAA. | Question-shaped queries; competitor FAQ blocks. Re-check §3 in a real browser on a Bangladeshi mobile connection. |
| astona.com.bd blocked for direct fetch | Could not check what the live site already answers. | Two Astona course pages appeared in the Tavily index (S39). Their fee and duration text was **not** used in answers (see §6). |
| archive.org blocked | No history of competitor FAQ pages. | None. |
| No keyword volumes (Ahrefs plan) | Cannot rank questions by demand. | Evidence-of-asking weighting (above). |
| Facebook groups are mostly private or login-walled | Only public posts and comments indexed by Tavily were seen. | Taken as directional, not representative. |

### 1.3 Source key (used in the question bank)

| Key | URL | Type |
| --- | --- | --- |
| S1 | https://cib.edu.bd/caregiver-training | Competitor course page (Mohammadpur) |
| S2 | https://skilland.org/department/nuclear-magnetic | Competitor fee table |
| S3 | https://en.prothomalo.com/youth/education/9wroe409l8 | News: free caregiving course, eligibility, documents |
| S4 | https://bracjpgsph.org/caregiving-course.admission | Competitor admission page |
| S5 | https://bracjpgsph.org/training/caregiving-course | Competitor course page |
| S6 | https://gurukul.edu.bd/কেয়ারগিভার-কোর্স (encoded: https://gurukul.edu.bd/%E0%A6%95%E0%A7%87%E0%A6%AF%E0%A6%BC%E0%A6%BE%E0%A6%B0%E0%A6%97%E0%A6%BF%E0%A6%AD%E0%A6%BE%E0%A6%B0-%E0%A6%95%E0%A7%8B%E0%A6%B0%E0%A7%8D%E0%A6%B8) | Competitor Bengali course page with Q-style headings |
| S7 | https://www.facebook.com/pharmacistmanikpcb/videos/753165000799953 | Facebook video, comment thread (free caregiver course 2025) |
| S8 | https://www.facebook.com/bti16101/posts/1214444980697676 | Facebook post, long comment thread of applicant questions (skills training, Rangpur) |
| S9 | https://www.facebook.com/groups/3088183081209036/posts/24136370579296980 | Facebook group post on Japan SSW caregiver jobs, comment thread |
| S10 | https://inochieducation.com/guides/caregiver-jobs-in-japan-for-bangladeshis | Japan caregiver guide with FAQ (updated 29 Oct 2026) |
| S11 | https://jobkhujo.com.bd/blog/caregiver-jobs-japan-foreigners | Japan caregiver guide (BD) |
| S12 | https://www.bt.institute/japan/care | Japan care training page (BD) |
| S13 | https://priyojoninstitute.com/archives/1113 | Competitor blog with Bengali FAQ |
| S14 | https://priyojoninstitute.com/archives/1096 | Competitor blog: women caregiver careers |
| S15 | https://shebaru.com/কেয়ার-গিভার/ | Bengali blog on caregiver course and jobs abroad |
| S16 | https://skillfour.com/bidesh-chakri-protarona-chenar-upay | Bengali FAQ on overseas-job fraud |
| S17 | https://www.quora.com/I-have-a-caregiving-diploma-but-I-want-to-work-abroad-How-do-I-apply-for-jobs | Quora question |
| S18 | https://www.quora.com/How-do-I-get-a-caregiver-job-overseas | Quora question |
| S19 | https://www.paylab.com/bd/salaryinfo/medicine-social-care/caregiver?lang=en | Salary survey (BD) |
| S20 | https://www.nursinghomecarebd.com/best-caregiver-service-in-bangladesh | Home-care service FAQ (family-side demand) |
| S21 | https://thefinancialexpress.com.bd/article/the-least-explored-world-of-employment | News feature on caregiving careers |
| S22 | https://dmrsti.edu.bd/cbta-level-4-in-bangladesh | Competitor CBT&A guide with FAQ |
| S23 | https://wcimt.edu.bd/en/cbta-methodology | Competitor CBT&A page (eligibility) |
| S24 | https://www.trustednursingcarebd.com/s/training/cbt-a-methodology-trainer-assessor-level-4-nsda | Competitor CBT&A page |
| S25 | https://www.facebook.com/bti.gov.bd/videos/3631847140415167 | BSCIC Training Institute: women's business management course |
| S26 | https://nid.edu.bd/academics/diploma-program/fashion-makeup-training-courses | Competitor makeup course (Dhaka) |
| S27 | https://persona.com.bd/team/persona-academy | Competitor beauty academy |
| S28 | https://www.hcubebd.com/course-details/1 | Competitor hairdressing course (Dhaka) |
| S29 | https://www.facebook.com/100089458983784/posts/1151465827845373 | Facebook post: 10-day beautification course |
| S30 | https://terratern.com/blog/beautician-job-vacancy-in-dubai | Beautician jobs in Dubai |
| S31 | https://womencareeroptions.com/en/benefits-of-working-as-beautician-in-dubai | Beautician-in-Dubai FAQ |
| S32 | https://englishlanguagestudies.com/spoken-english-course-for-job-interviews | Interview-English FAQ |
| S33 | https://liakats.com/spoken-english-course-in-bangladesh | Competitor spoken-English page (Dhaka) |
| S34 | https://www.bbc.com/bengali/news-46456289 | BBC Bangla: day care and untrained staff |
| S35 | https://bn.health.ny.gov/diseases/conditions/dementia/caring_for.htm | Bengali dementia-care information |
| S36 | https://www.shajgoj.com/exercise-to-prevent-dementia | Bengali dementia-symptoms article |
| S37 | https://educateable.in/2026/07/14/is-there-really-a-requirement-to-become-a-shadow-teacher-heres-what-you-need-to-know | Shadow-teacher requirements |
| S38 | https://www.hrtdmi.com | Competitor (caregiving course fee list) |
| S39 | https://astona.com.bd/courses/caregiving-persons-with-special-needs-level-3 and https://astona.com.bd/courses/skin-care-level-2-3 | Astona pages **as indexed by Tavily** (not fetched directly) |
| S40 | https://thebesthomecareservice.com | Home-care service FAQ (family-side) |
| S41 | https://www.facebook.com/songjogcaregiver/videos/4175196872623815 | Facebook video: "কেয়ারগিভার কীভাবে হবেন?" |
| S42 | https://bideshichakri.com/skills-and-qualifications-required-for-a-caregiver-job | Bengali caregiver-qualifications article |
| S43 | https://caregiveracademia.com/faq | Caregiver institute FAQ (Nepal), used as a format benchmark |
| S44 | https://bn.y-axis.com/blog/top-countries-offering-caregiver-jobs-with-visa-sponsorship | Bengali question-title article |
| S45 | https://www.itvbd.com/national/260967 | News: Japan caregiver training (2026) |
| S46 | https://www.facebook.com/myfrontlineinstitute/posts/122189565308785204 | Competitor CBT&A post (online batch) |
| S47 | https://www.edurip.com/career/guide/Work-Visa-Guide-2026-Bangladesh-\|-বিদেশে-কাজ-করার-সম্পূর্ণ-গাইড | Bengali work-visa guide |
| S48 | https://gpmi.net.in/patient-care-assistant | Patient care assistant explainer (India) |
| S49 | https://www.youtube.com/watch?v=Icdvhfyazus | YouTube: self-introduction for job interviews (EN to BN) |
| S50 | https://www.youtube.com/watch?v=udT10iI2_n0 | YouTube: hair cutting course in Dhaka with fees |
| S51 | https://www.facebook.com/100089219588151/posts/408059338844716 | Facebook post: caregiver job visa abroad |
| S52 | https://ccvte.org/blog/makeup-artist-course-fees-eligibility-duration-career-scope | Makeup course FAQ (India) |
| INT | docs/seo/04_Keyword_Clusters_and_Question_Plan.md | Internal seed (no external evidence) |

---

## 2. Question bank (85 questions)

**Columns.** *Lang*: BN = Bengali script, EN = English, Banglish = Bengali in Latin script. *Family*: CG = caregiving and health (including PHC), BT = beauty, EN = English for Work, ENT = Entrepreneurship and CBT&A, X = cross-cutting. *Ev*: **Q** = asked verbatim at the source; **T** = topic covered at the source, question phrased by us. Target slugs follow 04 §3 and keyword-seeds.csv.

| # | Question (original language) | English gloss | Lang | Family | Intent | Evidence | Target Astona URL |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | কেয়ারগিভার কোর্স করলে কি বিদেশে যাওয়া যায়? | Can I go abroad after a caregiver course? | BN | CG | info / trust | T: S51, S15 | /faq/ + new article |
| 2 | কত দিনের কোর্স করলে বিদেশে যাওয়া যাবে? | How long a course do I need to go abroad? | BN | CG | info | Q: S13 | new article |
| 3 | কোর্স না করে কি কেয়ারগিভার হওয়া যায়? | Can I become a caregiver without a course? | BN | CG | info | Q: S13 | caregiving hub (new) |
| 4 | জাপানে যেতে হলে কি জাপানি ভাষা শিখতে হবে? | Do I need to learn Japanese to go to Japan? | BN | CG | info | Q: S13; S10 | new article (Japan route) |
| 5 | Bangladesh a ki caregiver skill test ache? | Is the caregiver skills test held in Bangladesh? | Banglish | CG | info | Q: S9 | new article (Japan route) |
| 6 | Skill test lagbe naki N4 diyei interview dewa jabe? | Do I need the skills test, or is N4 enough for an interview? | Banglish | CG | info | Q: S9 | new article (Japan route) |
| 7 | Interview er pore Japan jete koto mash lage? | How many months after the interview until I go to Japan? | Banglish | CG | info | Q: S9 | new article (Japan route) |
| 8 | Koto taka niben? (Japan caregiver job) | How much money will you take? | Banglish | X | trust | Q: S9 | new article (fraud) |
| 9 | Can I get a caregiver visa for Japan from Bangladesh without Japanese? | (same) | EN | CG | info | Q: S10 | new article (Japan route) |
| 10 | Can a male candidate become a caregiver in Japan? | (same) | EN | CG | info | Q: S10 | new article (Japan route) |
| 11 | Can I bring my family on a caregiver visa? | (same) | EN | CG | info | Q: S10 | new article (Japan route) |
| 12 | What happens after 5 years on SSW Nursing Care? | (same) | EN | CG | info | Q: S10 | new article (Japan route) |
| 13 | How do I avoid caregiver visa brokers? | (same) | EN | X | trust | Q: S10 | new article (fraud) |
| 14 | এজেন্সির লাইসেন্স কোথায় দেখব? | Where can I check a recruiting agency's licence? | BN | X | trust | Q: S16 | new article (fraud) |
| 15 | ফ্রি ভিসা কি বৈধ? | Is a "free visa" legal? | BN | X | trust | Q: S16 | new article (fraud) |
| 16 | I have a caregiving diploma, but I want to work abroad. How do I apply for jobs? | (same) | EN | CG | info | Q: S17 | new article |
| 17 | How do I get a caregiver job overseas? | (same) | EN | CG | info | Q: S18 | new article |
| 18 | কোন দেশগুলোতে ভিসা স্পনসরশিপ সহ কেয়ারগিভারের চাকরি পাওয়া যায়? | Which countries offer caregiver jobs with visa sponsorship? | BN | CG | info | Q: S44 | new article |
| 19 | কেয়ারগিভার কোর্সে ভর্তির যোগ্যতা কী? | What are the entry requirements for a caregiver course? | BN | CG | info | Q: S6 | /admissions/ + each course page |
| 20 | JSC সার্টিফিকেট দিয়ে কি কেয়ারগিভার কোর্স করা যাবে? | Can I do a caregiver course with a JSC (Class 8) certificate? | BN | CG | info | Q: S7 | /admissions/ |
| 21 | কেয়ারগিভার কোর্সের মেয়াদ, সময়, ফি কত? | Caregiver course duration, timing and fee? | BN | CG | commercial | Q: S6 | caregiving hub (new) |
| 22 | Caregiver course koto taka? | How much is the caregiver course? | Banglish | CG | commercial | Q: S9 ("Koto taka niben"); T: S1, S2, S4 | /faq/ + course pages |
| 23 | Abedon korte ki ki lagbe? | What do I need to apply? | Banglish | X | commercial | Q: S8 | /admissions/ |
| 24 | কি কি কাগজ লাগবে? | Which documents are needed? | BN | X | commercial | Q: S8; T: S3 | /admissions/ |
| 25 | কোনো টাকা আগে দেওয়া লাগবে? | Do I need to pay anything in advance? | BN | X | trust | Q: S8 | /admissions/ |
| 26 | Sobai ki abedon korte parbe? | Can anyone apply? | Banglish | X | info | Q: S8 | /admissions/ |
| 27 | কত দিনের কোর্স এটা? / কয় মাস? | How long is this course? How many months? | BN | X | info | Q: S8 | each course page |
| 28 | What is the age limit for caregiver courses? | (same) | EN | CG | info | T: S3, S4 | /admissions/ |
| 29 | সরকারিভাবে ফ্রি কেয়ারগিভার কোর্স কোথায় হয়? | Where is the free government caregiver course? | BN | CG | compare | Q: S7 (title) | /faq/ (honest answer; see 04 K15 hold) |
| 30 | কোর্সে কি ভাতা পাওয়া যায়? থাকা-খাওয়া আছে? | Is there an allowance, food or accommodation? | BN | CG | compare | Q: S7 (title) | /faq/ |
| 31 | মেয়েদের জন্য কি হোস্টেল আছে? | Is there a hostel for female students? | BN | X | trust | T: S14 | /faq/ |
| 32 | অনলাইনে কি কেয়ারগিভার কোর্স করা যায়? | Can I do the caregiver course online? | BN | CG | compare | T: S14, S1 | /faq/ |
| 33 | পড়াশোনা বা চাকরির পাশাপাশি কি কোর্স করা যায়? | Can I take the course alongside study or a job (part-time)? | BN | X | info | T: S1, S15 | /faq/ + new article (FT vs PT) |
| 34 | How many days a week and hours a day are classes? | (same) | EN | X | info | T: S1 | each course page |
| 35 | Is an installment payment plan available? | (same) | EN | X | commercial | Q: S43 | /admissions/ |
| 36 | What is a caregiver's salary in Bangladesh? | (same) | EN | CG | info | Q: S19 (FAQ) | new article (careers) |
| 37 | কেয়ারগিভার কোর্স করে কত টাকা আয় করা যায়? | How much can I earn after a caregiver course? | BN | CG | info | Q: S13 (title) | new article (careers) |
| 38 | মহিলাদের জন্য কেয়ারগিভার পেশা কেমন? | Is caregiving a good career for women? | BN | CG | info | T: S14, S21 | caregiving hub (new) |
| 39 | কেয়ারগিভারের কাজ কী? | What does a caregiver do? | BN | CG | info | Q: S6 | caregiving hub (new) |
| 40 | কেয়ারগিভার কীভাবে হবেন? | How do I become a caregiver? | BN | CG | info | Q: S41 | caregiving hub (new) |
| 41 | What is the difference between caregiving Level 2 and Level 3? | (same) | EN | CG | compare | T: S41, S1 | new article (04 §4) |
| 42 | ডিমেনশিয়া কোর্স করব নাকি এল্ডারলি কেয়ার? | Dementia course or elderly care course? | BN | CG | compare | T: S1, S2 | /courses/dementia-caregiving-level-3/ |
| 43 | ডিমেনশিয়া রোগীর যত্ন কিভাবে নিতে হয়? | How do you care for a person with dementia? | BN | CG | info | T: S35 | new article (family) |
| 44 | ডিমেনশিয়া রোগের লক্ষণগুলো কী কী? | What are the symptoms of dementia? | BN | CG | info | Q: S36 (heading) | new article (family) |
| 45 | What will I learn in a dementia caregiving course? | (same) | EN | CG | info | T: S5 | /courses/dementia-caregiving-level-3/ |
| 46 | বাসায় বয়স্ক মানুষের যত্নে কী কী দক্ষতা লাগে? | What skills does home care for an elderly person need? | BN | CG | info | T: S20 | /courses/caregiving-elderly-persons-level-3/ + new article |
| 47 | Home caregiver Dhaka koto taka? (to hire one) | How much does it cost to hire a home caregiver in Dhaka? | Banglish | CG | commercial (service) | T: S20, S40 | **Out of scope**: training only. Use as negative keyword. |
| 48 | How do I become a shadow teacher? | (same) | EN | CG | info | T: S37 | /courses/caregiving-persons-with-special-needs-level-3/ + new article |
| 49 | Is a degree required to become a shadow teacher? | (same) | EN | CG | info | Q: S37 (title) | new article |
| 50 | বিশেষ চাহিদাসম্পন্ন মানুষের কেয়ারগিভার কোর্সে কী শেখায়? | What does the special-needs caregiving course teach? | BN | CG | info | T: S39, S5 | /courses/caregiving-persons-with-special-needs-level-3/ |
| 51 | ডে কেয়ারে কাজ করতে কি প্রশিক্ষণ লাগে? | Do you need training to work in a day care? | BN | CG | info | T: S34 | /courses/caregiving-infants-toddlers-children-level-3/ |
| 52 | Child care course korle kothay job kora jay? | Where can I work after a child care course? | Banglish | CG | info | T: S14 | /courses/caregiving-infants-toddlers-children-level-3/ |
| 53 | প্রাইমারি হেলথ কেয়ার কোর্স কী? এটা কি নার্সিং? | What is the primary health care course? Is it nursing? | BN | CG | compare | T: S5, S48 | /courses/primary-health-care-level-2/ |
| 54 | What does a patient care assistant do? | (same) | EN | CG | info | T: S48 | /courses/primary-health-care-level-2/ |
| 55 | PHC course e ki BP mapa, first aid shekhano hoy? | Does the PHC course teach blood pressure and first aid? | Banglish | CG | info | T: S5 | /courses/primary-health-care-level-2/ |
| 56 | Which spoken English course is best for job interviews? | (same) | EN | EN | compare | Q: S32 | /courses/english-for-work-level-2/ |
| 57 | Can I learn spoken English for interviews online? | (same) | EN | EN | compare | Q: S32 | /courses/english-for-work-level-2/ |
| 58 | ইন্টারভিউতে ইংরেজিতে নিজের পরিচয় কীভাবে দেব? | How do I introduce myself in English at an interview? | BN | EN | info | T: S49 | new article (04 §4) |
| 59 | English for Work ki IELTS er moto? | Is English for Work like IELTS? | Banglish | EN | compare | T: S33 | /courses/english-for-work-level-2/ |
| 60 | বিদেশে চাকরির জন্য কতটুকু ইংরেজি লাগে? | How much English do I need for a job abroad? | BN | EN | info | T: S47 | new article |
| 61 | CBT&A Level 4 কারা করতে পারে? | Who can take CBT&A Level 4? | BN | ENT | info | T: S22, S23 | /courses/cbta-level-4/ |
| 62 | Is CBT&A Level 4 only for assessors? | (same) | EN | ENT | info | Q: S22 | /courses/cbta-level-4/ |
| 63 | CBT&A করলে কি ট্রেইনার হিসেবে চাকরি নিশ্চিত? | Does CBT&A guarantee a trainer job? | BN | ENT | trust | T: S22 | /courses/cbta-level-4/ |
| 64 | Do I need work experience for CBT&A? | (same) | EN | ENT | info | T: S23 | /courses/cbta-level-4/ |
| 65 | CBT&A online class hoy? Evening batch ache? | Is there an online or evening CBT&A class? | Banglish | ENT | compare | T: S46 | /courses/cbta-level-4/ |
| 66 | নারী উদ্যোক্তা হতে কী প্রশিক্ষণ লাগে? | What training do I need to become a woman entrepreneur? | BN | ENT | info | T: S25 | /courses/entrepreneurship-level-4/ |
| 67 | ব্যবসা শুরু করতে ট্রেড লাইসেন্স কীভাবে করব? | How do I get a trade licence to start a business? | BN | ENT | info | T: S25 | new article |
| 68 | উদ্যোক্তা প্রশিক্ষণ শেষে কি ঋণ পাওয়া যায়? | Can I get a loan after entrepreneurship training? | BN | ENT | info | T: S25 | /courses/entrepreneurship-level-4/ (FAQ) |
| 69 | বিউটিফিকেশন কোর্স করে কি নিজের পার্লার খোলা যায়? | Can I open my own parlour after the beautification course? | BN | BT | info | T: S39 | /courses/beautification-level-2-3/ |
| 70 | বিউটিশিয়ান কোর্স করতে কত টাকা লাগে, কত দিনের কোর্স? | How much does a beautician course cost and how long is it? | BN | BT | commercial | T: S29 | /courses/beautification-level-2-3/ |
| 71 | How long is a makeup artist course? | (same) | EN | BT | info | Q: S52; T: S26 | /courses/makeup-art-level-2-3/ |
| 72 | Is a certificate required to work as a beautician in Dubai? | (same) | EN | BT | info | Q: S31 | new article (beauty careers) |
| 73 | What is a beautician's salary in Dubai? | (same) | EN | BT | info | T: S30 | new article (beauty careers) |
| 74 | মেকআপ কোর্সে কি ব্রাইডাল মেকআপ শেখায়? | Does the makeup course teach bridal makeup? | BN | BT | info | T: S26, S27 | /courses/makeup-art-level-2-3/ |
| 75 | স্কিন কেয়ার কোর্সে কী শেখায়? | What does the skin care course teach? | BN | BT | info | T: S39 | /courses/skin-care-level-2-3/ |
| 76 | হেয়ার কাটিং কোর্স কত দিনের? | How long is a hair cutting course? | BN | BT | info | T: S28 | /courses/hair-care-and-dressing-level-2-3/ |
| 77 | Hair cutting course fee Dhaka? | (same) | EN | BT | commercial | T: S50 | /courses/hair-care-and-dressing-level-2-3/ |
| 78 | Skin care course korle ki bidesh e job ache? | Are there jobs abroad after a skin care course? | Banglish | BT | trust | T: S39, S30 | /courses/skin-care-level-2-3/ (FAQ) |
| 79 | মোহাম্মদপুরে কারিগরি প্রশিক্ষণ কেন্দ্র কোথায়? | Where is a skills training centre in Mohammadpur? | BN | X | local | INT | /contact/ + home |
| 80 | শুক্রবার কি ক্লাস বা অফিস খোলা থাকে? | Are classes or the office open on Friday? | BN | X | local | T: S8 (Friday-closed pattern) | /contact/ |
| 81 | Certificate ki online e verify kora jay? | Can the certificate be verified online? | Banglish | X | trust | T: S13 | /faq/ |
| 82 | Is the caregiver certificate accepted abroad? | (same) | EN | X | trust | T: S5, S15 | /faq/ |
| 83 | Practical class koto ta hoy? Shudhu theory na? | How much is practical? Is it only theory? | Banglish | X | compare | T: S26 ("All classes are practical") | /faq/ + course pages |
| 84 | How long after the course can I start working? | (same) | EN | X | info | Q: S43 | /faq/ |
| 85 | RPL কী? অভিজ্ঞতা থাকলে কি কোর্স ছাড়াই সার্টিফিকেট পাওয়া যায়? | What is RPL? Can I get certified for experience without a full course? | BN | X | info | T: S4, S1 | /faq/ (only if Astona offers RPL [CONFIRM]) |

**Language split:** BN 41 · EN 27 · Banglish 17. **Family split:** CG 46 · BT 10 · EN 5 · ENT 8 · X 16. English for Work and the beauty courses are thin. The public web holds few real questions on them (beauty questions sit in Facebook comments and Instagram, which are mostly not indexed). Collect them from Astona's own Messenger and WhatsApp inbox (§6).

### 2.1 Patterns worth acting on

- **Bengali comment threads ask logistics, not concepts:** "কত দিনের", "কি কি কাগজ লাগবে", "কোনো টাকা আগে দেওয়া লাগবে", "ফরম কত টাকা" (S8). The /admissions/ page and the FAQ should answer these in the first screen on mobile.
- **Overseas questions are fraud-anxious:** "Koto taka niben", whether a test is needed, how long the process takes (S9). A plain "we train, we do not sell visas" answer is a trust advantage. Competitors S10 and S12 already use this framing.
- **Eligibility edge cases:** the JSC (Class 8) question (S7) matters because English for Work and Skin Care accept Class 8, while Dementia and PHC need Class 10.
- **Free-course demand is real** (S3, S7). Astona should answer it honestly, not target it (04 K15 stays on hold).
- **Family-side searches** (home-care prices, S20, S40) are a separate audience. Do not target them with course pages. Dementia and elderly-care *guides* can serve them and link to courses.

---

## 3. Featured-snippet and PAA-style opportunities (top 15)

These are PAA-*style* candidates. Live SERP features could not be checked (§1.2).

| Rank | Question (target phrasing) | Format | Target URL | Why |
| --- | --- | --- | --- | --- |
| 1 | কেয়ারগিভার কোর্স করলে কি বিদেশে যাওয়া যায়? | Paragraph (40–50 words), then a 4-step list | /faq/ + new article | Highest-intent question. Competitors overclaim, so an honest answer stands out |
| 2 | জাপানে কেয়ারগিভার হতে কী কী লাগে? | List (tests, job offer, visa steps) | new article (Japan route) | Clear procedural answer. S10 shows the format |
| 3 | কেয়ারগিভার কোর্সে ভর্তির যোগ্যতা কী? | Table (course, minimum class, hours) | /admissions/ | Astona's verified entry levels fit a table well |
| 4 | Caregiver course koto taka? | Paragraph with a fee table once confirmed | /faq/ + course pages | Blocked until fees are confirmed [CONFIRM] |
| 5 | ডিমেনশিয়া কেয়ারগিভিং কোর্স কত দিনের? | Paragraph | /courses/dementia-caregiving-level-3/ | Verified: 360 h, 3 months FT, 6 months PT |
| 6 | কেয়ারগিভার লেভেল ২ ও লেভেল ৩-এর পার্থক্য | Table | new article | Compare query. Few clear answers exist |
| 7 | ডিমেনশিয়া নাকি এল্ডারলি কেয়ার কোর্স: কোনটা করব? | Table (hours, focus, who it suits) | Dementia page + Elderly page | Prevents cannibalisation (04 §3) |
| 8 | পড়াশোনা বা চাকরির পাশাপাশি কোর্স করা যায়? | Paragraph | /faq/ | Verified FT and PT options |
| 9 | ভর্তি হতে কি কি কাগজ লাগবে? | List | /admissions/ | Asked verbatim (S8). Document list is [CONFIRM] |
| 10 | কেয়ারগিভারের কাজ কী? | List (daily tasks) | caregiving hub | Definition query. Good AI Overview candidate |
| 11 | ডিমেনশিয়া রোগীর যত্ন কিভাবে নিতে হয়? | List (numbered tips) | new article (family) | Informational. Thin Bengali competition (S35 is a US government translation) |
| 12 | প্রাইমারি হেলথ কেয়ার কোর্স কি নার্সিং? | Paragraph ("No. …") | /courses/primary-health-care-level-2/ | Clears up a common confusion. Protects against the "nursing" negative keyword |
| 13 | How do I become a shadow teacher in Bangladesh? | List | new article + Special Needs page | Few Bangladesh-specific answers. Results are India-dominated (S37) |
| 14 | বিদেশে চাকরির প্রতারণা চেনার উপায় | List | new article (fraud) | Trust content. Supports every overseas question |
| 15 | Which spoken English course is best for job interviews? | Paragraph + checklist | /courses/english-for-work-level-2/ | Commercial compare. Astona's 360 h course differs from short spoken-English courses |

---

## 4. Draft FAQ answer blocks (top 20)

**Rules applied:** answer first; 40–60 words per language version; only verified facts; everything else **[CONFIRM]**; no job or visa guarantee; no salon-service promotion; the certifying-body and partner names excluded by the brief are not mentioned. External figures carry a source URL. Word counts are approximate (Bengali counted by space-separated words).

**Verified facts used:** address Bashbari Main Road, Mohammadpur, Dhaka-1207 · phones 01410356991 / 01410356992 · hours Sat–Thu 9 AM–8 PM · campus training · 70% practical classes (site claim) · full-time and part-time options · Dementia L3 360 h, 3 months FT / 6 months PT, Class 10 · Elderly L3 480 h, 4 months · Special Needs L3 365 h · Infants L3 375 h · PHC L2 360 h, Class 10 · English for Work L2 360 h, Class 8 · Entrepreneurship L4 300 h · Skin Care 360 + 270 h, Class 8 · Makeup 375 + 290 h.

---

**1. কেয়ারগিভার কোর্স করলে কি বিদেশে যাওয়া যায়?**

BN: কোর্স নিজে কাউকে বিদেশে পাঠায় না। বিদেশে কাজের জন্য সাধারণত বৈধ চাকরির অফার, ভিসা এবং অনেক দেশে ভাষা পরীক্ষা লাগে। Astona কেয়ারগিভিংয়ের দক্ষতা শেখায়, ক্লাসের ৭০% ব্যবহারিক। আমরা চাকরি বা ভিসার নিশ্চয়তা দিই না। বিদেশে যাওয়ার আগে শুধু সরকার-অনুমোদিত লাইসেন্সধারী এজেন্সির মাধ্যমে এগোন।

EN: A course alone does not take anyone abroad. Overseas work usually needs a genuine job offer, a visa and, in many countries, a language test. Astona teaches caregiving skills, with 70% practical classes. We do not guarantee jobs or visas. Use only government-licensed recruiting agencies.

---

**2. কেয়ারগিভার কোর্সে ভর্তির যোগ্যতা কী?**

BN: ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩-এ ভর্তির জন্য দশম শ্রেণি পাস লাগে। বয়স্ক, বিশেষ চাহিদাসম্পন্ন ও শিশু যত্নের কোর্সের যোগ্যতা [CONFIRM]। বয়সসীমা [CONFIRM]। আপনার সার্টিফিকেট নিয়ে কোন কোর্স উপযুক্ত জানতে ফোন করুন ০১৪১০৩৫৬৯৯১ বা ০১৪১০৩৫৬৯৯২, শনি থেকে বৃহস্পতিবার সকাল ৯টা–রাত ৮টা।

EN: Dementia Caregiving Level 3 requires Class 10. Entry requirements for the Elderly, Special Needs and Infants courses are [CONFIRM], as is any age limit. To check which course fits your certificate, call 01410356991 or 01410356992, Saturday to Thursday, 9 AM to 8 PM.

---

**3. কোর্স ফি কত? (Caregiver course koto taka?)**

BN: প্রতিটি কোর্সের বর্তমান ফি ও কোনো ছাড় চলছে কি না: [CONFIRM — কোর্সভিত্তিক ফি টেবিল]। ফি সময়ভেদে বদলাতে পারে, তাই ভর্তির আগে সরাসরি জেনে নিন: ০১৪১০৩৫৬৯৯১ / ০১৪১০৩৫৬৯৯২। কিস্তিতে পরিশোধের সুযোগ আছে কি না [CONFIRM]। কাউকে টাকা দেওয়ার আগে রসিদ নিন।

EN: Current fees for each course, and any discount: [CONFIRM — fee table per course]. Fees can change, so confirm before you enrol: 01410356991 or 01410356992. Instalment options are [CONFIRM]. Always take a receipt for any payment.

---

**4. ডিমেনশিয়া কেয়ারগিভিং কোর্স কত দিনের?**

BN: ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩ মোট ৩৬০ ঘণ্টার কোর্স। ফুলটাইমে প্রায় ৩ মাস, পার্টটাইমে প্রায় ৬ মাস লাগে। ভর্তির যোগ্যতা দশম শ্রেণি পাস। ক্লাস হয় মোহাম্মদপুরের ক্যাম্পাসে, যার ৭০% ব্যবহারিক। পরবর্তী ব্যাচের তারিখ [CONFIRM]।

EN: Dementia Caregiving Level 3 is a 360-hour course: about 3 months full-time or 6 months part-time. Entry requires Class 10. Classes run on campus in Mohammadpur, and 70% are practical. Next batch date: [CONFIRM].

---

**5. পড়াশোনা বা চাকরির পাশাপাশি কি কোর্স করা যায়?**

BN: হ্যাঁ। Astona-তে ফুলটাইম ও পার্টটাইম দুইভাবেই কোর্স করা যায়। পার্টটাইমে সময় বেশি লাগে; যেমন ডিমেনশিয়া কোর্স ফুলটাইমে ৩ মাস, পার্টটাইমে ৬ মাস। পার্টটাইম ব্যাচের নির্দিষ্ট দিন ও সময় [CONFIRM]। অফিস খোলা শনি থেকে বৃহস্পতিবার, সকাল ৯টা–রাত ৮টা।

EN: Yes. Astona offers both full-time and part-time options. Part-time takes longer: the Dementia course, for example, is 3 months full-time or 6 months part-time. Part-time batch days and times are [CONFIRM]. The office is open Saturday to Thursday, 9 AM to 8 PM.

---

**6. জাপানে কেয়ারগিভার হতে কী কী লাগে?**

BN: SSW কেয়ার রুটে সাধারণত লাগে: জাপানি ভাষা পরীক্ষা (JFT-Basic A2 বা JLPT N4), কেয়ার স্কিল টেস্ট, কেয়ার জাপানিজ টেস্ট এবং জাপানি প্রতিষ্ঠানের সরাসরি চাকরির অফার (সূত্র: https://inochieducation.com/guides/caregiver-jobs-in-japan-for-bangladeshis)। Astona কেয়ারগিভিং দক্ষতা শেখায়; জাপানি ভাষা কোর্স [CONFIRM]। আমরা ভিসা বা চাকরির ব্যবস্থা করি না।

EN: The SSW care route usually needs a Japanese test (JFT-Basic A2 or JLPT N4), the care skills test, the care Japanese test and a direct job offer from a Japanese employer (source: https://inochieducation.com/guides/caregiver-jobs-in-japan-for-bangladeshis). Astona teaches caregiving skills. A Japanese-language course is [CONFIRM]. We do not arrange visas or jobs.

---

**7. কোর্স শেষে কি সার্টিফিকেট পাব? বিদেশে কি গ্রহণযোগ্য?**

BN: কোর্স শেষে কী সার্টিফিকেট দেওয়া হয় এবং কোন প্রতিষ্ঠান তা দেয়: [CONFIRM]। অনলাইনে যাচাই করা যায় কি না [CONFIRM]। বিদেশে কোনো সার্টিফিকেট গ্রহণ হবে কি না, তা ঠিক করে সংশ্লিষ্ট দেশের নিয়োগকর্তা ও অভিবাসন কর্তৃপক্ষ। তাই আবেদনের আগে তাদের শর্ত দেখে নিন।

EN: The certificate awarded on completion, and who issues it: [CONFIRM]. Online verification: [CONFIRM]. Whether any certificate is accepted abroad is decided by the employer and immigration authority of that country, so check their requirements before you apply.

---

**8. মেয়েদের জন্য কি নিরাপদ? ক্লাস কখন হয়?**

BN: সব ক্লাস হয় মোহাম্মদপুরের বাশবাড়ি মেইন রোডে Astona-র ক্যাম্পাসে। অফিস খোলা শনি থেকে বৃহস্পতিবার সকাল ৯টা–রাত ৮টা। ছাত্রীদের জন্য আলাদা ব্যাচ, নারী প্রশিক্ষক ও নিরাপত্তাব্যবস্থা: [CONFIRM]। অভিভাবকসহ ক্যাম্পাস ঘুরে দেখতে আগে ফোন করুন: ০১৪১০৩৫৬৯৯১।

EN: All classes are held on Astona's campus on Bashbari Main Road, Mohammadpur. The office is open Saturday to Thursday, 9 AM to 8 PM. Women-only batches, female instructors and safety measures: [CONFIRM]. Guardians are welcome to visit with you. Call 01410356991 first.

---

**9. Astona কোথায়? কীভাবে যোগাযোগ করব?**

BN: Astona-র ঠিকানা: বাশবাড়ি মেইন রোড, মোহাম্মদপুর, ঢাকা-১২০৭। ফোন: ০১৪১০৩৫৬৯৯১ ও ০১৪১০৩৫৬৯৯২। খোলা থাকে শনিবার থেকে বৃহস্পতিবার, সকাল ৯টা থেকে রাত ৮টা; শুক্রবার বন্ধ। কোর্স, ভর্তি বা ব্যাচ নিয়ে জানতে ফোন করুন অথবা সরাসরি চলে আসুন।

EN: Astona is on Bashbari Main Road, Mohammadpur, Dhaka-1207. Phone 01410356991 or 01410356992. We are open Saturday to Thursday, 9 AM to 8 PM, and closed on Friday. Call or visit to ask about courses, admission or batches.

*(Note: "closed on Friday" follows from the verified Sat–Thu hours. Confirm before publishing.)*

---

**10. ভর্তি হতে কি কি কাগজ লাগবে?**

BN: ভর্তির জন্য প্রয়োজনীয় কাগজের তালিকা: [CONFIRM — যেমন শিক্ষাগত সনদের কপি, জাতীয় পরিচয়পত্র বা জন্মনিবন্ধন, ছবি]। প্রতিটি কোর্সের ন্যূনতম শিক্ষাগত যোগ্যতা আলাদা; যেমন ইংলিশ ফর ওয়ার্ক ও স্কিন কেয়ারে অষ্টম শ্রেণি, ডিমেনশিয়া ও প্রাইমারি হেলথ কেয়ারে দশম শ্রেণি। বিস্তারিত: ০১৪১০৩৫৬৯৯১।

EN: Required documents: [CONFIRM — e.g. copy of education certificate, national ID or birth registration, photos]. Minimum education differs by course: Class 8 for English for Work and Skin Care, Class 10 for Dementia Caregiving and Primary Health Care. Details: 01410356991.

---

**11. প্রাইমারি হেলথ কেয়ার কোর্স কী? এটা কি নার্সিং?**

BN: না, এটি নার্সিং ডিগ্রি বা ডিপ্লোমা নয়। প্রাইমারি হেলথ কেয়ার লেভেল ২ হলো ৩৬০ ঘণ্টার দক্ষতাভিত্তিক কোর্স, যেখানে স্বাস্থ্যসেবার প্রাথমিক ধাপের কাজ শেখানো হয়। ভর্তির যোগ্যতা দশম শ্রেণি পাস। নির্দিষ্ট পাঠ্যসূচি (যেমন ভাইটাল সাইন, প্রাথমিক চিকিৎসা) [CONFIRM]।

EN: No, it is not a nursing degree or diploma. Primary Health Care Level 2 is a 360-hour skills course covering entry-level health support work. Entry requires Class 10. The detailed syllabus (e.g. vital signs, first aid) is [CONFIRM].

---

**12. ইংলিশ ফর ওয়ার্ক কোর্সে কী শেখায়? কারা করতে পারবে?**

BN: ইংলিশ ফর ওয়ার্ক লেভেল ২ হলো ৩৬০ ঘণ্টার কোর্স, কাজের জায়গায় ইংরেজি ব্যবহারের জন্য। অষ্টম শ্রেণি পাস হলেই ভর্তি হওয়া যায়। এটি IELTS প্রস্তুতি কোর্স নয়। বিষয়ভিত্তিক সিলেবাস (যেমন ইন্টারভিউ, কথোপকথন, ইমেইল) [CONFIRM]। ফুলটাইম ও পার্টটাইম দুইভাবেই করা যায়।

EN: English for Work Level 2 is a 360-hour course in using English at work. Entry requires Class 8. It is not an IELTS preparation course. The topic syllabus (e.g. interviews, conversation, email) is [CONFIRM]. Full-time and part-time options are available.

---

**13. স্কিন কেয়ার কোর্স কত দিনের? যোগ্যতা কী?**

BN: স্কিন কেয়ার কোর্সে দুটি লেভেল: লেভেল ২ ৩৬০ ঘণ্টা, লেভেল ৩ ২৭০ ঘণ্টা। ভর্তির যোগ্যতা অষ্টম শ্রেণি পাস; লেভেল ৩-এর আগে লেভেল ২ লাগবে কি না [CONFIRM]। মাসের হিসাবে মেয়াদ [CONFIRM]। এটি প্রশিক্ষণ কোর্স; Astona কোনো পার্লার সেবা দেয় না।

EN: Skin Care has two levels: Level 2 is 360 hours and Level 3 is 270 hours. Entry requires Class 8. Whether Level 3 requires Level 2 first is [CONFIRM], as is the duration in months. This is a training course; Astona does not offer parlour services.

---

**14. মেকআপ আর্টিস্ট কোর্স কত ঘণ্টার? ব্রাইডাল মেকআপ শেখায়?**

BN: মেকআপ আর্ট কোর্সে লেভেল ২ ৩৭৫ ঘণ্টা ও লেভেল ৩ ২৯০ ঘণ্টা। ব্রাইডাল ও অন্যান্য লুক কোন লেভেলে শেখানো হয় [CONFIRM]। ভর্তির যোগ্যতা ও মাসের হিসাবে মেয়াদ [CONFIRM]। ক্লাস হয় মোহাম্মদপুর ক্যাম্পাসে, ব্যবহারিক অনুশীলনের ওপর জোর দিয়ে।

EN: Makeup Art has Level 2 (375 hours) and Level 3 (290 hours). The level at which bridal and other looks are taught is [CONFIRM], as are the entry requirement and the duration in months. Classes run on the Mohammadpur campus with an emphasis on hands-on practice.

---

**15. বিউটিফিকেশন কোর্স করে কি নিজের পার্লার খোলা যায়?**

BN: কোর্স আপনাকে কাজের দক্ষতা দেয়; নিজের ব্যবসা চালাতে আলাদা প্রস্তুতিও লাগে, যেমন হিসাব, বাজারজাতকরণ ও লাইসেন্স। বিউটিফিকেশন লেভেল ২ ও ৩-এর ঘণ্টা ও সিলেবাস [CONFIRM]। ব্যবসা শেখার জন্য Astona-র ৩০০ ঘণ্টার এন্টারপ্রেনারশিপ লেভেল ৪ কোর্সও দেখতে পারেন। সাফল্যের নিশ্চয়তা নেই।

EN: The course builds the skills; running your own business also needs planning, accounts, marketing and licences. Hours and syllabus for Beautification Levels 2 and 3 are [CONFIRM]. For business skills, see Astona's 300-hour Entrepreneurship Level 4 course. No business outcome is guaranteed.

---

**16. ক্লাসে কতটা হাতে-কলমে শেখানো হয়?**

BN: Astona-র কোর্সে ক্লাসের প্রায় ৭০% ব্যবহারিক, বাকিটা তত্ত্ব। সব ক্লাস হয় মোহাম্মদপুরের ক্যাম্পাসে, অনলাইনে নয়। কোন কোর্সে কী যন্ত্রপাতি, ল্যাব বা বাইরের প্রতিষ্ঠানে অনুশীলনের সুযোগ আছে [CONFIRM]। ক্যাম্পাস দেখতে শনি থেকে বৃহস্পতিবার সকাল ৯টা–রাত ৮টার মধ্যে আসুন।

EN: About 70% of Astona's classes are practical and the rest is theory. All training is on campus in Mohammadpur, not online. Equipment, labs or outside placements for each course are [CONFIRM]. Visit the campus Saturday to Thursday, 9 AM to 8 PM.

---

**17. ডিমেনশিয়া কোর্স করব নাকি এল্ডারলি কেয়ার?**

BN: স্মৃতিভ্রংশ (ডিমেনশিয়া) আক্রান্ত মানুষের বিশেষ যত্ন শিখতে চাইলে ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩: ৩৬০ ঘণ্টা, ফুলটাইমে ৩ মাস। বয়স্ক মানুষের সার্বিক যত্ন শিখতে চাইলে এল্ডারলি কেয়ার লেভেল ৩: ৪৮০ ঘণ্টা, প্রায় ৪ মাস। কোনটা আগে করা ভালো, পরামর্শ নিন: ০১৪১০৩৫৬৯৯১।

EN: Choose Dementia Caregiving Level 3 (360 hours, 3 months full-time) to specialise in caring for people living with dementia. Choose Caregiving for Elderly Persons Level 3 (480 hours, about 4 months) for broader care of older people. For advice on which to take first, call 01410356991.

---

**18. কোর্স শেষে কি চাকরি পাব?**

BN: কোনো প্রতিষ্ঠান সৎভাবে চাকরির নিশ্চয়তা দিতে পারে না, Astona-ও দেয় না। চাকরি নির্ভর করে আপনার দক্ষতা, অভিজ্ঞতা, ভাষা ও নিয়োগকর্তার চাহিদার ওপর। কোর্স শেষে চাকরি খোঁজায় কোনো সহায়তা (সিভি, ইন্টারভিউ প্রস্তুতি, রেফারেল) দেওয়া হয় কি না [CONFIRM]। যে চাকরির নিশ্চয়তা দেয়, তাকে যাচাই করুন।

EN: No institute can honestly guarantee a job, and Astona does not. Jobs depend on your skills, experience, language and employer demand. Any after-course job support (CV help, interview practice, referrals) is [CONFIRM]. Be cautious of anyone who promises a guaranteed job.

---

**19. CBT&A লেভেল ৪ কোর্স কারা করতে পারে?**

BN: CBT&A লেভেল ৪ মূলত তাদের জন্য, যারা দক্ষতাভিত্তিক প্রশিক্ষণ দিতে ও মূল্যায়ন করতে চান, যেমন প্রশিক্ষক, শিক্ষক বা দক্ষ পেশাজীবী। Astona-তে এই কোর্সের ঘণ্টা, ভর্তির যোগ্যতা ও কাজের অভিজ্ঞতার শর্ত [CONFIRM]। কোর্স শেষ করলেই প্রশিক্ষক পদে নিয়োগ নিশ্চিত নয়।

EN: CBT&A Level 4 is for people who want to deliver and assess competency-based training, such as instructors, teachers and skilled professionals. Course hours, entry requirements and any work-experience condition at Astona are [CONFIRM]. Completing it does not guarantee a trainer or assessor appointment.

---

**20. এন্টারপ্রেনারশিপ লেভেল ৪ কোর্সে কী শেখায়?**

BN: এন্টারপ্রেনারশিপ লেভেল ৪ হলো ৩০০ ঘণ্টার কোর্স, যারা নিজের ব্যবসা শুরু বা বড় করতে চান তাদের জন্য। বিষয়ভিত্তিক সিলেবাস (যেমন ব্যবসা পরিকল্পনা, হিসাব, বাজারজাতকরণ) এবং ভর্তির যোগ্যতা [CONFIRM]। ক্লাস হয় মোহাম্মদপুর ক্যাম্পাসে; ফুলটাইম ও পার্টটাইম দুইভাবেই।

EN: Entrepreneurship Level 4 is a 300-hour course for people who want to start or grow their own business. The topic syllabus (e.g. business planning, accounts, marketing) and entry requirement are [CONFIRM]. Classes run on the Mohammadpur campus, full-time or part-time.

---

## 5. FAQPage JSON-LD draft for /faq/

**Do not publish until every [CONFIRM] in the chosen answers is resolved or the question is removed.** Google requires FAQ markup to match visible page text, so the Bengali answers below must appear word for word on /faq/. Since 2023, FAQ rich results show only for some authoritative government and health sites, so the main value here is machine-readable answers for AI and answer engines, not a SERP feature. Questions 1, 5, 8 (rewritten), 9, 16 and 17 use only verified facts and can ship first. Questions 2, 3 and 10 carry placeholders.

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "inLanguage": "bn-BD",
  "url": "https://astona.com.bd/faq/",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "কেয়ারগিভার কোর্স করলে কি বিদেশে যাওয়া যায়?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "কোর্স নিজে কাউকে বিদেশে পাঠায় না। বিদেশে কাজের জন্য সাধারণত বৈধ চাকরির অফার, ভিসা এবং অনেক দেশে ভাষা পরীক্ষা লাগে। Astona কেয়ারগিভিংয়ের দক্ষতা শেখায়, ক্লাসের ৭০% ব্যবহারিক। আমরা চাকরি বা ভিসার নিশ্চয়তা দিই না। বিদেশে যাওয়ার আগে শুধু সরকার-অনুমোদিত লাইসেন্সধারী এজেন্সির মাধ্যমে এগোন।"
      }
    },
    {
      "@type": "Question",
      "name": "কেয়ারগিভার কোর্সে ভর্তির যোগ্যতা কী?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩-এ ভর্তির জন্য দশম শ্রেণি পাস লাগে। বয়স্ক, বিশেষ চাহিদাসম্পন্ন ও শিশু যত্নের কোর্সের যোগ্যতা [CONFIRM]। বয়সসীমা [CONFIRM]। আপনার সার্টিফিকেট নিয়ে কোন কোর্স উপযুক্ত জানতে ফোন করুন ০১৪১০৩৫৬৯৯১ বা ০১৪১০৩৫৬৯৯২।"
      }
    },
    {
      "@type": "Question",
      "name": "কোর্স ফি কত?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "[CONFIRM: course-by-course fee table, valid-from date, instalment policy]. ফি সময়ভেদে বদলাতে পারে, তাই ভর্তির আগে জেনে নিন: ০১৪১০৩৫৬৯৯১ / ০১৪১০৩৫৬৯৯২।"
      }
    },
    {
      "@type": "Question",
      "name": "ডিমেনশিয়া কেয়ারগিভিং কোর্স কত দিনের?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩ মোট ৩৬০ ঘণ্টার কোর্স। ফুলটাইমে প্রায় ৩ মাস, পার্টটাইমে প্রায় ৬ মাস লাগে। ভর্তির যোগ্যতা দশম শ্রেণি পাস। ক্লাস হয় মোহাম্মদপুরের ক্যাম্পাসে, যার ৭০% ব্যবহারিক।"
      }
    },
    {
      "@type": "Question",
      "name": "পড়াশোনা বা চাকরির পাশাপাশি কি কোর্স করা যায়?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "হ্যাঁ। Astona-তে ফুলটাইম ও পার্টটাইম দুইভাবেই কোর্স করা যায়। পার্টটাইমে সময় বেশি লাগে; যেমন ডিমেনশিয়া কোর্স ফুলটাইমে ৩ মাস, পার্টটাইমে ৬ মাস। অফিস খোলা শনি থেকে বৃহস্পতিবার, সকাল ৯টা–রাত ৮টা।"
      }
    },
    {
      "@type": "Question",
      "name": "ক্লাস কোথায় ও কখন হয়?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "সব ক্লাস হয় বাশবাড়ি মেইন রোড, মোহাম্মদপুর, ঢাকা-১২০৭-এ Astona-র ক্যাম্পাসে। অফিস খোলা শনি থেকে বৃহস্পতিবার সকাল ৯টা–রাত ৮টা। অভিভাবকসহ ক্যাম্পাস দেখতে আগে ফোন করুন: ০১৪১০৩৫৬৯৯১।"
      }
    },
    {
      "@type": "Question",
      "name": "Astona কোথায়? কীভাবে যোগাযোগ করব?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ঠিকানা: বাশবাড়ি মেইন রোড, মোহাম্মদপুর, ঢাকা-১২০৭। ফোন: ০১৪১০৩৫৬৯৯১ ও ০১৪১০৩৫৬৯৯২। খোলা থাকে শনিবার থেকে বৃহস্পতিবার, সকাল ৯টা থেকে রাত ৮টা।"
      }
    },
    {
      "@type": "Question",
      "name": "ভর্তি হতে কি কি কাগজ লাগবে?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "[CONFIRM: document list]. ন্যূনতম শিক্ষাগত যোগ্যতা কোর্সভেদে আলাদা: ইংলিশ ফর ওয়ার্ক ও স্কিন কেয়ারে অষ্টম শ্রেণি, ডিমেনশিয়া কেয়ারগিভিং ও প্রাইমারি হেলথ কেয়ারে দশম শ্রেণি।"
      }
    },
    {
      "@type": "Question",
      "name": "ক্লাসে কতটা হাতে-কলমে শেখানো হয়?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Astona-র কোর্সে ক্লাসের প্রায় ৭০% ব্যবহারিক, বাকিটা তত্ত্ব। সব ক্লাস হয় মোহাম্মদপুরের ক্যাম্পাসে, অনলাইনে নয়।"
      }
    },
    {
      "@type": "Question",
      "name": "ডিমেনশিয়া কোর্স করব নাকি এল্ডারলি কেয়ার?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ডিমেনশিয়া আক্রান্ত মানুষের বিশেষ যত্ন শিখতে চাইলে ডিমেনশিয়া কেয়ারগিভিং লেভেল ৩: ৩৬০ ঘণ্টা, ফুলটাইমে ৩ মাস। বয়স্ক মানুষের সার্বিক যত্ন শিখতে চাইলে কেয়ারগিভিং ফর এল্ডারলি পারসনস লেভেল ৩: ৪৮০ ঘণ্টা, প্রায় ৪ মাস।"
      }
    },
    {
      "@type": "Question",
      "name": "প্রাইমারি হেলথ কেয়ার কোর্স কি নার্সিং কোর্স?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "না, এটি নার্সিং ডিগ্রি বা ডিপ্লোমা নয়। প্রাইমারি হেলথ কেয়ার লেভেল ২ হলো ৩৬০ ঘণ্টার দক্ষতাভিত্তিক কোর্স। ভর্তির যোগ্যতা দশম শ্রেণি পাস।"
      }
    },
    {
      "@type": "Question",
      "name": "কোর্স শেষে কি চাকরি নিশ্চিত?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "না। কোনো প্রতিষ্ঠান সৎভাবে চাকরির নিশ্চয়তা দিতে পারে না, Astona-ও দেয় না। চাকরি নির্ভর করে আপনার দক্ষতা, অভিজ্ঞতা, ভাষা ও নিয়োগকর্তার চাহিদার ওপর। যে চাকরির নিশ্চয়তা দেয়, তাকে যাচাই করুন।"
      }
    }
  ]
}
```

Implementation notes: emit this from the same data that renders the visible FAQ, so the text cannot drift. Keep the `Organization`/`EducationalOrganization` schema (address, phones, opening hours) on the home and contact pages, not inside FAQPage. If an English /en/faq/ ever exists, use a separate FAQPage with `"inLanguage": "en"`.

---

## 6. Facts not verified, and follow-ups

**Not verified (all marked [CONFIRM] above):**

- Fees, discounts, instalments for every course. The Tavily index shows fee and discount text on two Astona pages (S39, e.g. "৳7,200 / ৳12,000", "৪০% ছাড়"). Per the rules this was **not** used. Confirm whether that live text is current and approved.
- Entry requirements for Elderly, Special Needs, Infants, Makeup, Beautification, Hair Care, Entrepreneurship and CBT&A, and any age limit. S39 shows "দশম শ্রেণি পাস" and "৩ মাস / ৬ মাস" on the Special Needs page, and "লেভেল ২: ৩ মাস · লেভেল ৩: ২.৫ মাস" plus "লেভেল ৩-এর জন্য লেভেল ২ সম্পন্ন" on the Skin Care page. Unverified, so not used.
- Hours for Beautification, Hair Care and CBT&A, and month durations for every course except Dementia and Elderly.
- Certificate type, issuer and online verification.
- Batch dates, class days and times, part-time schedule.
- Women-only batches, female instructors, safety measures, hostel.
- Admission documents and process; advance payment rules.
- After-course job support of any kind; Japanese-language teaching; RPL.
- Syllabus topics for PHC, English for Work, Makeup (bridal), Entrepreneurship.
- "Closed on Friday": inferred from the Sat–Thu hours.

**Content risk found:** the Astona pages as indexed (S39) carry destination-market claims such as "যুক্তরাজ্য, কানাডা, অস্ট্রেলিয়া ও উপসাগরীয় দেশে … চাহিদা আছে" and "মধ্যপ্রাচ্যের পার্লার, রিসোর্ট স্পা…". These are not job guarantees, but they sit close to the overseas-job copy limits flagged in 04 (K16). Review them alongside answer 1.

**Next steps:**

1. Export 3 months of Messenger, WhatsApp and phone-inquiry questions from Astona staff. This is the best source for beauty and English questions, where the public web is thin.
2. Re-run §3 in a real mobile browser in Bangladesh (Bengali and English Google, plus Facebook search) to capture actual People-also-ask boxes and AI Overviews.
3. Retry AnswerMyQuest from an unrestricted network, seeded with "caregiver course", "কেয়ারগিভার কোর্স", "beautician course" and "spoken english course".
4. Resolve the [CONFIRM] items for FAQ questions 2, 3 and 10, then publish /faq/ with the JSON-LD in §5.
