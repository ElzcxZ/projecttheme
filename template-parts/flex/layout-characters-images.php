<?php
/**
 * Character image cards with editable names.
 */

$characters = get_sub_field('characters');
$default_characters = [
  ['sample_image' => 'characters-images-1.png', 'name' => 'Melina'],
  ['sample_image' => 'characters-images-2.png', 'name' => 'Queen Marika the Eternal'],
  ['sample_image' => 'characters-images-3.png', 'name' => 'Ranni the Witch'],
  ['sample_image' => 'characters-images-4.png', 'name' => 'Radagon of the Golden Order'],
];

if (!is_array($characters) || empty($characters)) {
  $characters = $default_characters;
}

$characters = array_slice($characters, 0, 4);
?>
<?php if ($characters): ?>
  <div class="characters-images">
    <ul class="characters-images__grid">
      <?php foreach ($characters as $index => $character): ?>
        <?php
        $slot = $index + 1;
        $name = trim((string) ($character['name'] ?? ''));
        $image_id = absint($character['image'] ?? 0);
        $sample_image = $character['sample_image'] ?? '';
        ?>
        <li class="characters-images__item">
          <figure class="characters-images__figure">
            <div class="home-images__card characters-images__card characters-images__card--<?php echo esc_attr($slot); ?>">
              <?php if ($image_id): ?>
                <?php
                echo wp_get_attachment_image($image_id, 'large', false, [
                  'class'    => 'home-images__photo home-images__photo--custom',
                  'alt'      => $name,
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]);
                ?>
              <?php elseif ($sample_image): ?>
                <img
                  class="characters-images__photo characters-images__photo--<?php echo esc_attr($slot); ?>"
                  src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $sample_image); ?>"
                  alt="<?php echo esc_attr($name); ?>"
                  loading="lazy"
                  decoding="async"
                >
              <?php endif; ?>
            </div>
            <figcaption class="characters-images__name"><?php echo esc_html($name); ?></figcaption>
          </figure>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
