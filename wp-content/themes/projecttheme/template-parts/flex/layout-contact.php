<?php
/**
 * Contact details and contact form
 * Fields: headline, text, email, phone, address
 */
$email   = get_sub_field('email');
$phone   = get_sub_field('phone');
$address = get_sub_field('address');
?>
<div class="contact-layout">
  <div class="contact-details">
    <h2 class="text-caps"><?php echo esc_html(get_sub_field('headline')); ?></h2>
    <p><?php echo esc_html(get_sub_field('text')); ?></p>
    <dl>
      <?php if ($email): ?>
        <dt><?php esc_html_e('Email', 'textdomaintomodify'); ?></dt>
        <dd><a href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a></dd>
      <?php endif; ?>
      <?php if ($phone): ?>
        <dt><?php esc_html_e('Phone', 'textdomaintomodify'); ?></dt>
        <dd><a href="<?php echo esc_url('tel:' . preg_replace('/[^+\d]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></dd>
      <?php endif; ?>
      <?php if ($address): ?>
        <dt><?php esc_html_e('Headquarters', 'textdomaintomodify'); ?></dt>
        <dd><?php echo esc_html($address); ?></dd>
      <?php endif; ?>
    </dl>
  </div>

  <?php get_template_part('template-parts/components/contact', 'form'); ?>
</div>
