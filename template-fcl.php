<?php
/**
 * Template Name: Fire Suppression Page
 *
 * Built to the supplied FCL-X design. Header and footer are shared with every other page.
 * Sizes in style.css use --pt, one point of the 864pt-wide design.
 */
get_header();
$img = fn($p) => esc_url(cc_img($p));
$check = '<svg class="fx-check" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#F9BB0C"/><path d="M4.4 8.3l2.4 2.4 4.8-5" fill="none" stroke="#151C33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>
<main class="fx-page">

  <section class="fx-hero" aria-labelledby="fx-title">
    <img src="<?php echo $img(cc_page('banner.image')); ?>" alt="<?php echo esc_attr(cc_page('banner.image_alt')); ?>" width="2500" height="938" fetchpriority="high">
    <div class="fx-hero-copy">
      <h1 id="fx-title"><?php echo cc_html(cc_page('banner.title')); ?></h1>
      <p><?php cc_page_e('banner.lead'); ?></p>
      <div class="fx-hero-btns"><?php foreach (cc_page_list('banner.buttons') as $b) : ?>
        <a class="fx-btn is-<?php echo esc_attr($b['style'] ?? 'yellow'); ?>" href="<?php echo esc_url(cc_link($b['link'] ?? '')); ?>"<?php echo !empty($b['external']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($b['label'] ?? ''); ?></a>
      <?php endforeach; ?></div>
    </div>
  </section>

  <section class="fx-why" aria-labelledby="fx-why-title">
    <h2 id="fx-why-title"><?php cc_page_e('why.title'); ?></h2>
    <p class="fx-sub"><?php echo cc_html(cc_page('why.description')); ?></p>
    <div class="fx-why-grid"><?php foreach (cc_page_list('why.items') as $it) : ?>
      <article class="fx-why-card"><img src="<?php echo $img($it['icon'] ?? ''); ?>" alt="" aria-hidden="true" width="167" height="167" loading="lazy" decoding="async"><div><h3><?php echo cc_html($it['title'] ?? ''); ?></h3><p><?php echo esc_html($it['text'] ?? ''); ?></p></div></article>
    <?php endforeach; ?></div>
  </section>

  <section class="fx-how" aria-labelledby="fx-how-title">
    <img class="fx-how-bg" src="<?php echo $img(cc_page('how.image')); ?>" alt="" aria-hidden="true" width="2500" height="729" loading="lazy" decoding="async">
    <h2 id="fx-how-title"><?php cc_page_e('how.title'); ?></h2>
    <ol class="fx-steps"><?php foreach (cc_page_list('how.items') as $st) : ?>
      <li><div class="fx-step-top"><span class="fx-num" aria-hidden="true"><?php echo esc_html($st['num'] ?? ''); ?></span><img src="<?php echo $img($st['icon'] ?? ''); ?>" alt="" aria-hidden="true" width="167" height="167" loading="lazy" decoding="async"></div>
        <h3><?php echo esc_html($st['title'] ?? ''); ?></h3><p><?php echo esc_html($st['text'] ?? ''); ?></p></li>
    <?php endforeach; ?></ol>
  </section>

  <section class="fx-built" aria-labelledby="fx-built-title">
    <div class="fx-built-copy">
      <h2 id="fx-built-title"><?php echo cc_html(cc_page('built.title')); ?></h2>
      <p><?php cc_page_e('built.text'); ?></p>
      <ul><?php foreach (cc_page_list('built.lines') as $l) : ?><li><?php echo $check; ?><span><?php echo esc_html($l); ?></span></li><?php endforeach; ?></ul>
    </div>
    <figure><img src="<?php echo $img(cc_page('built.image')); ?>" alt="<?php echo esc_attr(cc_page('built.image_alt')); ?>" width="400" height="225" loading="lazy" decoding="async"></figure>
  </section>

  <section class="fx-ind" aria-labelledby="fx-ind-title">
    <h2 id="fx-ind-title"><?php cc_page_e('industries.title'); ?></h2>
    <ul class="fx-ind-grid"><?php foreach (cc_page_list('industries.items') as $it) : ?>
      <li><span class="fx-ico<?php echo strpos($it['icon'] ?? '', 'fcl-ev') !== false ? ' is-wide' : ''; ?>"><img src="<?php echo $img($it['icon'] ?? ''); ?>" alt="" aria-hidden="true" width="136" height="136" loading="lazy" decoding="async"></span><span class="fx-ind-label"><?php echo cc_html($it['title'] ?? ''); ?></span></li>
    <?php endforeach; ?></ul>
  </section>

  <section class="fx-products" aria-labelledby="fx-prod-title">
    <h2 id="fx-prod-title"><?php cc_page_e('products.title'); ?></h2>
    <p class="fx-sub"><?php cc_page_e('products.description'); ?></p>
    <div class="fx-prod-grid"><?php foreach (cc_page_list('products.items') as $p) : ?>
      <article class="fx-prod"><h3><?php echo esc_html($p['title'] ?? ''); ?></h3>
        <img src="<?php echo $img($p['image'] ?? ''); ?>" alt="<?php echo esc_attr($p['title'] ?? ''); ?>" width="584" height="375" loading="lazy" decoding="async">
        <p><?php echo esc_html($p['text'] ?? ''); ?></p>
        <a class="fx-btn is-yellow" href="<?php echo esc_url(cc_link($p['link'] ?? '')); ?>"<?php echo !empty($p['external']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($p['label'] ?? 'SHOP NOW'); ?></a></article>
    <?php endforeach; ?></div>
  </section>

  <?php if (cc_page_has('faq.items')) : ?>
  <section class="ez-section ez-faq" aria-labelledby="faq-title" id="faq">
    <div class="site-container ez-faq-grid">
      <div class="ez-faq-intro"><p class="ez-kicker">FREQUENTLY ASKED QUESTIONS</p><h2 id="faq-title" class="ez-title"><?php echo cc_html(cc_page('faq.title')); ?></h2><p class="ez-sub"><?php cc_page_e('faq.description'); ?></p></div>
      <div class="ez-faq-side">
        <div class="category-faq-list" data-orientation="vertical" data-accordion>
          <?php foreach (cc_page_list('faq.items') as $i => $faq) : ?>
            <div data-state="closed" data-orientation="vertical" class="border-b">
              <h3 data-orientation="vertical" data-state="closed" class="flex"><button type="button" aria-expanded="false" data-state="closed" data-orientation="vertical" id="faq-trigger-<?php echo $i; ?>" aria-controls="faq-panel-<?php echo $i; ?>" class="flex flex-1 items-center justify-between py-4 text-sm font-medium cursor-pointer transition-all hover:underline text-left category-faq-trigger"><span class="category-faq-question"><span class="category-faq-number"><?php echo $i + 1; ?>. </span><span><?php echo esc_html($faq['question'] ?? ''); ?></span></span><?php echo cc_icon('chevron-down', 'h-4 w-4 shrink-0 text-muted-foreground transition-transform duration-200'); ?></button></h3>
              <div data-state="closed" id="faq-panel-<?php echo $i; ?>" hidden role="region" aria-labelledby="faq-trigger-<?php echo $i; ?>" data-orientation="vertical" class="overflow-hidden text-sm data-[state=closed]:animate-accordion-up data-[state=open]:animate-accordion-down"><div class="pb-4 pt-0 category-faq-answer"><p><?php echo esc_html($faq['answer'] ?? ''); ?></p></div></div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (cc_page_has('related.links')) : ?><div class="ez-related"><p class="ez-kicker">EXPLORE MORE</p><h2 class="ez-title is-small"><?php echo cc_html(cc_page('related.title')); ?></h2>
          <div class="category-related-links"><?php foreach (cc_page_list('related.links') as $link) : ?><a href="<?php echo esc_url(cc_link($link['link'] ?? '')); ?>"><?php echo esc_html($link['label'] ?? ''); ?><?php echo cc_icon('arrow-right'); ?></a><?php endforeach; ?></div></div><?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php get_footer();
