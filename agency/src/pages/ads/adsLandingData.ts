/**
 * Content for the Google Ads landing pages at /lp/:slug.
 * Audience: businesses ready to invest ₹50,000+/month in management (ad spend extra).
 * Each page maps to one ad group in the Google Ads plan.
 */

export type AdsFaq = { q: string; a: string };
export type AdsPoint = { title: string; text: string };

export type AdsLandingPage = {
  slug: string;
  /** Google Ads ad group this page serves (for reporting). */
  adGroup: string;
  seoTitle: string;
  seoDescription: string;
  eyebrow: string;
  headline: string;
  subhead: string;
  /** Pre-filled WhatsApp message. */
  whatsappText: string;
  bestFor: string[];
  pains: AdsPoint[];
  deliverables: AdsPoint[];
  faqs: AdsFaq[];
};

export const adsPlans = [
  {
    id: "growth-50k",
    name: "Growth",
    price: "₹50,000",
    period: "/month + ad spend",
    position: "For businesses running 1–2 lead channels that want steady, tracked enquiries.",
    features: [
      "Google Ads or Meta Ads management (1 platform)",
      "1 high-converting landing page",
      "Call, WhatsApp & form tracking set up",
      "Lead alerts + Google Sheets CRM",
      "8 ad creatives / month",
      "Weekly update + monthly review call",
    ],
    cta: "Get the Growth Plan",
    featured: false,
  },
  {
    id: "scale-75k",
    name: "Scale",
    price: "₹75,000",
    period: "/month + ad spend",
    position: "For businesses ready to grow on Google and Meta together, with SEO and social.",
    features: [
      "Google Ads + Meta Ads management",
      "2 landing pages + monthly A/B tests",
      "Social media: 12 posts + 4 reels / month",
      "Local SEO + Google Business Profile",
      "Lead scoring + follow-up workflow",
      "Dedicated account manager",
    ],
    cta: "Get the Scale Plan",
    featured: true,
  },
  {
    id: "partner-100k",
    name: "Growth Partner",
    price: "₹1,00,000",
    period: "/month + ad spend",
    position: "Your complete outsourced growth team across every channel.",
    features: [
      "All ad platforms (Google, Meta, YouTube, LinkedIn)",
      "Website management + SEO content",
      "Social media: 20 posts + 8 reels / month",
      "Remarketing + CRM automation",
      "Monthly shoot / creative production",
      "Fortnightly strategy meeting with a senior strategist",
    ],
    cta: "Get the Growth Partner Plan",
    featured: false,
  },
] as const;

export const adsProcess: AdsPoint[] = [
  {
    title: "Free strategy call",
    text: "30 minutes on your business, goals, current marketing and budget. You get honest advice even if we are not the right fit.",
  },
  {
    title: "Audit & growth plan in 5 days",
    text: "We review your ads, website, tracking and competitors, then share a written plan with channels, budget split and targets.",
  },
  {
    title: "Launch in 14 days",
    text: "Landing pages, tracking, campaigns and creatives go live. Leads reach your phone and CRM in real time.",
  },
  {
    title: "Weekly optimisation, monthly review",
    text: "We cut what does not convert, scale what does, and walk you through results every month.",
  },
];

export const adsTeam: AdsPoint[] = [
  { title: "Growth Strategist", text: "Owns your plan, targets and monthly review." },
  { title: "Ads Specialist", text: "Runs Google & Meta campaigns daily: keywords, bids, audiences, tests." },
  { title: "Designer & Video Editor", text: "Creates ad creatives, reels and landing-page visuals." },
  { title: "Account Manager", text: "Your single point of contact on WhatsApp and calls." },
];

export const adsTrust = [
  "Google Partner",
  "Meta Business Partner",
  "Since 2018",
  "850+ projects delivered",
  "Rated 4.9 on Google",
];

export const adsCommonFaqs: AdsFaq[] = [
  {
    q: "How much does it cost?",
    a: "Management plans start from ₹50,000/month (Growth), ₹75,000/month (Scale) and ₹1,00,000/month (Growth Partner). Ad spend is paid separately, directly to Google or Meta. GST applies as per law.",
  },
  {
    q: "How much ad spend do I need?",
    a: "We usually recommend at least ₹30,000–₹50,000/month in ad spend to get meaningful data, but the right number depends on your industry and city. We give you a clear recommendation in the growth plan.",
  },
  {
    q: "Is there a lock-in contract?",
    a: "We work on a 3-month starting term because campaigns need time to learn and optimise. After that it continues month to month with 30 days' notice.",
  },
  {
    q: "When will I start getting leads?",
    a: "Most campaigns start bringing enquiries within the first 1–2 weeks of launch. Lead quality and cost usually improve steadily over the first 60–90 days as we optimise.",
  },
  {
    q: "Do you guarantee results?",
    a: "No honest agency can guarantee sales. We commit to clear targets, full tracking and transparent weekly reporting, so you always know what your money is doing.",
  },
  {
    q: "Who owns the ad accounts, pages and data?",
    a: "You do. Ad accounts, landing pages, pixels and lead data are set up in your business's name. If we ever part ways, everything stays with you.",
  },
  {
    q: "How will I see results?",
    a: "You get a weekly WhatsApp update and a monthly report covering spend, calls, chats, form leads, cost per lead and qualified leads, followed by a review call.",
  },
  {
    q: "Do you work with businesses outside Mumbai?",
    a: "Yes. Our office is in Mira Road East, Mumbai, and we work with businesses across India over calls, WhatsApp and video meetings.",
  },
  {
    q: "What do you need from me to start?",
    a: "Access to your ad accounts (or we create them), your website or domain, product/service details, past results if any, and one person on your side who can answer leads quickly.",
  },
];

export const adsLandingPages: AdsLandingPage[] = [
  {
    slug: "lead-generation",
    adGroup: "AG1 Lead Generation Agency",
    seoTitle: "Lead Generation Agency India | Plans From ₹50,000/Month | DisplayAvenue",
    seoDescription:
      "Sales-ready leads through Google Ads, Meta Ads and high-converting landing pages. Google Partner since 2018. Call or WhatsApp 9222 122333.",
    eyebrow: "Lead Generation Agency",
    headline: "Sales-Ready Leads Every Month, Not Junk Enquiries",
    subhead:
      "We build the full lead engine — ads, landing pages, tracking and follow-up — so your sales team spends time on buyers, not time-wasters.",
    whatsappText:
      "Hi DisplayAvenue, I want a lead generation plan for my business. Our monthly budget is ₹50,000+.",
    bestFor: [
      "B2B and B2C businesses with a sales team or owner who follows up fast",
      "Ticket sizes where one customer is worth ₹25,000 or more",
      "Businesses ready to invest ₹50,000+/month in management, plus ad spend",
    ],
    pains: [
      { title: "Leads that never pick up", text: "Form fills with fake numbers and people who were never interested." },
      { title: "Cost per lead keeps rising", text: "Budget goes up every month but sales do not follow." },
      { title: "No follow-up system", text: "Enquiries sit in inboxes and go cold before anyone calls back." },
      { title: "No idea what works", text: "Nobody can tell you which ad, keyword or page brought the customers who paid." },
    ],
    deliverables: [
      { title: "Lead campaigns", text: "Google Search, Meta lead and remarketing campaigns built around buyer intent." },
      { title: "Landing pages that qualify", text: "Pages that state price and fit up front, so only serious buyers enquire." },
      { title: "Instant lead alerts", text: "Every call, WhatsApp chat and form reaches your phone and CRM within seconds." },
      { title: "Lead quality loop", text: "We mark qualified leads and feed them back to Google and Meta so they find more like them." },
      { title: "Follow-up workflow", text: "Call scripts, WhatsApp templates and reminders so no lead is missed." },
      { title: "Clear reporting", text: "Cost per lead and cost per qualified lead every week." },
    ],
    faqs: [
      {
        q: "What if the leads are fake or irrelevant?",
        a: "We use qualifying questions, verified phone fields and negative keywords to filter junk, and we review lead quality with you every week to tighten targeting.",
      },
      {
        q: "Will the leads be shared with other businesses?",
        a: "Never. Unlike portals, every lead comes from your own ads and goes only to you.",
      },
    ],
  },
  {
    slug: "performance-marketing",
    adGroup: "AG2 Google & Meta Ads Agency",
    seoTitle: "Google Ads & Meta Ads Agency India | Google Partner | DisplayAvenue",
    seoDescription:
      "Certified team managing Google Ads and Meta Ads daily, with full call, WhatsApp and lead tracking. Plans from ₹50,000/month + ad spend.",
    eyebrow: "Google & Meta Ads Agency",
    headline: "Google & Meta Ads Run Daily by a Certified Team",
    subhead:
      "Stop paying for clicks that never call. We manage your campaigns every day and move budget to the ads that bring real customers.",
    whatsappText:
      "Hi DisplayAvenue, I want my Google / Meta ads managed. Our management budget is ₹50,000+/month.",
    bestFor: [
      "Businesses spending (or ready to spend) ₹30,000+/month on ads",
      "Owners unhappy with an agency or freelancer who never reports",
      "Brands that want Google and Meta working together",
    ],
    pains: [
      { title: "Wasted ad spend", text: "Broad keywords and wrong audiences eat budget with nothing to show." },
      { title: "No reporting", text: "You get screenshots of clicks, not answers about calls and sales." },
      { title: "Broken tracking", text: "Calls and WhatsApp chats are not counted, so Google optimises blindly." },
      { title: "Tired creatives", text: "The same ads run for months and results slowly drop." },
    ],
    deliverables: [
      { title: "Account audit & rebuild", text: "Structure, keywords, audiences and negatives cleaned up in week one." },
      { title: "Full conversion tracking", text: "Calls, WhatsApp clicks, forms and qualified leads tracked in Google Ads and Meta." },
      { title: "Daily management", text: "Bids, search terms, budgets and placements checked every working day." },
      { title: "Fresh creatives", text: "New ad copy, images and reels every month, tested against each other." },
      { title: "Landing page optimisation", text: "Page speed, copy and forms tuned to lift conversion rate." },
      { title: "Monthly strategy review", text: "What worked, what we cut and where the next rupee should go." },
    ],
    faqs: [
      {
        q: "Can you take over my existing ad account?",
        a: "Yes. We audit it first, keep everything that is working, and fix the rest without losing your account history.",
      },
      {
        q: "Which platforms do you manage?",
        a: "Google Search, Performance Max, YouTube, Meta (Facebook & Instagram) and LinkedIn. We recommend the mix that fits your buyers.",
      },
    ],
  },
  {
    slug: "growth-partner",
    adGroup: "AG3 Full-Service Digital Agency / AG4 Social Media",
    seoTitle: "Full-Service Digital Marketing Agency India | DisplayAvenue Growth Partner",
    seoDescription:
      "One team for ads, SEO, social media, website and leads. Replace multiple freelancers with one accountable growth partner. From ₹50,000/month.",
    eyebrow: "Full-Service Digital Marketing",
    headline: "Your Complete Outsourced Growth Team",
    subhead:
      "Strategy, ads, social media, SEO, website and lead management under one roof — with one person accountable for results.",
    whatsappText:
      "Hi DisplayAvenue, I'm looking for a full-service digital marketing partner. Our monthly budget is ₹50,000+.",
    bestFor: [
      "Growing brands managing 3–4 freelancers or vendors today",
      "Businesses without an in-house marketing team",
      "Owners who want one monthly plan and one point of contact",
    ],
    pains: [
      { title: "Too many vendors", text: "A designer, an ads person, an SEO freelancer — and nobody owns the result." },
      { title: "No strategy", text: "Posts go out and ads run, but there is no plan connecting them to sales." },
      { title: "Inconsistent brand", text: "Website, social and ads all look and sound different." },
      { title: "Growth has stalled", text: "The same tactics have stopped working and you need a fresh direction." },
    ],
    deliverables: [
      { title: "Quarterly growth plan", text: "Goals, channels, budget split and monthly targets agreed with you." },
      { title: "Ads on every channel", text: "Google, Meta, YouTube and LinkedIn managed as one system." },
      { title: "Social media management", text: "Content calendar, posts, reels, shoots and community replies." },
      { title: "SEO & website", text: "Technical fixes, content, Google Business Profile and page speed." },
      { title: "Lead management", text: "CRM, lead alerts, follow-up templates and lead-quality reporting." },
      { title: "One accountable team", text: "Strategist, ads specialist, designer and account manager on your account." },
    ],
    faqs: [
      {
        q: "How do I switch from my current agency?",
        a: "We plan a smooth handover: account access, creative files and tracking are moved over without pausing your campaigns.",
      },
      {
        q: "Is social media management included?",
        a: "Yes in the Scale and Growth Partner plans — posts, reels, captions and paid social. Shoots are included in Growth Partner.",
      },
    ],
  },
  {
    slug: "exporters",
    adGroup: "AG5 Manufacturers & Exporters",
    seoTitle: "Lead Generation for Manufacturers & Exporters | DisplayAvenue",
    seoDescription:
      "Get buyer, distributor and bulk-order enquiries from India and abroad with Google Ads, B2B SEO and export landing pages. From ₹50,000/month.",
    eyebrow: "Manufacturers & Exporters",
    headline: "Get Buyer & Distributor Enquiries From India and Abroad",
    subhead:
      "Stop depending on B2B portals where every lead is shared. We bring buyers directly to your own website with Google Ads, SEO and export-ready pages.",
    whatsappText:
      "Hi DisplayAvenue, I'm a manufacturer/exporter and want buyer enquiries. Our monthly budget is ₹50,000+.",
    bestFor: [
      "Manufacturers selling B2B in India or exporting",
      "Order values high enough that one buyer pays for months of marketing",
      "Companies with a sales or export team that replies within a day",
    ],
    pains: [
      { title: "Portal dependence", text: "IndiaMART and TradeIndia leads are shared with many competitors." },
      { title: "No global visibility", text: "Overseas buyers search Google and never find your company." },
      { title: "Weak website", text: "An old site with no product pages, certifications or enquiry flow." },
      { title: "Slow RFQ response", text: "Enquiries come in by email and get answered days later." },
    ],
    deliverables: [
      { title: "Export landing pages", text: "Product and capability pages with MOQ, certifications and RFQ form." },
      { title: "Google Ads by country", text: "Search campaigns for buyer keywords in your target export markets." },
      { title: "B2B SEO", text: "Product-category pages that rank for buyer searches in India and abroad." },
      { title: "LinkedIn outreach ads", text: "Reach procurement heads, importers and distributors." },
      { title: "Trade-show remarketing", text: "Stay in front of buyers who visited your site or met you at expos." },
      { title: "RFQ workflow", text: "Instant WhatsApp/email alerts and reply templates for your sales team." },
    ],
    faqs: [
      {
        q: "Which countries can you target?",
        a: "Any country where Google Ads runs. We usually start with 3–5 markets where your product already sells or has clear demand.",
      },
      {
        q: "Do you create multilingual pages?",
        a: "Yes, we can add pages in key buyer languages when a market justifies it.",
      },
    ],
  },
  {
    slug: "real-estate",
    adGroup: "AG6 Real Estate & Builders",
    seoTitle: "Real Estate Lead Generation for Builders & Developers | DisplayAvenue",
    seoDescription:
      "Exclusive site-visit leads for builders, developers and channel partners through Google Ads, Meta Ads and project micro-sites. From ₹50,000/month.",
    eyebrow: "Real Estate & Builders",
    headline: "Site-Visit Leads for Builders & Developers",
    subhead:
      "Exclusive buyer leads for your project — not shared portal leads — with ads, project micro-sites and site-visit tracking.",
    whatsappText:
      "Hi DisplayAvenue, I want site-visit leads for my real estate project. Our monthly budget is ₹50,000+.",
    bestFor: [
      "Builders and developers with an active or upcoming project",
      "Channel partners handling mandates",
      "Teams with a sales desk that calls back within an hour",
    ],
    pains: [
      { title: "Shared portal leads", text: "The same buyer is called by ten brokers before you reach them." },
      { title: "Low site visits", text: "Plenty of enquiries, very few people actually visit the site." },
      { title: "Ad rules", text: "RERA details, housing ad policies and approvals slow campaigns down." },
      { title: "Launch pressure", text: "A new tower or phase needs bookings fast, on a fixed timeline." },
    ],
    deliverables: [
      { title: "Project micro-sites", text: "Fast pages with floor plans, price range, amenities, location and RERA number." },
      { title: "Google & Meta campaigns", text: "Search, lead forms and remarketing targeted to real buyers." },
      { title: "Site-visit tracking", text: "Leads tagged from enquiry to site visit to booking in your CRM." },
      { title: "Launch campaigns", text: "Pre-launch, launch and sustenance phases planned on a timeline." },
      { title: "Creative production", text: "Walkthrough reels, renders and carousel ads." },
      { title: "Sales desk support", text: "Call scripts and WhatsApp follow-up templates for your team." },
    ],
    faqs: [
      {
        q: "Do you show the RERA number in ads?",
        a: "Yes. We include RERA registration details wherever required and follow Google and Meta housing ad policies.",
      },
      {
        q: "Can you run ads for multiple projects?",
        a: "Yes. Each project gets its own campaign, landing page and reporting so you can compare results.",
      },
    ],
  },
  {
    slug: "healthcare",
    adGroup: "AG7 Hospitals & Clinics",
    seoTitle: "Healthcare Marketing Agency for Hospitals & Clinics | DisplayAvenue",
    seoDescription:
      "More patient enquiries for hospitals, clinics and specialists with policy-safe Google Ads, Meta Ads, SEO and Google Business Profile. From ₹50,000/month.",
    eyebrow: "Hospitals & Clinics",
    headline: "More Patients for Your Hospital or Clinic",
    subhead:
      "Policy-safe Google and Meta campaigns, local SEO and reputation management that bring patient enquiries to your front desk.",
    whatsappText:
      "Hi DisplayAvenue, I want more patient enquiries for my hospital/clinic. Our monthly budget is ₹50,000+.",
    bestFor: [
      "Multi-speciality hospitals, specialist clinics and diagnostic centres",
      "Doctors building a personal brand in their city",
      "Clinics with a front desk that answers calls and WhatsApp quickly",
    ],
    pains: [
      { title: "Empty OPD slots", text: "Doctors are available but appointments are not filling up." },
      { title: "Aggregator dependence", text: "Paying booking apps for patients who search for you anyway." },
      { title: "Ad policy limits", text: "Healthcare ads get disapproved without the right wording and certifications." },
      { title: "Online reviews", text: "A few poor reviews hurt trust more than any ad can fix." },
    ],
    deliverables: [
      { title: "Speciality campaigns", text: "Google Search ads per treatment and speciality, in your catchment area." },
      { title: "Google Business Profile", text: "Optimised profiles, posts and review strategy for every branch." },
      { title: "Doctor branding", text: "Profile pages, educational reels and patient-friendly content." },
      { title: "Policy-safe ads", text: "Copy and landing pages written to meet Google and Meta healthcare policies." },
      { title: "Appointment tracking", text: "Calls and WhatsApp bookings tracked by speciality." },
      { title: "Local SEO", text: "Treatment pages that rank for searches like 'best [speciality] near me'." },
    ],
    faqs: [
      {
        q: "Are healthcare ads allowed on Google?",
        a: "Yes, for most services, as long as the wording and landing pages follow Google's healthcare policies. We handle that so your ads stay approved.",
      },
      {
        q: "Can you help with Google reviews?",
        a: "Yes. We set up a simple process to request reviews from happy patients and respond professionally to every review.",
      },
    ],
  },
];

export function getAdsLandingPage(slug: string | undefined) {
  return adsLandingPages.find((p) => p.slug === slug);
}
