<?php
/**
 * Full-width lore hero section.
 * Fields: title (textarea), background_image (image ID)
 */

$title = get_sub_field('title');
$image_id = get_sub_field('background_image');
?>
<div class="hero-lore__media" aria-hidden="true">
  <?php if ($image_id): ?>
    <?php
    echo wp_get_attachment_image(absint($image_id), 'full', false, [
      'class'         => 'hero-lore__image',
      'alt'           => '',
      'loading'       => 'eager',
      'decoding'      => 'async',
      'fetchpriority' => 'high',
    ]);
    ?>
  <?php else: ?>
    <img
      class="hero-lore__image"
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-lore-background.png'); ?>"
      alt=""
      loading="eager"
      decoding="async"
      fetchpriority="high"
    >
  <?php endif; ?>
</div>
<div class="hero-lore__overlay" aria-hidden="true"></div>
<div class="hero-lore__content">
  <?php if ($title): ?>
    <h1 class="hero-lore__title"><?php echo nl2br(esc_html($title), false); ?></h1>
  <?php endif; ?>
</div>
