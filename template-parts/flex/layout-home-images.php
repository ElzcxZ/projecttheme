<?php
/**
 * Home page image cards.
 * Fields: images (gallery IDs; up to four)
 */

$gallery_images = get_sub_field('images');
$use_gallery = is_array($gallery_images) && !empty($gallery_images);
$sample_images = [
  'home-images-1.png',
  'home-images-2.png',
  'home-images-3.png',
  'home-images-4.png',
];
$card_names = [
  'Melina',
  'Godrick the Grafted',
  'Ranni the Witch',
  'Malenia, Blade of Miquella',
];
$destination_paths = [
  'work/',
  'creatures-and-bosses/',
  'work/',
  'creatures-and-bosses/',
];
$images = $use_gallery ? array_slice($gallery_images, 0, 4) : $sample_images;
$placeholder_url = get_template_directory_uri() . '/assets/images/home-images-placeholder.png';
?>
<?php if ($images): ?>
  <div class="home-images">
    <h2 class="home-images__title">Discover</h2>
    <ul class="home-images__grid">
      <?php foreach ($images as $index => $image): ?>
        <?php
        $slot = $index + 1;
        $card_name = $card_names[$index] ?? '';
        $destination_url = home_url($destination_paths[$index] ?? '/');
        ?>
        <li class="home-images__item home-images__item--<?php echo esc_attr($slot); ?>">
          <a
            class="home-images__link"
            href="<?php echo esc_url($destination_url); ?>"
            aria-label="<?php echo esc_attr(sprintf(__('Explore %s', 'projecttheme'), $card_name)); ?>"
          >
            <div class="home-images__card">
              <?php if ($slot > 1): ?>
                <div class="home-images__placeholder" aria-hidden="true">
                  <img
                    src="<?php echo esc_url($placeholder_url); ?>"
                    alt=""
                    loading="lazy"
                    decoding="async"
                  >
                </div>
              <?php endif; ?>

              <?php if ($use_gallery): ?>
                <?php
                echo wp_get_attachment_image(absint($image), 'large', false, [
                  'class'    => 'home-images__photo home-images__photo--custom',
                  'alt'      => $card_name,
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]);
                ?>
              <?php else: ?>
                <img
                  class="home-images__photo home-images__photo--sample home-images__photo--sample-<?php echo esc_attr($slot); ?>"
                  src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $image); ?>"
                  alt="<?php echo esc_attr($card_name); ?>"
                  loading="lazy"
                  decoding="async"
                >
              <?php endif; ?>
            </div>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <img
      class="divider__image home-images__divider"
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/divider.svg'); ?>"
      alt=""
      aria-hidden="true"
    >
    <h2 class="home-images__tagline">The Lands between Await, Tarnished</h2>
  </div>
<?php endif; ?>
