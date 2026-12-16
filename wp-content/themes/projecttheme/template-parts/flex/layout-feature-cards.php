<?php
/**
 * Feature cards
 * Fields: headline, cards (repeater: icon, title, text)
 */
$headline = get_sub_field('headline');
$cards    = get_sub_field('cards') ?: [];
?>
<?php if ($headline): ?>
  <h2 class="section-headline text-caps"><?php echo esc_html($headline); ?></h2>
<?php endif; ?>

<ul class="feature-grid">
  <?php foreach ($cards as $card): ?>
    <li class="feature-card">
      <span class="feature-card__icon"><?php echo projecttheme_icon($card['icon'] ?? ''); // phpcs:ignore -- fixed SVG ?></span>
      <h3><?php echo esc_html($card['title']); ?></h3>
      <p><?php echo esc_html($card['text']); ?></p>
    </li>
  <?php endforeach; ?>
</ul>
