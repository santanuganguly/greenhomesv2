<?php
require_once __DIR__ . '/../../src/view.php';

$leadOk = false;
$leadError = null;
$leadName = $leadPhone = $leadCity = '';
$leadService = 'home';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'lead') {
    require_once dirname(__DIR__, 2) . '/src/csrf.php';
    csrf_verify($_POST['_csrf'] ?? null);
    $leadName = trim($_POST['name'] ?? '');
    $leadPhone = trim($_POST['phone'] ?? '');
    $leadCity = trim($_POST['city'] ?? '');
    $leadService = $_POST['service'] ?? 'home';
    $notes = trim($_POST['notes'] ?? '');
    if ($leadName === '' || $leadPhone === '' || $leadCity === '') {
        $leadError = 'Please fill in your name, phone, and city.';
    } else {
        require_once dirname(__DIR__, 2) . '/src/repo/quotes.php';
        require_once dirname(__DIR__, 2) . '/src/mail.php';
        $leadData = [
            'user_id' => null,
            'name' => $leadName,
            'email' => 'lead@webform.local',
            'phone' => $leadPhone,
            'city' => $leadCity,
            'service_type' => in_array($leadService, ['home','renovation','commercial'], true) ? $leadService : 'home',
            'plot_size' => null,
            'bhk_type' => null,
            'budget_band' => null,
            'package' => null,
            'estimate_low' => null,
            'estimate_high' => null,
            'notes' => $notes,
        ];
        $id = null;
        try {
            $id = quotes_create($leadData);
        } catch (PDOException $e) {
            error_log("Database connection failed for lead: " . $e->getMessage());
        }
        send_mail(
            (string) gh_env('GH_NOTIFY_TO', gh_env('GH_CONTACT_EMAIL', 'contact@thegreen.homes')),
            'New consultation request: ' . $leadName . ' (' . $leadCity . ')',
            '<p>New consultation request:</p><ul><li>Name: ' . htmlspecialchars($leadName) . '</li><li>Phone: ' . htmlspecialchars($leadPhone) . '</li><li>City: ' . htmlspecialchars($leadCity) . '</li><li>Service: ' . htmlspecialchars($leadService) . '</li><li>Notes: ' . nl2br(htmlspecialchars($notes)) . '</li></ul><p>Lead ID: ' . ($id ?: 'N/A') . '</p>',
            $leadPhone
        );
        require_once dirname(__DIR__, 2) . '/src/google_sheets.php';
        gh_sheets_log_lead_quote(array_merge($leadData, ['id' => $id]));
        $leadOk = true;
        $leadName = $leadPhone = $leadCity = '';
        $leadService = 'home';
    }
}

gh_header(['title' => 'Green Homes: Bespoke Turnkey Home Construction in Siliguri', 'active' => 'home', 'css' => 'home', 'transparent' => true]);
?>

<!-- Full-Bleed Architectural Hero -->
<section class="hero">
  <div class="hero__backdrop" aria-hidden="true">
    <img src="/assets/img/hero-villa.jpg?v=4" alt="" fetchpriority="high" />
  </div>
  <div class="hero__scrim" aria-hidden="true"></div>

  <div class="container hero__grid">
    <div class="reveal reveal-left">
      <span class="gh-eyebrow">Siliguri · North Bengal</span>
      <h1>Trusted Home Builders, <em>Crafted</em> for Generations</h1>
      <p class="lead">From bespoke architectural concepts and municipal sanctions to final key handover—we build enduring residences across North Bengal with locked per-sqft pricing and 470+ stage inspections.</p>

      <div class="hero__actions">
        <a href="/estimator" class="gh-btn gh-btn--gold gh-btn--lg">Estimate Build Cost</a>
        <a href="/services" class="gh-btn gh-btn--ghost gh-btn--lg">Explore Services</a>
      </div>

      <div class="hero__specs" aria-label="Core engineering guarantees">
        <div>
          <span class="hero__spec-label">Pricing</span>
          <span class="hero__spec-val">Locked from ₹1,950 / sqft</span>
        </div>
        <div>
          <span class="hero__spec-label">Quality Control</span>
          <span class="hero__spec-val">470+ Checks Per Floor</span>
        </div>
        <div>
          <span class="hero__spec-label">Protection</span>
          <span class="hero__spec-val">5-Year Structural Warranty</span>
        </div>
      </div>
    </div>

    <div class="hero__form-card reveal reveal-right" style="transition-delay: 0.1s;">
      <span class="hero__form-kicker">Turnkey Advisory</span>
      <h3>Request Site Consultation</h3>
      <p class="hero__form-sub">Same-day feasibility review and preliminary cost breakdown.</p>

      <form class="gh-form" method="post" action="/" aria-label="Hero site consultation request">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>" />
        <input type="hidden" name="form" value="lead" />

        <?php if ($leadOk): ?>
          <div class="gh-form__ok" role="status">Request received. A senior project manager will call you back.</div>
        <?php elseif ($leadError): ?>
          <div class="gh-form__error" role="alert"><?= htmlspecialchars($leadError) ?></div>
        <?php endif; ?>

        <div class="gh-field">
          <label for="hero-name">Full Name</label>
          <input id="hero-name" name="name" type="text" required autocomplete="name" enterkeyhint="next" value="<?= htmlspecialchars($leadName) ?>" placeholder="e.g. Ronit Sharma" />
        </div>

        <div class="gh-field">
          <label for="hero-phone">Phone Number</label>
          <input id="hero-phone" name="phone" type="tel" required autocomplete="tel" inputmode="tel" enterkeyhint="next" value="<?= htmlspecialchars($leadPhone) ?>" placeholder="+91 98765 43210" />
        </div>

        <div class="gh-field">
          <label for="hero-city">Plot Location (City / Town)</label>
          <input id="hero-city" name="city" type="text" required enterkeyhint="done" value="<?= htmlspecialchars($leadCity) ?>" placeholder="Siliguri, Jalpaiguri, Matigara..." />
        </div>

        <button class="gh-btn gh-btn--gold gh-btn--block gh-btn--lg" type="submit">Book Consultation</button>

        <p class="hero__form-note">Direct review by our senior civil engineering team. No cold calls.</p>
      </form>
    </div>
  </div>
</section>

<!-- Architectural Metrics Ledger -->
<section class="metrics-bar" aria-label="Key milestones and guarantees">
  <div class="container metrics-bar__grid reveal-stagger">
    <div class="metric-item">
      <span class="metric-item__val">2010</span>
      <span class="metric-item__label">Green Hill Group Heritage</span>
      <span class="metric-item__sub">15+ years of regional delivery</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__val">470+</span>
      <span class="metric-item__label">Quality Checkpoints</span>
      <span class="metric-item__sub">Documented &amp; photographed per floor</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__val">100%</span>
      <span class="metric-item__label">Fixed-Price Contract</span>
      <span class="metric-item__sub">Line-item bill of materials upfront</span>
    </div>
    <div class="metric-item">
      <span class="metric-item__val">5 Years</span>
      <span class="metric-item__label">Written Structural Warranty</span>
      <span class="metric-item__sub">Backed by milestone accountability</span>
    </div>
  </div>
</section>

<!-- Modern Asymmetric Bento Services Section -->
<section class="gh-section" id="services">
  <div class="container">
    <div class="gh-section__head reveal reveal-up">
      <span class="gh-eyebrow">Practice Areas</span>
      <h2>Complete Construction Solutions for Every Need</h2>
      <p>Custom residences, thoughtful structural renovations, and commercial spaces—delivered under one engineering roof.</p>
    </div>

    <div class="bento-services reveal-stagger">
      <a href="/services#home" class="bento-card bento-card--feature">
        <div class="bento-card__img">
          <img src="/assets/img/service-home-construction.jpg?v=2" alt="Custom residential villa built in North Bengal" loading="lazy" />
        </div>
        <div class="bento-card__scrim" aria-hidden="true"></div>
        <div class="bento-card__top">
          <span class="bento-card__index">01</span>
          <span class="bento-card__tag">Flagship Turnkey</span>
        </div>
        <div class="bento-card__body">
          <h3>Home Construction</h3>
          <p>Bespoke villas, duplexes, and independent bungalows priced per square foot with a dedicated project engineer from site survey and SMC/SJDA approvals to key handover.</p>
          <span class="bento-card__cta">Explore home builds</span>
        </div>
      </a>

      <a href="/services#renovation" class="bento-card">
        <div class="bento-card__img">
          <img src="/assets/img/service-renovation.jpg?v=2" alt="Modern residential kitchen renovation and structural remodeling" loading="lazy" />
        </div>
        <div class="bento-card__scrim" aria-hidden="true"></div>
        <div class="bento-card__top">
          <span class="bento-card__index">02</span>
          <span class="bento-card__tag">Remodeling</span>
        </div>
        <div class="bento-card__body">
          <h3>Renovation &amp; Expansion</h3>
          <p>Vertical floor additions, structural strengthening, and modern interior upgrades managed seamlessly.</p>
          <span class="bento-card__cta">Plan a renovation</span>
        </div>
      </a>

      <a href="/services#commercial" class="bento-card">
        <div class="bento-card__img">
          <img src="/assets/img/service-commercial.jpg?v=2" alt="Corporate office and commercial interior construction" loading="lazy" />
        </div>
        <div class="bento-card__scrim" aria-hidden="true"></div>
        <div class="bento-card__top">
          <span class="bento-card__index">03</span>
          <span class="bento-card__tag">Commercial</span>
        </div>
        <div class="bento-card__body">
          <h3>Commercial Construction</h3>
          <p>Offices, clinics, and retail spaces built to West Bengal building &amp; fire bylaws on locked timelines.</p>
          <span class="bento-card__cta">Review commercial work</span>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- Why Green Homes Section (Unified Hairline Architectural Grid) -->
<section class="gh-section gh-section--soft">
  <div class="container">
    <div class="gh-section__head reveal reveal-up">
      <span class="gh-eyebrow">Why Green Homes</span>
      <h2>Built on four promises</h2>
      <p>Institutional engineering discipline from Green Hill Group—clear costs, daily site transparency, and zero guesswork.</p>
    </div>

    <div class="pillars-grid reveal-stagger">
      <div class="pillar-cell">
        <div class="pillar-cell__top">
          <span class="pillar-cell__num">01</span>
          <div class="pillar-cell__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
        </div>
        <h3>Transparent pricing</h3>
        <p>Per-sqft rates and a complete bill of materials up front. No surprise change orders, ever.</p>
      </div>

      <div class="pillar-cell">
        <div class="pillar-cell__top">
          <span class="pillar-cell__num">02</span>
          <div class="pillar-cell__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <path d="m9 12 2 2 4-4"/>
            </svg>
          </div>
        </div>
        <h3>Quality at every stage</h3>
        <p>470+ documented quality checks per floor, with photos and sign-offs in your dashboard.</p>
      </div>

      <div class="pillar-cell">
        <div class="pillar-cell__top">
          <span class="pillar-cell__num">03</span>
          <div class="pillar-cell__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
              <polyline points="16 7 22 7 22 13"/>
            </svg>
          </div>
        </div>
        <h3>On-time handover</h3>
        <p>Milestone-tracked schedule with daily site photos. Delays trigger credit, not excuses.</p>
      </div>

      <div class="pillar-cell">
        <div class="pillar-cell__top">
          <span class="pillar-cell__num">04</span>
          <div class="pillar-cell__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
        </div>
        <h3>5 years warranty</h3>
        <p>Complete peace of mind with a comprehensive 5-year warranty on structure and workmanship.</p>
      </div>
    </div>
  </div>
</section>

<!-- Transparent Packages Overview -->
<section class="gh-section" id="packages">
  <div class="container">
    <div class="gh-section__head reveal reveal-up">
      <span class="gh-eyebrow">Specifications &amp; Rates</span>
      <h2>Four Tailored Construction Packages</h2>
      <p>Inclusive of GST, architectural drawings, structural engineering, materials, labor, and dedicated project supervision.</p>
    </div>
    <div class="pkg-grid reveal-stagger">
      <div class="pkg-card">
        <span class="pkg-card__tier">Essential</span>
        <h3>Essential Plan</h3>
        <div class="pkg-card__price">₹1,950 <span>/ sqft</span></div>
        <ul>
          <li>Reliable &amp; functional specification</li>
          <li>Standard brick, sand &amp; cement</li>
          <li>Complete structural &amp; MEP scope</li>
        </ul>
        <a href="/estimator?package=essential" class="gh-btn gh-btn--ghost gh-btn--sm">Estimate Essential</a>
      </div>
      <div class="pkg-card pkg-card--featured">
        <span class="pkg-card__tier">Most Popular</span>
        <h3>Comfort Plan</h3>
        <div class="pkg-card__price">₹2,100 <span>/ sqft</span></div>
        <ul>
          <li>Balanced design &amp; elevated finishes</li>
          <li>Premium sand, cement &amp; Fe550 steel</li>
          <li>470+ floor quality checks included</li>
        </ul>
        <a href="/estimator?package=comfort" class="gh-btn gh-btn--gold gh-btn--sm">Estimate Comfort</a>
      </div>
      <div class="pkg-card">
        <span class="pkg-card__tier">Elevated</span>
        <h3>Elegance Plan</h3>
        <div class="pkg-card__price">₹2,250 <span>/ sqft</span></div>
        <ul>
          <li>Stylish architectural finish palette</li>
          <li>Full modular kitchen &amp; chimney</li>
          <li>Designer sanitary &amp; tile upgrades</li>
        </ul>
        <a href="/estimator?package=elegance" class="gh-btn gh-btn--ghost gh-btn--sm">Estimate Elegance</a>
      </div>
      <div class="pkg-card">
        <span class="pkg-card__tier">Bespoke</span>
        <h3>Signature Plan</h3>
        <div class="pkg-card__price">₹2,500 <span>/ sqft</span></div>
        <ul>
          <li>Flagship luxury architectural finishes</li>
          <li>Smart home automation &amp; fittings</li>
          <li>Dedicated senior design director</li>
        </ul>
        <a href="/estimator?package=signature" class="gh-btn gh-btn--ghost gh-btn--sm">Estimate Signature</a>
      </div>
    </div>
  </div>
</section>

<!-- Process Overview Section -->
<section class="gh-section gh-section--soft">
  <div class="container">
    <div class="gh-section__head reveal reveal-up">
      <span class="gh-eyebrow">Blueprint Process</span>
      <h2>From first call to keys in your hand</h2>
      <p>Six disciplined steps. Zero ambiguity. <a href="/how-it-works" style="color: var(--gh-green-800); font-weight: 700; text-decoration: underline; text-underline-offset: 4px;">Explore full deliverables &rarr;</a></p>
    </div>

    <div class="home-process-grid reveal-stagger">
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 01</span>
          <span class="home-step__num">01</span>
        </div>
        <h3>Share your requirement</h3>
        <p>Tell us your plot, budget, and timeline, over a 20-minute call or the form below.</p>
      </div>
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 02</span>
          <span class="home-step__num">02</span>
        </div>
        <h3>Site visit &amp; design</h3>
        <p>Our architect visits, measures, and prepares 2D/3D plans for your approval.</p>
      </div>
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 03</span>
          <span class="home-step__num">03</span>
        </div>
        <h3>Fixed-price contract</h3>
        <p>You get a per-sqft quote, a milestone schedule, and a single project manager.</p>
      </div>
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 04</span>
          <span class="home-step__num">04</span>
        </div>
        <h3>Construction</h3>
        <p>Daily site photos, weekly quality-check reports, milestone-based payments.</p>
      </div>
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 05</span>
          <span class="home-step__num">05</span>
        </div>
        <h3>Quality audit</h3>
        <p>Independent 470+ checkpoint audit before handover. Snags fixed at our cost.</p>
      </div>
      <div class="home-step">
        <div class="home-step__top">
          <span class="home-step__tag">Phase 06</span>
          <span class="home-step__num">06</span>
        </div>
        <h3>Move in</h3>
        <p>Keys, manuals, and a comprehensive 5-year structural warranty.</p>
      </div>
    </div>
  </div>
</section>

<!-- Editorial Split FAQ Section -->
<section class="gh-section">
  <div class="container faq-layout">
    <div class="faq-intro reveal reveal-left">
      <span class="gh-eyebrow">FAQ</span>
      <h2>Common questions, answered</h2>
      <p>Everything homeowners ask before locking a turnkey construction contract in Siliguri or the hills.</p>
      <a href="/contact" class="gh-btn gh-btn--primary">Ask an Engineer Directly</a>
    </div>

    <div class="faq reveal reveal-right" style="transition-delay: 0.08s;">
      <details open>
        <summary>What is included in a per-sqft quote?</summary>
        <p>Everything: design, materials, labor, plumbing &amp; electrical, doors &amp; windows, finishes, and project management. We send a line-item breakdown with your contract so you can see exactly what you are paying for.</p>
      </details>
      <details>
        <summary>Do I need to have an architectural plan ready before contacting Green Homes?</summary>
        <p>No. Green Homes can help you with the planning and design process, subject to the agreed scope of services.</p>
      </details>
      <details>
        <summary>How are payments structured?</summary>
        <p>Milestone-based: a small booking amount, then payments tied to foundation, plinth, lintel, slab, and handover. We do not ask for large advances.</p>
      </details>
      <details>
        <summary>Do you handle permits and approvals?</summary>
        <p>Yes, building permits, municipal drawings, and structural-engineer certification. We work with your local body in Siliguri, Jalpaiguri, and Darjeeling district.</p>
      </details>
      <details>
        <summary>What about quality checks?</summary>
        <p>470+ checks per floor: concrete grade, steel binding, plumbing pressure, electrical continuity, waterproofing, and finish. Every check is photographed and uploaded to your dashboard.</p>
      </details>
      <details>
        <summary>How long does a typical home take?</summary>
        <p>A 2,000 sqft home in our Comfort package typically takes 7 to 9 months from breaking ground, weather permitting. Your contract states a guaranteed handover date with delay credits.</p>
      </details>
      <details>
        <summary>Can I supply my own materials?</summary>
        <p>Yes, with our quality team signing off on each batch. We will adjust your contract accordingly. Most clients prefer our supply chain, as it is usually 8 to 12% cheaper than buying retail.</p>
      </details>
      <details>
        <summary>What warranty do you offer?</summary>
        <p>A 5-year warranty on structure and workmanship, along with manufacturer warranties on hardware and fittings, all transferable.</p>
      </details>
      <details>
        <summary>Do you work outside Siliguri?</summary>
        <p>Yes, across North Bengal: Jalpaiguri, Malbazar, Alipurduar, Darjeeling, Kurseong, Kalimpong, and the Dooars. Travel is included in contracts above 1,800 sqft.</p>
      </details>
    </div>
  </div>
</section>

<!-- Deep Forest Blueprint Lead Request Section -->
<section class="lead-band" id="lead">
  <div class="container lead-band__grid">
    <div class="reveal reveal-left">
      <span class="gh-eyebrow">Consultation</span>
      <h2>Discuss your plot and construction goals with a project engineer.</h2>
      <p>Direct technical review. We evaluate your plot dimensions, setback bylaws, and provide preliminary feasibility estimates.</p>
      <ul class="lead-band__points">
        <li><span>✓</span> Fixed-price proposal delivered within 7 days of site inspection</li>
        <li><span>✓</span> Complimentary initial plot feasibility consultation</li>
        <li><span>✓</span> Direct guidance from a licensed civil engineer</li>
      </ul>
    </div>
    <form class="gh-form gh-card reveal reveal-right" style="transition-delay: 0.1s;" method="post" action="#lead" aria-label="Bottom project consultation form">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>" />
      <input type="hidden" name="form" value="lead" />
      <?php if ($leadOk): ?>
        <div class="gh-form__ok" role="status">Consultation request logged. We will reach out shortly.</div>
      <?php elseif ($leadError): ?>
        <div class="gh-form__error" role="alert"><?= htmlspecialchars($leadError) ?></div>
      <?php endif; ?>
      <div class="gh-form__row gh-form__row--2">
        <div class="gh-field">
          <label for="lh-name">Full Name</label>
          <input id="lh-name" name="name" type="text" required autocomplete="name" value="<?= htmlspecialchars($leadName) ?>" placeholder="Your name" />
        </div>
        <div class="gh-field">
          <label for="lh-phone">Phone Number</label>
          <input id="lh-phone" name="phone" type="tel" required autocomplete="tel" inputmode="tel" value="<?= htmlspecialchars($leadPhone) ?>" placeholder="+91 …" />
        </div>
      </div>
      <div class="gh-form__row gh-form__row--2">
        <div class="gh-field">
          <label for="lh-city">City / Area</label>
          <input id="lh-city" name="city" type="text" required value="<?= htmlspecialchars($leadCity) ?>" placeholder="Siliguri, Jalpaiguri…" />
        </div>
        <div class="gh-field">
          <label for="lh-service">Construction Type</label>
          <select id="lh-service" name="service">
            <option value="home" <?= $leadService === 'home' ? 'selected' : '' ?>>New Home Construction</option>
            <option value="renovation" <?= $leadService === 'renovation' ? 'selected' : '' ?>>Residential Renovation</option>
            <option value="commercial" <?= $leadService === 'commercial' ? 'selected' : '' ?>>Commercial Build</option>
          </select>
        </div>
      </div>
      <div class="gh-field">
        <label for="lh-notes">Project Details (Optional)</label>
        <textarea id="lh-notes" name="notes" placeholder="Plot area, intended BHK, approximate timeline..."></textarea>
      </div>
      <button class="gh-btn gh-btn--gold gh-btn--block gh-btn--lg" type="submit">Submit Request</button>
    </form>
  </div>
</section>

<?php gh_footer(); ?>
