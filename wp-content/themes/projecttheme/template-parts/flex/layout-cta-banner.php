<?php
/**
 * Call to action banner
 * Fields: headline, text, link
 */
$link = get_sub_field('link');
?>
<div class="cta-banner-layout">
  <div>
    <h2><?php echo esc_html(get_sub_field('headline')); ?></h2>
    <p class="lead"><?php echo esc_html(get_sub_field('text')); ?></p>
  </div>
  <?php if (is_array($link) && !empty($link['url'])): ?>
    <a class="btn btn-secondary" href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['title']); ?></a>
  <?php endif; ?>
</div>
