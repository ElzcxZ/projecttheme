<?php
/**
 * Full-width bosses hero.
 * Fields: title (textarea), background_image (image ID)
 */

$title = get_sub_field('title');
$image_id = get_sub_field('background_image');
?>
<div class="hero-bosses__media" aria-hidden="true">
  <?php if ($image_id): ?>
    <?php
    echo wp_get_attachment_image(absint($image_id), 'full', false, [
      'class'         => 'hero-bosses__image',
      'alt'           => '',
      'loading'       => 'eager',
      'decoding'      => 'async',
      'fetchpriority' => 'high',
    ]);
    ?>
  <?php else: ?>
    <img
      class="hero-bosses__image"
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-bosses-background.png'); ?>"
      alt=""
      loading="eager"
      decoding="async"
      fetchpriority="high"
    >
  <?php endif; ?>
</div>
<div class="hero-bosses__overlay" aria-hidden="true"></div>
<div class="hero-bosses__content">
  <?php if ($title): ?>
    <h1 class="hero-bosses__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>
</div>
