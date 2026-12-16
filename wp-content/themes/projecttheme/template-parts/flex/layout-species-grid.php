<?php
/**
 * Species grid with filter
 * Fields: headline (read by screen readers), show_filter (bool)
 */
$headline = get_sub_field('headline') ?: __('Our species', 'textdomaintomodify');
$species  = get_posts([
  'post_type'      => 'species',
  'posts_per_page' => -1,
  'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
]);
$filters = ['all' => __('All Species', 'textdomaintomodify')] + projecttheme_status_options();
?>
<h2 class="visually-hidden"><?php echo esc_html($headline); ?></h2>

<?php if (get_sub_field('show_filter')): ?>
  <div class="filter" role="group" aria-label="<?php esc_attr_e('Filter by conservation status', 'textdomaintomodify'); ?>" data-species-filter>
    <?php foreach ($filters as $key => $label): ?>
      <button type="button" data-filter="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo 'all' === $key ? 'true' : 'false'; ?>"><?php echo esc_html($label); ?></button>
    <?php endforeach; ?>
  </div>
  <p class="filter-status" role="status"><?php echo esc_html(sprintf(__('%d species shown', 'textdomaintomodify'), count($species))); ?></p>
<?php endif; ?>

<ul class="species-grid">
  <?php foreach ($species as $item): ?>
    <li data-status="<?php echo esc_attr(get_field('status', $item->ID)); ?>">
      <?php get_template_part('template-parts/components/species', 'card', ['id' => $item->ID]); ?>
    </li>
  <?php endforeach; ?>
</ul>
