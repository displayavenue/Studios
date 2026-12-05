import { useEffect, useMemo, useState, type RefObject } from "react";
import { Link, Navigate, useParams } from "react-router-dom";
import { useCms } from "../../cms/CmsProvider";
import { SEO } from "../../components/SEO";
import { useReveal } from "../../hooks/useReveal";
import { GrowthForm } from "../growth/GrowthForm";
import { captureGrowthAttribution } from "../growth/growthAttribution";
import { trackCtaClick, trackGrowthEvent } from "../growth/growthAnalytics";
import {
  adsCommonFaqs,
  adsPlans,
  adsProcess,
  adsTeam,
  adsTrust,
  getAdsLandingPage,
  type AdsLandingPage,
} from "./adsLandingData";
import "../growth/Growth.css";
import "./AdsLanding.css";

const CASE_IMAGES = [
  "/images/cases/vaidraj-seo.jpg",
  "/images/cases/bpg-ads.jpg",
  "/images/cases/royal-ecom.jpg",
  "/images/cases/island360.jpg",
];

const FALLBACK_DIGITS = "919222122333";

function digitsFromHref(href: string | undefined): string {
  const digits = String(href || "").replace(/\D/g, "");
  if (digits.length === 10) return `91${digits}`;
  return digits.length >= 11 ? digits : FALLBACK_DIGITS;
}

/** Router entry: /lp/:slug → the matching Google Ads landing page. */
export function AdsLanding() {
  const { slug } = useParams();
  const page = getAdsLandingPage(slug);
  if (!page) return <Navigate to="/growth" replace />;
  return <AdsLandingView key={page.slug} page={page} />;
}

function AdsLandingView({ page }: { page: AdsLandingPage }) {
  const { company, cases, googleReviews } = useCms();
  const revealRef = useReveal();
  const [openFaq, setOpenFaq] = useState<number | null>(0);
  const [planPref, setPlanPref] = useState("");
  const path = `/lp/${page.slug}`;

  const phoneHref = company.phoneHref || "tel:+919222122333";
  const phoneLabel = company.phone || "+91 9222 122333";
  const waDigits = digitsFromHref(company.whatsappHref || company.phoneHref);
  const waHref = `https://wa.me/${waDigits}?text=${encodeURIComponent(page.whatsappText)}`;

  const faqs = useMemo(() => [...page.faqs, ...adsCommonFaqs], [page.faqs]);

  useEffect(() => {
    captureGrowthAttribution();
    trackGrowthEvent("page_view", { landing_page: path, ad_group: page.adGroup });
    trackGrowthEvent("view_content", { content_name: `lp_${page.slug}` });

    const faqId = "ads-lp-faq-jsonld";
    document.getElementById(faqId)?.remove();
    const script = document.createElement("script");
    script.id = faqId;
    script.type = "application/ld+json";
    script.textContent = JSON.stringify({
      "@context": "https://schema.org",
      "@type": "FAQPage",
      mainEntity: faqs.map((item) => ({
        "@type": "Question",
        name: item.q,
        acceptedAnswer: { "@type": "Answer", text: item.a },
      })),
    });
    document.head.appendChild(script);
    return () => {
      document.getElementById(faqId)?.remove();
    };
  }, [path, page.adGroup, page.slug, faqs]);

  const syncedReviews =
    Boolean(googleReviews?.lastSyncedAt) && (googleReviews?.reviews?.length || 0) > 0
      ? googleReviews.reviews.filter((r) => (r.rating || 5) >= 4).slice(0, 3)
      : [];

  const caseCards = (cases || []).slice(0, 4).map((item, idx) => ({
    slug: item.slug,
    client: item.title?.split(" - ")[0] || item.title,
    industry: item.category || item.eyebrow || "Digital growth",
    summary: item.summary || item.headline || "",
    image: CASE_IMAGES[idx % CASE_IMAGES.length],
  }));

  const scrollToForm = (cta_text: string, cta_location: string, planId = "") => {
    if (planId) setPlanPref(planId);
    const { last } = captureGrowthAttribution();
    trackCtaClick({
      cta_text,
      cta_location,
      utm_source: last.utm_source,
      utm_campaign: last.utm_campaign,
    });
    document
      .getElementById("growth-form")
      ?.scrollIntoView({ behavior: "smooth", block: "start" });
  };

  const onCall = (location: string) =>
    trackGrowthEvent("phone_click", { cta_location: location, landing_page: path });
  const onWhatsApp = (location: string) =>
    trackGrowthEvent("whatsapp_click", { cta_location: location, landing_page: path });

  const ContactButtons = ({ location, light = false }: { location: string; light?: boolean }) => (
    <div className="ads-lp__actions">
      <a
        className="growth-btn growth-btn--primary"
        href={phoneHref}
        onClick={() => onCall(location)}
      >
        Call {phoneLabel}
      </a>
      <a
        className={`growth-btn ${light ? "growth-btn--ghost" : "growth-btn--outline"} ads-lp__wa`}
        href={waHref}
        target="_blank"
        rel="noreferrer"
        onClick={() => onWhatsApp(location)}
      >
        Chat on WhatsApp
      </a>
    </div>
  );

  return (
    <div className="growth-page is-hero-in ads-lp" ref={revealRef as RefObject<HTMLDivElement>}>
      <SEO
        title={page.seoTitle}
        description={page.seoDescription}
        path={path}
        image="/images/hero-agency-india.jpg"
        noindex
      />

      {/* Hero */}
      <section className="growth-hero ads-lp__hero">
        <div className="growth-hero__bg" aria-hidden />
        <div className="growth-wrap ads-lp__hero-grid">
          <div className="growth-hero__copy">
            <p className="growth-eyebrow">{page.eyebrow}</p>
            <h1>{page.headline}</h1>
            <p className="growth-hero__lead">{page.subhead}</p>
            <div className="growth-badge">Plans From ₹50,000/Month · Ad Spend Separate</div>
            <ContactButtons location="hero" />
            <button
              type="button"
              className="ads-lp__textlink"
              onClick={() => scrollToForm("Get My Growth Plan", "hero")}
            >
              Prefer a call back? Get your custom growth plan →
            </button>
            <ul className="ads-lp__trust" aria-label="Why trust DisplayAvenue">
              {adsTrust.map((t) => (
                <li key={t}>{t}</li>
              ))}
            </ul>
          </div>
          <figure className="ads-lp__hero-media">
            <img
              src="/images/hero-agency-india-768.webp"
              srcSet="/images/hero-agency-india-768.webp 768w, /images/hero-agency-india-1200.webp 1200w, /images/hero-agency-india-1536.webp 1536w"
              sizes="(max-width: 900px) 100vw, 46vw"
              alt="DisplayAvenue growth team planning a client campaign"
              width={1200}
              height={800}
              fetchPriority="high"
            />
          </figure>
        </div>
      </section>

      {/* Fit filter */}
      <section className="growth-section growth-section--ink">
        <div className="growth-wrap ads-lp__fit">
          <div className="reveal-up">
            <p className="growth-eyebrow light">Who this is for</p>
            <h2>Built for Businesses Ready to Invest in Growth</h2>
          </div>
          <div className="ads-lp__fit-grid">
            <div className="ads-lp__fit-card reveal-up">
              <h3>A great fit if you are</h3>
              <ul>
                {page.bestFor.map((item) => (
                  <li key={item}>{item}</li>
                ))}
              </ul>
            </div>
            <div className="ads-lp__fit-card ads-lp__fit-card--no reveal-up">
              <h3>Not the right fit if you need</h3>
              <ul>
                <li>A few social posts or a one-time ad setup</li>
                <li>Total marketing budgets under ₹50,000/month</li>
                <li>Guaranteed sales numbers on day one</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      {/* Problems + deliverables */}
      <section className="growth-section" id="services">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow">Problems we fix</p>
            <h2>Sound Familiar?</h2>
          </div>
          <div className="ads-lp__cards ads-lp__cards--4">
            {page.pains.map((p, idx) => (
              <article key={p.title} className="ads-lp__card reveal-up">
                <span className="ads-lp__num">0{idx + 1}</span>
                <h3>{p.title}</h3>
                <p>{p.text}</p>
              </article>
            ))}
          </div>

          <div className="reveal-up ads-lp__subhead">
            <p className="growth-eyebrow">What you get every month</p>
            <h2>Everything Needed to Turn Ad Spend Into Customers</h2>
          </div>
          <div className="ads-lp__cards ads-lp__cards--3">
            {page.deliverables.map((d) => (
              <article key={d.title} className="ads-lp__card ads-lp__card--tick reveal-up">
                <h3>{d.title}</h3>
                <p>{d.text}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* Process */}
      <section className="growth-section growth-section--soft" id="how-it-works">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow">How it works</p>
            <h2>From First Call to Live Campaigns in 14 Days</h2>
          </div>
          <ol className="ads-lp__steps">
            {adsProcess.map((s, idx) => (
              <li key={s.title} className="reveal-up">
                <span>{idx + 1}</span>
                <h3>{s.title}</h3>
                <p>{s.text}</p>
              </li>
            ))}
          </ol>
        </div>
      </section>

      {/* Pricing */}
      <section className="growth-section growth-section--pricing" id="pricing">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow">Investment</p>
            <h2>Plans From ₹50,000/Month</h2>
            <p className="growth-lede">
              Management fee shown below. Ad spend is paid directly to Google or Meta and
              is not included. GST extra.
            </p>
          </div>
          <div className="growth-pricing">
            {adsPlans.map((plan) => (
              <article
                key={plan.id}
                className={`growth-price ${plan.featured ? "is-featured" : ""} reveal-up`}
              >
                <h3>{plan.name}</h3>
                <div className="growth-price__amount">
                  <strong>{plan.price}</strong>
                  <span>{plan.period}</span>
                </div>
                <p>{plan.position}</p>
                <ul>
                  {plan.features.map((f) => (
                    <li key={f}>{f}</li>
                  ))}
                </ul>
                <button
                  type="button"
                  className="growth-btn growth-btn--primary"
                  onClick={() => scrollToForm(plan.cta, `pricing_${plan.id}`, plan.id)}
                >
                  {plan.cta} <span className="growth-btn__arrow">→</span>
                </button>
              </article>
            ))}
          </div>
          <p className="growth-price-note">
            Final scope is confirmed in your written growth plan before onboarding.
          </p>
        </div>
      </section>

      {/* Proof */}
      <section className="growth-section growth-section--dark-cases" id="cases">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow light">Our work</p>
            <h2>Trusted by Growing Brands Across India</h2>
            <p className="growth-lede light">
              Google Partner and Meta Business Partner since 2018, with 850+ projects
              delivered.
            </p>
          </div>
          {caseCards.length > 0 && (
            <div className="ads-lp__cases">
              {caseCards.map((c) => (
                <Link key={c.slug} to={`/case-studies/${c.slug}`} className="ads-lp__case reveal-up">
                  <img src={c.image} alt={`${c.client} project`} loading="lazy" width={120} height={90} />
                  <div>
                    <small>{c.industry}</small>
                    <strong>{c.client}</strong>
                    <p>{c.summary}</p>
                  </div>
                </Link>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Reviews */}
      <section className="growth-section growth-section--soft" id="reviews">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow">Google reviews</p>
            <h2>What Our Clients Say</h2>
          </div>
          {syncedReviews.length > 0 ? (
            <div className="growth-reviews">
              {syncedReviews.map((r) => (
                <article key={`${r.author}-${r.relativeTime}`} className="growth-review">
                  <div className="growth-review__top">
                    <span className="growth-review__g">G</span>
                    <div>
                      <strong>{r.author}</strong>
                      <div className="growth-stars">
                        {"★".repeat(Math.max(0, Math.min(5, r.rating || 5)))}
                      </div>
                      <small>{r.relativeTime}</small>
                    </div>
                  </div>
                  <p>{r.text}</p>
                </article>
              ))}
            </div>
          ) : (
            <p className="growth-lede">
              Rated 4.9 on Google by businesses we work with.
            </p>
          )}
          {(googleReviews?.profileUrl || company.googleMaps?.profileUrl) && (
            <a
              className="growth-btn growth-btn--outline"
              href={googleReviews?.profileUrl || company.googleMaps?.profileUrl}
              target="_blank"
              rel="noreferrer"
            >
              Read all Google reviews
            </a>
          )}
        </div>
      </section>

      {/* Team */}
      <section className="growth-section">
        <div className="growth-wrap">
          <div className="reveal-up">
            <p className="growth-eyebrow">Your team</p>
            <h2>Four Specialists on Your Account</h2>
          </div>
          <div className="ads-lp__cards ads-lp__cards--4">
            {adsTeam.map((m) => (
              <article key={m.title} className="ads-lp__card reveal-up">
                <h3>{m.title}</h3>
                <p>{m.text}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* CTA band */}
      <section className="growth-section growth-section--cta-band">
        <div className="growth-wrap reveal-up">
          <h2>Talk to a Growth Expert Today</h2>
          <p>Calls answered 24/7. Free 30-minute strategy call, no obligation.</p>
          <ContactButtons location="cta_band" light />
        </div>
      </section>

      {/* Form */}
      <section className="growth-section growth-section--form">
        <div className="growth-wrap growth-wrap--form">
          <GrowthForm initialPlanId={planPref} landingPage={path} />
        </div>
      </section>

      {/* FAQ */}
      <section className="growth-section">
        <div className="growth-wrap growth-wrap--narrow">
          <h2 className="reveal-up">Frequently Asked Questions</h2>
          <div className="growth-faq">
            {faqs.map((item, idx) => {
              const open = openFaq === idx;
              return (
                <div key={item.q} className={`growth-faq__item ${open ? "is-open" : ""}`}>
                  <button
                    type="button"
                    aria-expanded={open}
                    onClick={() => setOpenFaq(open ? null : idx)}
                  >
                    {item.q}
                    <span aria-hidden>{open ? "−" : "+"}</span>
                  </button>
                  {open && <p>{item.a}</p>}
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* Office */}
      <section className="growth-section growth-section--soft">
        <div className="growth-wrap ads-lp__office reveal-up">
          <div>
            <p className="growth-eyebrow">Visit or call</p>
            <h2>DisplayAvenue, Mumbai</h2>
            <address>
              Office No. 44, D Wing, Shree Sharanam CHS, Unique Garden, Kanakia,
              <br />
              Mira Road East, Mumbai – 401107
            </address>
            <p>
              Phone & WhatsApp: <a href={phoneHref} onClick={() => onCall("office")}>{phoneLabel}</a>
              <br />
              Email: <a href="mailto:info@displayavenue.com">info@displayavenue.com</a>
            </p>
          </div>
          <ContactButtons location="office" />
        </div>
      </section>
    </div>
  );
}
