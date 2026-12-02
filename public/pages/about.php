<?php
require_once __DIR__ . '/../../src/view.php';
gh_header(['title' => 'About Green Homes: Construction Division of Green Hill Group', 'active' => 'about']);
?>

<style>
.about-hero {
  padding: 84px 0 68px;
  background: var(--gh-bg-soft);
  border-bottom: 1px solid var(--gh-line);
  overflow-x: clip;
}

.about-hero h1 {
  font-size: clamp(2.1rem, 1.3rem + 3vw, 3.25rem);
  line-height: 1.12;
  margin-bottom: 20px;
  color: var(--gh-green-900);
}

.about-hero p.lead {
  font-size: 1.08rem;
  line-height: 1.65;
  color: var(--gh-ink-soft);
}

.about-img-box {
  border-radius: var(--gh-radius);
  overflow: hidden;
  border: 1px solid var(--gh-line);
  box-shadow: var(--gh-shadow-lg);
  aspect-ratio: 4 / 3;
  position: relative;
}

.about-img-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}

.about-img-box:hover img {
  transform: scale(1.03);
}

.heritage-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-top: 28px;
  padding-top: 24px;
  border-top: 1px solid var(--gh-line);
}

@media (max-width: 560px) {
  .heritage-stats {
    grid-template-columns: 1fr;
  }
}

.heritage-stat__val {
  font-family: var(--font-display);
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--gh-green-900);
  display: block;
  line-height: 1.1;
}

.heritage-stat__label {
  font-size: 0.78rem;
  font-weight: 600;
  color: var(--gh-muted);
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.approach-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 22px;
  max-width: 980px;
  margin: 0 auto;
}

@media (max-width: 768px) {
  .approach-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }
}

.approach-card {
  background: var(--gh-surface);
  border: 1px solid var(--gh-line);
  border-top: 3px solid var(--gh-green-900);
  border-radius: var(--gh-radius);
  padding: 28px;
  box-shadow: var(--gh-shadow-sm);
  transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
}

.approach-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--gh-shadow-md);
  border-top-color: var(--gh-gold);
}

.approach-card__icon {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: var(--gh-bg-soft);
  border: 1px solid var(--gh-line);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gh-green-800);
  margin-bottom: 16px;
}

.approach-card__icon svg {
  width: 22px;
  height: 22px;
  stroke: var(--gh-green-800);
  stroke-width: 2;
}

.approach-card h3 {
  font-family: var(--font-display);
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--gh-green-900);
  margin-bottom: 8px;
}

.approach-card p {
  font-size: 0.9rem;
  line-height: 1.6;
  color: var(--gh-ink-soft);
  margin: 0;
}

.about-cta {
  position: relative;
  padding: 108px 0;
  text-align: center;
  color: #ffffff;
  background: linear-gradient(rgba(var(--gh-hero-rgb), var(--gh-overlay-alpha)), rgba(var(--gh-deep-rgb), max(0.86, var(--gh-overlay-alpha)))), url('/assets/img/about-home-evening.jpg?v=2') center 40% / cover no-repeat;
  overflow: hidden;
  border-top: 3px solid var(--gh-green-500);
}

.about-cta h2 {
  color: #ffffff;
  font-family: var(--font-display);
  font-size: clamp(1.85rem, 1.2rem + 2.4vw, 2.85rem);
  line-height: 1.18;
  max-width: 720px;
  margin: 0 auto 18px;
}

.about-cta p.about-cta__lead {
  color: rgba(255, 255, 255, 0.88);
  font-size: 1.03rem;
  max-width: 660px;
  margin: 0 auto 20px;
  line-height: 1.65;
}

.about-cta__tagline {
  color: var(--gh-gold);
  font-size: 0.92rem;
  font-weight: 500;
  margin: 0 auto 36px;
  display: block;
}

.about-cta__tagline a {
  color: inherit;
  text-decoration: underline;
  font-weight: 700;
}

.about-cta .gh-btn--ghost {
  color: #ffffff;
  border-color: rgba(255, 255, 255, 0.52);
  background: transparent;
}

.about-cta .gh-btn--ghost:hover {
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  border-color: #ffffff;
}

@media (prefers-reduced-motion: reduce) {
  .about-img-box img,
  .approach-card {
    transition-property: color, background-color, border-color, box-shadow, opacity;
  }
}
</style>

<section class="about-hero">
  <div class="container">
    <div class="gh-grid gh-grid--2" style="align-items: center; gap: 52px;">
      <div class="reveal reveal-left">
        <span class="gh-eyebrow">Green Homes · Siliguri</span>
        <h1>From Land to Landmark.<br />We Build It All.</h1>
        <p class="lead">
          As the bespoke construction division of <a href="https://greenhillgroup.in" target="_blank" rel="noopener" style="font-weight:700; text-decoration: underline; text-underline-offset: 3px;">Green Hill Group</a>, we bring 15 years of trusted regional development experience directly to your private plot. You bring the vision; we handle architecture, statutory sanctions, and complete construction.
        </p>
      </div>
      <div class="reveal reveal-right">
        <div class="about-img-box">
          <img src="/assets/img/about-home-evening.jpg?v=1" alt="Turnkey custom villa architecture in Siliguri" style="object-position: center 65%;" />
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Heritage Section -->
<section class="gh-section">
  <div class="container">
    <div class="gh-grid gh-grid--2" style="gap: 52px; align-items: center;">
      <div class="about-img-box reveal reveal-left">
        <img src="/assets/img/about-home-daytime.jpg?v=1" alt="Modern residential home courtyard and exterior in North Bengal" loading="lazy" />
      </div>
      <div class="reveal reveal-right">
        <span class="gh-eyebrow">Development Track Record</span>
        <h2 style="margin-bottom: 18px;">15 Years of Trusted Building in North Bengal</h2>
        <p style="font-size: 0.98rem; line-height: 1.7;">
          Since <strong style="color: var(--gh-green-900);">2010</strong>, Green Hill Group has built <strong style="color: var(--gh-green-900);">10 major residential communities</strong> across the region, including <strong style="color: var(--gh-green-900);">Green Escape</strong>, <strong style="color: var(--gh-green-900);">Landmark Residency</strong>, and <strong style="color: var(--gh-green-900);">Green Aura</strong>.
        </p>
        <p style="font-size: 0.98rem; line-height: 1.7; margin-top: 14px;">
          With <strong style="color: var(--gh-green-900);">Green Homes</strong>, we bring that same engineering rigor to your private plot—bulk-procured materials, audited site execution, and one accountable team from foundation to keys.
        </p>
        <div class="heritage-stats">
          <div>
            <span class="heritage-stat__val">2010</span>
            <span class="heritage-stat__label">Founded</span>
          </div>
          <div>
            <span class="heritage-stat__val">10+</span>
            <span class="heritage-stat__label">Communities Built</span>
          </div>
          <div>
            <span class="heritage-stat__val">470+</span>
            <span class="heritage-stat__label">Checks Per Floor</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Approach Section -->
<section class="gh-section gh-section--soft">
  <div class="container">
    <div class="gh-section__head reveal reveal-up">
      <span class="gh-eyebrow">Our Approach</span>
      <h2>Built Around Your Needs</h2>
      <p>Every residence begins with understanding your plot and family, and concludes with enduring architectural craftsmanship.</p>
    </div>
    <div class="approach-grid reveal-stagger">
      <div class="approach-card">
        <div class="approach-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="5" r="2"/>
            <path d="m3.9 19.5 6.3-13"/>
            <path d="m20.1 19.5-6.3-13"/>
            <path d="M6.8 14h10.4"/>
          </svg>
        </div>
        <h3>Thoughtful Planning</h3>
        <p>Every setback, structural span, and daylight axis is engineered before excavation begins.</p>
      </div>

      <div class="approach-card">
        <div class="approach-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <h3>Dedicated Management</h3>
        <p>A single project engineer coordinates vetted crews, material testing, and daily on-site execution.</p>
      </div>

      <div class="approach-card">
        <div class="approach-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </div>
        <h3>Complete Transparency</h3>
        <p>Itemized per-sqft bills of materials, daily site photos, and milestone-verified payments.</p>
      </div>

      <div class="approach-card">
        <div class="approach-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <path d="m9 12 2 2 4-4"/>
          </svg>
        </div>
        <h3>Quality at Every Stage</h3>
        <p>470+ documented inspections per floor and a written 5-year structural warranty.</p>
      </div>
    </div>
  </div>
</section>

<!-- Closing CTA Section -->
<section class="about-cta">
  <div class="container reveal reveal-up">
    <h2>Build Your Dream Home, On Your Own Land</h2>
    <p class="about-cta__lead">
      Your land deserves more than just a structure: it deserves a home built with architectural passion, structural precision, and clear accountability.
    </p>
    <div class="about-cta__tagline">
      Green Homes by <a href="https://greenhillgroup.in" target="_blank" rel="noopener">Green Hill Group</a> · Building Landmarks Across North Bengal.
    </div>
    <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
      <a href="/estimator" class="gh-btn gh-btn--gold gh-btn--lg">Calculate Cost</a>
      <a href="/contact" class="gh-btn gh-btn--ghost gh-btn--lg">Talk to Us</a>
    </div>
  </div>
</section>

<?php gh_footer(); ?>
