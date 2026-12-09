<?php
/**
 * Full-width Hero section.
 * Fields: title (text), background_image (image ID)
 */

$title = get_sub_field('title');
$image_id = get_sub_field('background_image');
?>
<div class="hero__media" aria-hidden="true">
  <?php if ($image_id): ?>
    <?php
    echo wp_get_attachment_image(absint($image_id), 'full', false, [
      'class'         => 'hero__image',
      'alt'           => '',
      'loading'       => 'eager',
      'decoding'      => 'async',
      'fetchpriority' => 'high',
    ]);
    ?>
  <?php else: ?>
    <img
      class="hero__image"
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-background.png'); ?>"
      alt=""
      loading="eager"
      decoding="async"
      fetchpriority="high"
    >
  <?php endif; ?>
</div>
<div class="hero__overlay" aria-hidden="true"></div>
<div class="hero__content">
  <?php if ($title): ?>
    <h1 class="hero__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>
</div>
