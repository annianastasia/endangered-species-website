<?php
/**
 * Partial: Intro
 * ACF fields: layout_style (standard|hero|banner), kicker, title, text,
 *             background_image (image id), image_position, cta, cta_secondary,
 *             cta_secondary_hint (extra words for screen readers)
 *
 * hero   = large start screen with a full photo
 * banner = page header with the photo on the right
 */
$style    = get_sub_field('layout_style') ?: 'standard';
$kicker   = get_sub_field('kicker');
$title    = get_sub_field('title');
$body     = get_sub_field('text');
$img_id   = get_sub_field('background_image');
$position = (string) get_sub_field('image_position');
$is_full  = in_array($style, ['hero', 'banner'], true);

// Only plain positions such as "50% 20%" reach the style attribute.
$position = preg_match('/^\d{1,3}% \d{1,3}%$/', $position) ? $position : '50% 50%';

// The first intro on a page is the h1, every further one an h2.
global $projecttheme_intro_count;
$projecttheme_intro_count = (int) $projecttheme_intro_count + 1;
$heading_tag = apply_filters('theme_intro_heading_tag', 1 === $projecttheme_intro_count ? 'h1' : 'h2');

$buttons = [
  [get_sub_field('cta'), 'btn-primary', ''],
  [get_sub_field('cta_secondary'), $is_full ? 'btn-dark' : 'btn-secondary', (string) get_sub_field('cta_secondary_hint')],
];
$buttons = array_filter($buttons, static fn($b) => is_array($b[0]) && !empty($b[0]['url']));
?>
<?php if ($is_full && $img_id): ?>
  <div class="intro-photo" style="--photo-position: <?php echo esc_attr($position); ?>">
    <?php
    // Background photo: the text next to it carries the meaning.
    echo wp_get_attachment_image($img_id, 'extra-large', false, [
      'alt'           => '',
      'loading'       => 'eager',
      'fetchpriority' => 'high',
      'decoding'      => 'async',
      'sizes'         => 'hero' === $style ? '(min-width: 992px) 88vw, 130vw' : '(min-width: 992px) 56vw, 70vw',
    ]);
    ?>
  </div>
<?php endif; ?>

<div class="<?php echo $is_full ? 'intro-content' : 'rte'; ?>">
  <?php if ($kicker): ?>
    <p class="intro-kicker"><?php echo esc_html($kicker); ?></p>
  <?php endif; ?>

  <?php if ($title): ?>
    <<?php echo tag_escape($heading_tag); ?> class="intro-title text-caps"><?php echo esc_html($title); ?></<?php echo tag_escape($heading_tag); ?>>
  <?php endif; ?>

  <?php if ($body): ?>
    <div class="lead"><?php echo wp_kses_post($body); ?></div>
  <?php endif; ?>

  <?php if ($buttons): ?>
    <div class="btn-row">
      <?php foreach ($buttons as [$link, $class, $hint]): ?>
        <a class="btn <?php echo esc_attr($class); ?>" href="<?php echo esc_url($link['url']); ?>"<?php echo '_blank' === ($link['target'] ?? '') ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($link['title']); ?><?php if ($hint): ?><span class="visually-hidden"> <?php echo esc_html($hint); ?></span><?php endif; ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
