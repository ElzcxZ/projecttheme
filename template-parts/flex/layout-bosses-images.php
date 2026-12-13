<?php
/**
 * Boss image cards with an inline boss detail section.
 */

$bosses = get_sub_field('bosses');
$default_bosses = [
  [
    'sample_image' => 'bosses-images-1.png',
    'detail_image' => 'bosses-detail-godrick.png',
    'name' => 'Godrick',
    'description' => 'Ruler of Stormveil Castle, Godrick is a shunned descendant of the Golden Lineage who seeks power through grafting new limbs onto his failing body. He presents himself as a proud lord, yet his rule is sustained by fear, vanity, and desperation. Godrick draws strength from those he defeats, hoping that stolen power will restore the greatness denied to him. He fights with a heavy axe and commands the roots of Stormveil with brutal resolve. In his final moments, he grafts a dragon’s head to his arm, embracing monstrous strength while revealing how far he has fallen from the legacy he claims to uphold.',
  ],
  [
    'sample_image' => 'bosses-images-2.png',
    'name' => 'Malenia, Blade of Miquella',
    'description' => 'Malenia, Blade of Miquella, is an undefeated demigoddess whose battle prowess is matched by an unyielding devotion to her brother. Afflicted from birth by Scarlet Rot, she endures constant pain yet fights with impossible grace and discipline. Malenia guards the path to Miquella’s unreachable dream, carrying a burden that has shaped every choice she makes. Her swordsmanship is swift and precise, allowing her to turn even a single opening into a relentless storm of attacks. Despite her overwhelming strength, tragedy surrounds her, for each victory only draws the Rot closer to consuming the world she struggles to protect through every sacrifice.',
  ],
  [
    'sample_image' => 'bosses-images-3.png',
    'name' => 'Radahn',
    'description' => 'Starscourge Radahn is a legendary general remembered for the power of his gravity magic and the boundless strength of his attacks. He once stood as one of the greatest warriors among the demigods, known for defying a sky full of stars and preserving the peace of Caelid. Scarlet Rot later destroyed his mind and left him wandering as a hollowed creature of war. Even in madness, Radahn continues to fight beneath a cursed sky, drawing challengers toward his ruined festival. His downfall is tragic: a mighty hero reduced to instinct, remembered not only for conquest but for the loyalty that outlived his sanity.',
  ],
  [
    'sample_image' => 'bosses-images-4.png',
    'name' => 'Morgott, the Omen King',
    'description' => 'Morgott, the Omen King, is the veiled guardian of Leyndell and the last defender of an order already fading into history. Born as a despised Omen, he was hidden beneath the capital while others inherited the legacy of Marika and the Erdtree. Morgott nevertheless devoted himself to the city, sealing the forbidden depths and striking down any Tarnished who approached. His power reflects both disciplined leadership and deep bitterness toward a world that rejected him. Behind the mask of a fearsome ruler stands a lonely sovereign who protected the kingdom alone, refusing to abandon the throne even as everything around him crumbled.',
  ],
];

if (!is_array($bosses) || empty($bosses)) {
  $bosses = $default_bosses;
}

$bosses = array_slice($bosses, 0, 4);
?>
<?php if ($bosses): ?>
  <div class="bosses-images" data-node-id="5150:160" data-name="bosses - images">
    <ul class="bosses-images__grid">
      <?php foreach ($bosses as $index => $boss): ?>
        <?php
        $slot = $index + 1;
        $name = trim((string) ($boss['name'] ?? ''));
        $description = trim((string) ($boss['description'] ?? ''));
        $image_id = absint($boss['image'] ?? 0);
        $detail_image_id = absint($boss['detail_image_id'] ?? 0);
        $sample_image = $boss['sample_image'] ?? '';
        $detail_image = $boss['detail_image'] ?? '';

        if (!$name && isset($default_bosses[$index])) {
          $name = $default_bosses[$index]['name'];
        }
        if (!$description && isset($default_bosses[$index])) {
          $description = $default_bosses[$index]['description'];
        }
        if (!$image_id && !$sample_image && isset($default_bosses[$index])) {
          $sample_image = $default_bosses[$index]['sample_image'];
        }

        $card_image_url = '';
        if ($image_id) {
          $card_image_url = wp_get_attachment_image_url($image_id, 'large') ?: '';
        } elseif ($sample_image) {
          $card_image_url = get_template_directory_uri() . '/assets/images/' . $sample_image;
        }

        $detail_image_url = '';
        if ($detail_image_id) {
          $detail_image_url = wp_get_attachment_image_url($detail_image_id, 'large') ?: '';
        } elseif ($detail_image) {
          $detail_image_url = get_template_directory_uri() . '/assets/images/' . $detail_image;
        } elseif ($image_id) {
          $detail_image_url = $card_image_url;
        } elseif ($sample_image) {
          $detail_image_url = $card_image_url;
        }
        ?>
        <li class="bosses-images__item">
          <button
            class="bosses-images__button"
            type="button"
            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
            aria-controls="bosses-detail"
            data-boss-name="<?php echo esc_attr($name); ?>"
            data-boss-description="<?php echo esc_attr($description); ?>"
            data-boss-image="<?php echo esc_url($detail_image_url); ?>"
            data-boss-alt="<?php echo esc_attr($name); ?>"
          >
            <span class="bosses-images__card">
              <?php if ($image_id): ?>
                <?php
                echo wp_get_attachment_image($image_id, 'large', false, [
                  'class'    => 'bosses-images__photo',
                  'alt'      => $name,
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                ]);
                ?>
              <?php elseif ($sample_image): ?>
                <img
                  class="bosses-images__photo bosses-images__photo--<?php echo esc_attr($slot); ?>"
                  src="<?php echo esc_url($card_image_url); ?>"
                  alt="<?php echo esc_attr($name); ?>"
                  loading="lazy"
                  decoding="async"
                >
              <?php endif; ?>
            </span>
            <span class="bosses-images__name"><?php echo esc_html($name); ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>

    <section
      class="bosses-detail"
      id="bosses-detail"
      aria-live="polite"
      aria-label="<?php esc_attr_e('Selected boss details', 'projecttheme'); ?>"
      tabindex="-1"
    >
      <?php
      $first_boss = $bosses[0];
      $first_name = trim((string) ($first_boss['name'] ?? ''));
      $first_description = trim((string) ($first_boss['description'] ?? ''));
      $first_image_id = absint($first_boss['detail_image_id'] ?? $first_boss['image'] ?? 0);
      $first_sample_image = $first_boss['detail_image'] ?? $first_boss['sample_image'] ?? '';

      if (!$first_name && isset($default_bosses[0])) {
        $first_name = $default_bosses[0]['name'];
      }
      if (!$first_description && isset($default_bosses[0])) {
        $first_description = $default_bosses[0]['description'];
      }
      if (!$first_image_id && !$first_sample_image && isset($default_bosses[0])) {
        $first_sample_image = $default_bosses[0]['detail_image'];
      }
      ?>
      <h2 class="bosses-detail__name"><?php echo esc_html($first_name); ?></h2>
      <div class="bosses-detail__media">
        <?php if ($first_image_id): ?>
          <?php
          echo wp_get_attachment_image($first_image_id, 'large', false, [
            'class'    => 'bosses-detail__image',
            'alt'      => $first_name,
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php elseif ($first_sample_image): ?>
          <img
            class="bosses-detail__image"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $first_sample_image); ?>"
            alt="<?php echo esc_attr($first_name); ?>"
            loading="lazy"
            decoding="async"
          >
        <?php endif; ?>
      </div>
      <p class="bosses-detail__description"><?php echo esc_html($first_description); ?></p>
    </section>
  </div>
<?php endif; ?>
