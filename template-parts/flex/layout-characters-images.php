<?php
/**
 * Character image cards with an inline, editable detail section.
 */

$characters = get_sub_field('characters');
$default_characters = [
  [
    'sample_image' => 'characters-images-1.png',
    'name' => 'Melina',
    'description' => 'Melina is a mysterious maiden who guides the Tarnished toward the Erdtree, offering companionship and purpose throughout their journey across the Lands Between. Though quiet and reserved, she carries a deep knowledge of the Grace that leads lost souls forward. Melina speaks with calm certainty, yet her own path remains shaped by sacrifice and an uncertain destiny. As trust grows, her gentle guidance reveals a resolve strong enough to challenge fate itself. Her presence brings warmth to a fallen world, but every step beside her draws closer to a choice that will test the meaning of life, death, and redemption.',
  ],
  [
    'sample_image' => 'characters-images-2.png',
    'name' => 'Queen Marika the Eternal',
    'description' => 'Queen Marika the Eternal stands at the center of the Lands Between as both revered ruler and tragic architect of its collapse. She carried the Erdtree into an age of gold, shaping a world built upon the Golden Order and its promise of permanence. Her divine power was matched by her ability to challenge the Greater Will, yet her rebellion fractured the realm and scattered the demigods of her bloodline. Marika remains a distant figure, hidden behind conflicting legends and impossible truths. Every piece of the broken world reflects her ambition, her sorrow, and the consequences of defying destiny.',
  ],
  [
    'sample_image' => 'characters-images-3.png',
    'name' => 'Ranni the Witch',
    'description' => 'Ranni the Witch is an Empyrean who chose to abandon the fate assigned to her by the Greater Will. With a discarded body and a doll-shaped vessel, she moves through the Lands Between in secret, gathering allies for a purpose that reaches beyond the Golden Order. Ranni values freedom above destiny and seeks a future where the world is no longer ruled by distant gods. Her calm words conceal the resolve and sacrifice behind her rebellion. Those who follow her path become part of a quiet revolution, one that may usher in an age shaped by stars and human will.',
  ],
  [
    'sample_image' => 'characters-images-4.png',
    'name' => 'Radagon of the Golden Order',
    'description' => 'Radagon is a formidable champion whose life has been shaped by loyalty, duty, and the rigid laws of the Golden Order. Once a hero of the battlefield, he became inseparable from the fate of Queen Marika and the capital of Leyndell. His devotion helped establish an age of order, but it could not prevent the wars and betrayals that tore the realm apart. Radagon now embodies the conflict at the heart of Marika’s reign, a divided being bound to laws that demand perfection while hiding profound contradictions. His legacy stands where faith, power, and personal will collide.',
  ],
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
        $description = trim((string) ($character['description'] ?? ''));
        $image_id = absint($character['image'] ?? 0);
        $sample_image = $character['sample_image'] ?? '';

        if (!$name && isset($default_characters[$index])) {
          $name = $default_characters[$index]['name'];
        }
        if (!$description && isset($default_characters[$index])) {
          $description = $default_characters[$index]['description'];
        }
        if (!$image_id && !$sample_image && isset($default_characters[$index])) {
          $sample_image = $default_characters[$index]['sample_image'];
        }

        $image_url = '';
        if ($image_id) {
          $image_url = wp_get_attachment_image_url($image_id, 'large') ?: '';
        } elseif ($sample_image) {
          $image_url = get_template_directory_uri() . '/assets/images/' . $sample_image;
        }
        ?>
        <li class="characters-images__item">
          <button
            class="characters-images__button"
            type="button"
            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
            aria-controls="characters-detail"
            data-character-name="<?php echo esc_attr($name); ?>"
            data-character-description="<?php echo esc_attr($description); ?>"
            data-character-image="<?php echo esc_url($image_url); ?>"
            data-character-alt="<?php echo esc_attr($name); ?>"
            data-character-slot="<?php echo esc_attr($slot); ?>"
          >
            <div class="home-images__card characters-images__card characters-images__card--<?php echo esc_attr($slot); ?>">
              <?php if ($image_id): ?>
                <?php
                echo wp_get_attachment_image($image_id, 'large', false, [
                  'class'    => 'characters-images__photo characters-images__photo--custom',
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
            <span class="characters-images__name"><?php echo esc_html($name); ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>

    <section
      class="characters-detail"
      id="characters-detail"
      data-character-slot="1"
      aria-live="polite"
      aria-label="<?php esc_attr_e('Selected character details', 'projecttheme'); ?>"
      tabindex="-1"
    >
      <?php
      $first_character = $characters[0];
      $first_name = trim((string) ($first_character['name'] ?? ''));
      $first_description = trim((string) ($first_character['description'] ?? ''));
      $first_image_id = absint($first_character['image'] ?? 0);
      $first_sample_image = $first_character['sample_image'] ?? '';

      if (!$first_name && isset($default_characters[0])) {
        $first_name = $default_characters[0]['name'];
      }
      if (!$first_description && isset($default_characters[0])) {
        $first_description = $default_characters[0]['description'];
      }
      if (!$first_image_id && !$first_sample_image && isset($default_characters[0])) {
        $first_sample_image = $default_characters[0]['sample_image'];
      }
      ?>
      <div class="characters-detail__media">
        <?php if ($first_image_id): ?>
          <?php
          echo wp_get_attachment_image($first_image_id, 'large', false, [
            'class'    => 'characters-detail__image',
            'alt'      => $first_name,
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php elseif ($first_sample_image): ?>
          <img
            class="characters-detail__image"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $first_sample_image); ?>"
            alt="<?php echo esc_attr($first_name); ?>"
            loading="lazy"
            decoding="async"
          >
        <?php endif; ?>
      </div>
      <div class="characters-detail__content">
        <h2 class="characters-detail__name"><?php echo esc_html($first_name); ?></h2>
        <p class="characters-detail__description"><?php echo esc_html($first_description); ?></p>
      </div>
    </section>
  </div>
<?php endif; ?>
