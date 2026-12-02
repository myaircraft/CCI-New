<?php
/**
 * Template Name: Leadership Page
 *
 * Built to the supplied Leadership design. Header and footer are shared with every other page.
 * Sizes in style.css use --pt, one point of the 1240pt-wide design.
 */
get_header();
?>
<main class="category-page ld-page">
  <section class="category-banner ez-banner ld-banner" aria-labelledby="ld-title">
    <img class="category-banner-photo" src="<?php echo esc_url(cc_img(cc_page('banner.image'))); ?>" alt="<?php echo esc_attr(cc_page('banner.image_alt')); ?>" width="1920" height="823" fetchpriority="high">
    <div class="site-container category-banner-content">
      <h1 id="ld-title"><?php echo cc_html(cc_page('banner.title')); ?></h1>
      <p class="category-lead"><?php echo cc_html(cc_page('banner.lead')); ?></p>
    </div>
  </section>

  <section class="ld-intro" aria-labelledby="ld-intro-title">
    <h2 id="ld-intro-title"><?php cc_page_e('intro.title'); ?></h2>
    <p><?php cc_page_e('intro.description'); ?></p>
  </section>

  <section class="ld-ceo-wrap" aria-labelledby="ld-ceo-name"><article class="ld-ceo">
    <img src="<?php echo esc_url(cc_img(cc_page('ceo.image'))); ?>" alt="<?php echo esc_attr(cc_page('ceo.image_alt')); ?>" width="520" height="542" loading="lazy" decoding="async">
    <div class="ld-ceo-copy">
      <span class="ld-tag"><?php cc_page_e('ceo.label'); ?></span>
      <h2 id="ld-ceo-name"><?php cc_page_e('ceo.name'); ?></h2>
      <?php foreach (cc_page_list('ceo.paragraphs') as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
    </div>
  </article></section>

  <section class="ld-block" aria-labelledby="ld-leaders-title">
    <p class="ld-label"><span><?php cc_page_e('leaders.label'); ?></span></p>
    <h2 id="ld-leaders-title" class="ld-sub"><?php cc_page_e('leaders.title'); ?></h2>
    <div class="ld-leaders"><?php foreach (cc_page_list('leaders.items') as $l) : ?>
      <article class="ld-leader">
        <img src="<?php echo esc_url(cc_img($l['image'] ?? '')); ?>" alt="<?php echo esc_attr($l['image_alt'] ?? ''); ?>" width="260" height="312" loading="lazy" decoding="async">
        <div><h3><?php echo esc_html($l['name'] ?? ''); ?></h3><p class="ld-role"><?php echo esc_html($l['role'] ?? ''); ?></p>
          <?php foreach ((array) ($l['paragraphs'] ?? []) as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?></div>
      </article>
    <?php endforeach; ?></div>
  </section>

  <section class="ld-block ld-solutions" aria-labelledby="ld-team-title">
    <p class="ld-label"><span><?php cc_page_e('team.label'); ?></span></p>
    <h2 id="ld-team-title" class="ld-sub"><?php cc_page_e('team.title'); ?></h2>
    <ul class="ld-team"><?php foreach (cc_page_list('team.items') as $m) : ?>
      <li><img src="<?php echo esc_url(cc_img($m['image'] ?? '')); ?>" alt="<?php echo esc_attr(trim(($m['name'] ?? '') . (!empty($m['role']) ? ', ' . $m['role'] : ''))); ?>" width="228" height="228" loading="lazy" decoding="async"><h3><?php echo esc_html($m['name'] ?? ''); ?></h3><?php if (!empty($m['role'])) : ?><p><?php echo esc_html($m['role']); ?></p><?php endif; ?></li>
    <?php endforeach; ?></ul>
  </section>

  <section class="ld-story" aria-labelledby="ld-story-title">
    <h2 id="ld-story-title"><?php cc_page_e('story.title'); ?></h2>
    <figure><video src="<?php echo esc_url(cc_img(cc_page('story.video'))); ?>" muted loop playsinline controls preload="metadata" data-lazy-play aria-label="<?php echo esc_attr(cc_page('story.video_label')); ?>"></video></figure>
  </section>
</main>
<?php get_footer();
