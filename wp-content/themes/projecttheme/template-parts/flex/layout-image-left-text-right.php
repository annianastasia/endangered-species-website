<?php
/**
 * Bild links – Text rechts
 * Felder: image (ID), headline (text), text (wysiwyg)
 */
$img_id   = get_sub_field('image');
$headline = get_sub_field('headline');
$body     = get_sub_field('text');
?>
<div class="media-text">
  <?php
  if ($img_id) {
    echo wp_get_attachment_image($img_id, 'extra-large', false, [
      'class'    => 'media-text__photo',
      'sizes'    => '(min-width: 992px) 65vw, 115vw',
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]);
  }
  ?>
  <div>
    <?php if ($headline): ?><h2 class="text-caps"><?php echo esc_html($headline); ?></h2><?php endif; ?>
    <?php if ($body): ?><div class="rte"><?php echo wp_kses_post($body); ?></div><?php endif; ?>
  </div>
</div>
