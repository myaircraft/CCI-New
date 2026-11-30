<?php
/**
 * Template Name: Who We Serve Page
 *
 * Built to the supplied Who We Serve design: photo header, industries grid, national footprint. Header and footer are shared.
 * Sizes in style.css use --pt, one point of the 864pt-wide design.
 */
get_header();
$img = fn($f) => cc_img('wp-content/themes/competitive-choice/assets/images/' . $f);
?>
<main class="category-page ws-page">
  <section class="category-banner ez-banner ws-banner" aria-labelledby="ws-title">
    <?php if (cc_page_has('banner.video')) : ?><video class="category-banner-photo" src="<?php echo esc_url(cc_img(cc_page('banner.video'))); ?>"<?php echo cc_page_has('banner.image') ? ' poster="' . esc_url(cc_img(cc_page('banner.image'))) . '"' : ''; ?> autoplay muted loop playsinline preload="auto" aria-hidden="true"></video>
    <?php elseif (cc_page_has('banner.image')) : ?><img class="category-banner-photo" src="<?php echo esc_url(cc_img(cc_page('banner.image'))); ?>" alt="<?php echo esc_attr(cc_page('banner.image_alt')); ?>" width="1920" height="823" fetchpriority="high"><?php endif; ?>
    <div class="site-container category-banner-content">
      <h1 id="ws-title"><?php echo cc_html(cc_page('banner.title')); ?></h1>
      <p class="category-lead"><?php echo cc_html(cc_page('banner.lead')); ?></p>
    </div>
  </section>

  <section class="ws-industries" aria-labelledby="ws-ind-title"><div class="ws-wrap">
    <h2 id="ws-ind-title"><?php cc_page_e('industries.title'); ?></h2>
    <p class="ws-lead"><?php cc_page_e('industries.description'); ?></p>
    <div class="ws-grid"><?php foreach (cc_page_list('industries.items') as $it) : ?>
      <article class="ws-card" id="<?php echo esc_attr($it['id'] ?? ''); ?>">
        <img class="ws-icon" src="<?php echo esc_url($img('ws-icon-' . ($it['icon'] ?? '') . '.png')); ?>" alt="" aria-hidden="true" style="width:calc(var(--pt)*<?php echo esc_attr($it['w'] ?? 36); ?>)" loading="lazy" decoding="async">
        <div class="ws-card-text"><h3><?php echo esc_html($it['title'] ?? ''); ?></h3><p><?php echo esc_html($it['text'] ?? ''); ?></p></div>
      </article>
    <?php endforeach; ?></div>
  </div></section>

  <section class="ws-footprint" aria-labelledby="ws-fp-title"><div class="ws-fp-box">
    <div class="ws-fp-copy">
      <p class="ws-fp-label"><?php cc_page_e('footprint.label'); ?></p>
      <h2 id="ws-fp-title"><?php cc_page_e('footprint.title'); ?></h2>
      <p class="ws-fp-text"><?php cc_page_e('footprint.text'); ?></p>
    </div>
    <div class="ws-fp-stat"><strong><?php cc_page_e('footprint.number'); ?></strong><span><?php cc_page_e('footprint.number_label'); ?></span></div>
  </div></section>
</main>
<?php get_footer();
