<?php
/**
 * Home page. Redesigned layout: hero, proof stats, intro, what we offer, why buyers stay, industries, closing band.
 * The header and footer are shared with every other page.
 */
get_header();
$GLOBALS['cc_hide_final_cta'] = true; // the closing band below replaces the footer call-to-action on this page
$hm = fn($f) => 'wp-content/themes/competitive-choice/assets/images/' . $f;
$stats = [['23', 'YEARS'], ['24/7', 'RESPONSE'], ['9', 'COOPERATIVES'], ['42', 'CONTRACTS'], ['100%', 'WOMAN-OWNED'], ['GSA MAS', 'CONTRACT HOLDER']];
$certs = [['about/combined_sba.png', 'SBA WOSB and EDWOSB certified'], ['about/wbenc2.png', 'WBENC Women\'s Business Enterprise'], ['about/minority2.png', 'HMSDC minority supplier certified'], ['about/sctrca_2026.png', 'SCTRCA certified'], ['about/nctrca_2026.png', 'NCTRCA certified']];
$offer = [
    ['title' => 'SUPPLIES', 'icon' => 'Package Units & HVAC', 'image' => 'home-chemical-supplies.jpg', 'alt' => 'Specialty chemical jugs, drums and facility maintenance products on a warehouse floor', 'text' => 'Specialty chemicals, facility maintenance products, and project-specific MEP materials, selected for performance, continuity, and value.', 'link' => cc_url('products')],
    ['title' => 'SERVICES', 'icon' => 'Equipment Maintenance', 'image' => 'enzyme/band.jpg', 'alt' => 'Technician applying a drain maintenance treatment with a pump sprayer on a commercial kitchen floor drain', 'text' => 'Scheduled drain maintenance, odor control, air scenting, call center, and many more services that help facilities stay ahead of disruption.', 'link' => cc_url('services'), 'pos' => '78% center'],
    ['title' => 'FIRE SUPPRESSION', 'icon' => 'Fire & Safety', 'image' => 'home-pillar-fire.jpg', 'alt' => 'Responders in protective gear using an extinguisher on a lithium-ion battery fire', 'text' => 'FCL-X solutions for lithium-ion battery risk, supported by technical guidance.', 'link' => cc_link('/fire-suppression/')],
];
$why = [
    ['EASY BUYING FOR<br>PUBLIC AGENCIES', 'cart', ['Simplified purchasing', 'Cooperative contracts', 'Clear terms and pricing']],
    ['WE GO BEYOND<br>THE ORDER', 'bulb', ['Proactive maintenance', 'Scheduled service', 'Expert support']],
    ['WE HELP PREVENT<br>PROBLEMS.', 'shield', ['Practical solutions', 'Right products and services', 'Help keep operations on track']],
    ['YOU WORK WITH<br>REAL PEOPLE.', 'users', ['Responsive, U.S.-based team', 'People who understand our facility needs', 'Relationship-focused support']],
];
$why_icons = [
    'cart'   => '<circle cx="9" cy="20" r="1.4"></circle><circle cx="18" cy="20" r="1.4"></circle><path d="M2 3h3l2.7 12.4a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20.5 7H6"></path>',
    'bulb'   => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2V16h5v-.1c0-.8.4-1.5 1-2A6 6 0 0 0 12 3z"></path>',
    'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"></path><path d="m9 12 2 2 4-4"></path>',
    'users'  => '<circle cx="12" cy="8" r="2.6"></circle><circle cx="5.5" cy="10" r="2.1"></circle><circle cx="18.5" cy="10" r="2.1"></circle><path d="M7.5 19v-1.5A3.5 3.5 0 0 1 11 14h2a3.5 3.5 0 0 1 3.5 3.5V19M1.5 18.5V17a3 3 0 0 1 3-3M22.5 18.5V17a3 3 0 0 0-3-3"></path>',
];
?>
<main class="category-page hm-page">

  <section class="category-banner ez-banner hm-hero" aria-labelledby="hero-title">
    <img class="category-banner-photo" src="<?php echo esc_url(cc_img($hm('hm-hero.jpg'))); ?>" alt="Facility service technician installing a chemical dispenser in a commercial kitchen" width="1920" height="823" fetchpriority="high">
    <div class="site-container category-banner-content">
      <h1 id="hero-title">CRITICAL SUPPLIES &amp;<br>SERVICES FROM THE<br>COMPANY THAT <span class="hm-accent">PERFORMS</span></h1>
      <p class="category-lead">Chemical and construction supplies, recurring PM services &amp; chemical dispensing,<br>and the FCL-X fire suppression platform, delivered through one woman-owned,<br>certified, accountable partner. Shipping nationally.</p>
      <div class="category-actions">
        <a href="<?php echo esc_url(cc_url('contact')); ?>" class="<?php echo cc_btn(); ?>"><?php cc_page_e('hero.quote_label'); ?></a>
        <a href="<?php echo esc_url(cc_url('about')); ?>" class="<?php echo cc_btn('heroOutline', 'default', 'hm-about-btn'); ?>">ABOUT CCI</a>
      </div>
    </div>
  </section>

  <section class="hm-stats" aria-label="Competitive Choice at a glance"><div class="site-container"><ul>
    <?php foreach ($stats as $s) : ?><li><strong><?php echo esc_html($s[0]); ?></strong><span><?php echo esc_html($s[1]); ?></span></li><?php endforeach; ?>
  </ul></div></section>

  <section class="hm-intro" aria-labelledby="hm-intro-title"><div class="site-container hm-intro-grid">
    <div class="hm-intro-copy">
      <h2 id="hm-intro-title" class="hm-h2">YOUR BEST CHOICE.<br>YOUR COMPETITIVE CHOICE.</h2>
      <p>Competitive Choice Inc. supports critical infrastructure through specialty distribution, essential supply-chain delivery, and recurring facility services. We provide specialty chemicals, electrical components, preventive maintenance products, construction supplies, and fire-suppression solutions that help operators maintain safety, compliance, and operational continuity. Serving vital sectors, including water, energy, healthcare, education, and disaster response, we combine national capabilities with responsive, personalized service.</p>
      <blockquote class="hm-quote"><?php cc_page_e('face.text'); ?></blockquote>
      <ul class="hm-certs" aria-label="Certifications"><?php foreach ($certs as $c) : ?><li><img src="<?php echo esc_url(cc_img($hm($c[0]))); ?>" alt="<?php echo esc_attr($c[1]); ?>" height="56" loading="lazy" decoding="async"></li><?php endforeach; ?></ul>
    </div>
    <figure class="hm-intro-photo"><img src="<?php echo esc_url(cc_img($hm('hm-intro.jpg'))); ?>" alt="A woman in a navy polo and a man in a hard hat and safety vest reviewing a tablet in a warehouse" width="1200" height="900" loading="lazy" decoding="async"></figure>
  </div></section>

  <section class="hm-offer" aria-labelledby="hm-offer-title"><div class="site-container">
    <h2 id="hm-offer-title" class="hm-h2 is-light">WHAT WE OFFER</h2>
    <p class="hm-sub is-light">Delivering critical infrastructure solutions with certified expertise, premium products, and responsive service you can count on.</p>
    <div class="hm-offer-grid"><?php foreach ($offer as $o) : ?>
      <a class="hm-offer-card" href="<?php echo esc_url($o['link']); ?>">
        <img src="<?php echo esc_url(cc_img($hm($o['image']))); ?>" alt="<?php echo esc_attr($o['alt']); ?>" width="800" height="520" loading="lazy" decoding="async"<?php echo !empty($o['pos']) ? ' style="object-position:' . esc_attr($o['pos']) . '"' : ''; ?>>
        <div class="hm-offer-head"><?php echo cc_menu_icon($o['icon']); ?><h3><?php echo esc_html($o['title']); ?></h3></div>
        <div class="hm-offer-body"><p><?php echo esc_html($o['text']); ?></p><span class="hm-learn">LEARN MORE<?php echo cc_icon('arrow-right'); ?></span></div>
      </a>
    <?php endforeach; ?></div>
  </div></section>

  <section class="hm-why" aria-labelledby="hm-why-title"><div class="site-container">
    <p class="hm-kicker">THE COMPETITIVE CHOICE DIFFERENCE</p>
    <h2 id="hm-why-title" class="hm-h2">WHY BUYERS STAY WITH US</h2>
    <p class="hm-sub">A Partner in What&rsquo;s Next.</p>
    <div class="hm-why-grid"><?php foreach ($why as $w) : ?>
      <div class="hm-why-card"><span class="hm-why-icon"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $why_icons[$w[1]]; ?></svg></span>
        <h3><?php echo cc_html($w[0]); ?></h3>
        <ul><?php foreach ($w[2] as $li) : ?><li><?php echo cc_icon('check'); ?><span><?php echo esc_html($li); ?></span></li><?php endforeach; ?></ul></div>
    <?php endforeach; ?></div>
  </div></section>

  <section id="industries" class="hm-industries" aria-labelledby="hm-ind-title"><div class="site-container">
    <h2 id="hm-ind-title" class="hm-h2 has-rule">INDUSTRIES WE SERVE</h2>
    <p class="hm-sub-strong"><?php echo esc_html(cc_page('industries.heading')); ?>!</p>
    <p class="hm-sub"><?php cc_page_e('industries.description'); ?></p>
    <div class="hm-ind-grid"><?php foreach (cc_page_list('industries.items') as $i) : ?>
      <a href="<?php echo esc_url(cc_link($i['link'] ?? 'link:industries')); ?>"><strong><?php echo esc_html(cc_tc($i['title'] ?? '')); ?></strong><span><?php echo esc_html($i['text'] ?? ''); ?></span></a>
    <?php endforeach; ?></div>
    <div class="hm-center"><a href="<?php echo esc_url(cc_url('industries')); ?>" class="<?php echo cc_btn(); ?>"><?php cc_page_e('industries.button_label'); ?></a></div>
  </div></section>

  <section class="hm-cta" aria-labelledby="hm-cta-title">
    <img class="hm-cta-photo" src="<?php echo esc_url(cc_img($hm('hm-cta.jpg'))); ?>" alt="Two facility professionals reviewing a tablet in a commercial kitchen" width="1920" height="823" loading="lazy" decoding="async">
    <div class="site-container hm-cta-content">
      <h2 id="hm-cta-title" class="hm-h2 is-light">KEEP YOUR FACILITY PERFORMING</h2>
      <p>Tell us what you&rsquo;re managing, maintaining, or trying to prevent. We&rsquo;ll help you identify the right solution.</p>
      <span class="hm-rule" aria-hidden="true"></span>
      <a href="<?php echo esc_url(cc_url('contact')); ?>" class="<?php echo cc_btn('default', 'lg'); ?>">REQUEST A QUOTE<?php echo cc_icon('arrow-right'); ?></a>
    </div>
  </section>
</main>
<?php get_footer();
