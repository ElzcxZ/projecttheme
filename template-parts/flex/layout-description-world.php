<?php
/**
 * Description_World
 * ACF fields: entries (repeater) - title, description, image
 */

$entries = get_sub_field('entries');

$fallback_entries = [
  [
    'title'       => 'Crumbling Farum Azula',
    'description' => 'Torn from the world and adrift in a raging storm, Crumbling Farum Azula is a city of shattered bridges, ancient temples, and weathered stone. Its ruins hang above the clouds, where time seems broken and the remnants of an old civilization endure. Dragons still haunt its heights, guarding secrets buried among the crumbling walls.',
    'sample'      => 'description-world-farum-azula.png',
  ],
  [
    'title'       => 'Leyndell, Royal Capital',
    'description' => 'Once the proud heart of the Golden Order, Leyndell rises behind enormous walls beneath the golden branches of the Erdtree. Its broad avenues, towering spires, and grand halls speak of a kingdom built to last forever. Yet war has left its streets scarred, and a quiet sorrow now hangs over the capital’s fading splendor.',
    'sample'      => 'description-world-leyndell.png',
  ],
  [
    'title'       => 'Lake of Rot',
    'description' => 'Beneath the Lands Between lies a vast scarlet lake where still waters conceal a deadly and ancient rot. Twisted trees and strange growths crowd its shores, while ruined pathways lead deeper into the crimson haze. Few can cross this forsaken place untouched, and its poisonous depths hide remnants of a forgotten age.',
    'sample'      => 'description-world-lake-of-rot.png',
  ],
  [
    'title'       => 'Nokron, Eternal City',
    'description' => 'Hidden far below the surface, Nokron is a ruined city beneath a sky of endless stars. Its bridges and towers stand amid a strange blue glow, remnants of a civilization cast into darkness. Though abandoned, the city feels alive with secrets, and its silent halls hold traces of a past that still shapes the fate of the Lands Between.',
    'sample'      => 'description-world-nokron.png',
  ],
];

if (!is_array($entries) || empty($entries)) {
  $entries = $fallback_entries;
}

$entries = array_slice($entries, 0, 4);
?>
<div class="description-world" data-node-id="5146:153" data-name="Description_World">
  <?php foreach ($entries as $index => $entry): ?>
    <?php
    $title       = trim((string) ($entry['title'] ?? ''));
    $description = trim((string) ($entry['description'] ?? ''));
    $image_id    = absint($entry['image'] ?? 0);
    $sample      = (string) ($entry['sample'] ?? '');

    if (!$title && isset($fallback_entries[$index])) {
      $title = $fallback_entries[$index]['title'];
    }
    if (!$description && isset($fallback_entries[$index])) {
      $description = $fallback_entries[$index]['description'];
    }
    if (!$image_id && !$sample && isset($fallback_entries[$index])) {
      $sample = $fallback_entries[$index]['sample'];
    }
    ?>
    <article class="description-world__item">
      <div class="description-world__media">
        <?php if ($image_id): ?>
          <?php
          echo wp_get_attachment_image($image_id, 'large', false, [
            'class'    => 'description-world__image',
            'alt'      => $title,
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php elseif ($sample): ?>
          <img
            class="description-world__image"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $sample); ?>"
            alt="<?php echo esc_attr($title); ?>"
            loading="lazy"
            decoding="async"
          >
        <?php endif; ?>
      </div>
      <div class="description-world__content">
        <?php if ($title): ?>
          <h2 class="description-world__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($description): ?>
          <p class="description-world__description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
