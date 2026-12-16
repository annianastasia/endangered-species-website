<?php
/**
 * Featured species with key figures
 * Fields: headline, species (post id), photo (image id), text,
 *         secondary_link (link), stats (repeater: number, label)
 */
$headline = get_sub_field('headline');
$species  = get_sub_field('species');
$stats    = get_sub_field('stats') ?: [];
?>
<?php if ($headline): ?>
  <h2 class="section-headline text-caps"><?php echo esc_html($headline); ?></h2>
<?php endif; ?>

<div class="featured-layout">
  <?php
  if ($species) {
    get_template_part('template-parts/components/species', 'card', [
      'id'        => $species,
      'feature'   => true,
      'image'     => get_sub_field('photo'),
      'text'      => get_sub_field('text'),
      'secondary' => get_sub_field('secondary_link') ?: [],
    ]);
  }
  ?>

  <?php if ($stats): ?>
    <dl class="stat-list">
      <?php foreach ($stats as $stat): ?>
        <div class="stat-card">
          <dt><?php echo esc_html($stat['label']); ?></dt>
          <dd><?php echo esc_html($stat['number']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  <?php endif; ?>
</div>
