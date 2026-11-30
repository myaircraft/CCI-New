<?php
/**
 * Home page, built to the supplied design (HomePageDesign2). Header and footer are shared with every other page.
 * Sizes in style.css use --pt, one point of the 864pt-wide design, so the page scales as the design does.
 */
get_header();
$GLOBALS['cc_hide_final_cta'] = true; // the closing band below is the design's call-to-action
$hm = fn($f) => cc_img('wp-content/themes/competitive-choice/assets/images/' . $f);
$stats = [['23', 'YEARS'], ['24/7', 'RESPONSE'], ['9', 'COOPERATIVES'], ['42', 'CONTRACTS'], ['100%', 'WOMAN-OWNED'], ['GSA MAS', 'CONTRACT HOLDER']];
$certs = [['sbe', 'Small Business Enterprise certified', 308, 306], ['houston', 'City of Houston certified', 293, 292], ['women', 'Women Owned certified', 459, 197], ['sctrca', 'SCTRCA certified', 248, 241], ['nctrca', 'NCTRCA certified', 375, 268]];
$offer = [
    ['SUPPLIES', 'supplies', 'Specialty chemicals, facility maintenance products, and project-specific MEP materials, selected for performance, continuity, and value.', cc_url('products'), 'Specialty chemical jugs, pails and a drum on a warehouse floor'],
    ['SERVICES', 'services', 'Scheduled drain maintenance, odor control, air scenting, call center, and many more services that help facilities stay ahead of disruption.', cc_url('services'), 'Technician applying a drain treatment with a pump sprayer'],
    ['FIRE SUPPRESSION', 'fire', 'FCL-X solutions for lithium-ion battery risk, supported by technical guidance.', cc_link('/fire-suppression/'), 'Firefighter with an FCL-X extinguisher at a vehicle battery fire'],
];
$why = [
    ['cart', 'EASY BUYING FOR<br>PUBLIC AGENCIES', ['Simplified purchasing', 'Cooperative contracts', 'Clear terms and pricing']],
    ['bulb', 'WE GO BEYOND<br>THE ORDER', ['Proactive maintenance', 'Scheduled service', 'Expert support']],
    ['shield', 'WE HELP PREVENT<br>PROBLEMS.', ['Practical solutions', 'Right products and services', 'Help keep operations on track']],
    ['users', 'YOU WORK WITH<br>REAL PEOPLE.', ['Responsive, U.S-based team', 'People who understand our facility needs', 'Relationship-focused support']],
];
$arrow = '<svg class="hm-arrow" viewBox="0 0 26 10" aria-hidden="true"><path d="M1 5h23M20 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>
<noscript><style>.hm-page [data-typewriter]{visibility:visible!important}</style></noscript>
<main class="hm-page">

  <section class="hm-hero" aria-labelledby="hero-title">
    <img class="hm-hero-photo" src="<?php echo esc_url($hm('hm-hero.jpg')); ?>" alt="Facility service technician installing a chemical dispenser in a commercial kitchen" width="1524" height="448" fetchpriority="high">
    <div class="hm-hero-copy">
      <h1 id="hero-title" data-typewriter>CRITICAL SUPPLIES &amp;<br>SERVICES FROM THE<br>COMPANY THAT <span>PERFORMS</span></h1>
      <p>Chemical and construction supplies, recurring PM services &amp; chemical dispensing, and the FCL-X fire suppression platform, delivered through one woman-owned, certified, accountable partner. Shipping nationally.</p>
      <div class="hm-hero-actions">
        <a href="<?php echo esc_url(cc_url('contact')); ?>" class="hm-btn is-yellow">REQUEST A QUOTE</a>
        <a href="<?php echo esc_url(cc_url('about')); ?>" class="hm-btn is-white">ABOUT CCI</a>
      </div>
    </div>
  </section>

  <section class="hm-stats" aria-label="Competitive Choice at a glance"><ul>
    <?php foreach ($stats as $s) : ?><li><strong<?php echo $s[0] !== 'GSA MAS' ? ' data-count="' . esc_attr($s[0]) . '"' : ''; ?>><?php echo esc_html($s[0]); ?></strong><span><?php echo esc_html($s[1]); ?></span></li><?php endforeach; ?>
  </ul></section>

  <section class="hm-intro" aria-labelledby="hm-intro-title">
    <div class="hm-intro-copy">
      <h2 id="hm-intro-title">YOUR BEST CHOICE. YOUR<br>COMPETITIVE CHOICE.</h2>
      <p>Competitive Choice Inc. supports critical infrastructure through specialty distribution, essential supply-chain delivery, and recurring facility services.</p>
      <p>We provide specialty chemicals, electrical components, preventive maintenance products, construction supplies, and fire-suppression solutions that help operators maintain safety, compliance, and operational continuity. Serving vital sectors, including water, energy, healthcare, education, and disaster response, we combine national capabilities with responsive, personalized service.</p>
      <blockquote>&ldquo;A woman-owned Houston company that started in specialty chemicals in 2003.&rdquo;</blockquote>
      <ul class="hm-certs" aria-label="Certifications"><?php foreach ($certs as $c) : ?><li><img src="<?php echo esc_url($hm('hm-cert-' . $c[0] . '.png')); ?>" alt="<?php echo esc_attr($c[1]); ?>" width="<?php echo (int) $c[2]; ?>" height="<?php echo (int) $c[3]; ?>" style="width:calc(var(--pt)*<?php echo round($c[2] / 12, 2); ?>)" loading="lazy" decoding="async"></li><?php endforeach; ?></ul>
    </div>
    <figure><img src="<?php echo esc_url($hm('hm-intro.jpg')); ?>" alt="A woman in a navy polo and a man in a hard hat and safety vest reviewing a tablet in a warehouse" width="742" height="468" loading="lazy" decoding="async"></figure>
  </section>

  <section class="hm-offer" aria-labelledby="hm-offer-title">
    <img class="hm-offer-bg" src="<?php echo esc_url($hm('hm-offer-bg.jpg')); ?>" alt="" aria-hidden="true" width="1443" height="705" loading="lazy" decoding="async">
    <h2 id="hm-offer-title">WHAT WE OFFER</h2>
    <p class="hm-offer-sub">Delivering critical infrastructure solutions with certified expertise, premium products, and responsive service you can count on.</p>
    <div class="hm-offer-grid"><?php foreach ($offer as $o) : ?>
      <a class="hm-card" href="<?php echo esc_url($o[3]); ?>">
        <img class="hm-card-photo" src="<?php echo esc_url($hm('hm-card-' . $o[1] . '.jpg')); ?>" alt="<?php echo esc_attr($o[4]); ?>" width="381" height="189" loading="lazy" decoding="async">
        <div class="hm-card-head"><span class="hm-card-bar" aria-hidden="true"></span><div><img class="hm-card-icon" src="<?php echo esc_url($hm('hm-offer-icon-' . $o[1] . '.png')); ?>" alt="" aria-hidden="true" width="166" height="164"><h3><?php echo esc_html($o[0]); ?></h3></div></div>
        <div class="hm-card-body"><p><?php echo $o[2]; ?></p><span class="hm-learn">LEARN MORE<?php echo $arrow; ?></span></div>
      </a>
    <?php endforeach; ?></div>
  </section>

  <section class="hm-why" aria-labelledby="hm-why-title">
    <p class="hm-why-kicker">THE COMPETITIVE CHOICE DIFFERENCE</p>
    <h2 id="hm-why-title">WHY BUYERS STAY WITH US</h2>
    <p class="hm-why-sub">A Partner in What&rsquo;s Next.</p>
    <div class="hm-why-grid"><?php foreach ($why as $w) : ?>
      <div class="hm-why-card"><img src="<?php echo esc_url($hm('hm-why-' . $w[0] . '.png')); ?>" alt="" aria-hidden="true" width="265" height="265" loading="lazy" decoding="async">
        <h3><?php echo $w[1]; ?></h3>
        <ul><?php foreach ($w[2] as $li) : ?><li><?php echo cc_icon('check'); ?><span><?php echo esc_html($li); ?></span></li><?php endforeach; ?></ul></div>
    <?php endforeach; ?></div>
  </section>

  <section class="hm-ind" aria-labelledby="hm-ind-title">
    <h2 id="hm-ind-title">INDUSTRIES WE SERVE</h2>
    <p class="hm-ind-lead">Built Around the Places you Run!</p>
    <p class="hm-ind-sub">Different operations, the same standard: Do what we said we would do.</p>
    <div class="hm-ind-grid"><?php foreach (cc_page_list('industries.items') as $i) : ?>
      <a href="<?php echo esc_url(cc_link($i['link'] ?? 'link:industries')); ?>"><strong><?php echo esc_html(cc_tc($i['title'] ?? '')); ?></strong><span><?php echo esc_html($i['text'] ?? ''); ?></span></a>
    <?php endforeach; ?></div>
    <a href="<?php echo esc_url(cc_url('industries')); ?>" class="hm-btn is-yellow hm-ind-btn"><?php cc_page_e('industries.button_label'); ?></a>
  </section>

  <section class="hm-cta" aria-labelledby="hm-cta-title">
    <img class="hm-cta-photo" src="<?php echo esc_url($hm('hm-cta.jpg')); ?>" alt="Two facility professionals reviewing a tablet in a commercial kitchen" width="1886" height="456" loading="lazy" decoding="async">
    <div class="hm-cta-copy">
      <h2 id="hm-cta-title">KEEP YOUR FACILITY PERFORMING</h2>
      <p>Tell us what you&rsquo;re managing, maintaining, or trying to prevent. We&rsquo;ll help you identify the right solution.</p>
      <span class="hm-cta-rule" aria-hidden="true"></span>
      <a href="<?php echo esc_url(cc_url('contact')); ?>" class="hm-btn is-yellow">REQUEST A QUOTE<svg class="hm-arrow" viewBox="0 0 26 10" aria-hidden="true"><path d="M1 5h23M20 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    </div>
  </section>
</main>
<?php get_footer();
