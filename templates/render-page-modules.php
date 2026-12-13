<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  $layout = get_row_layout();
  if ($layout === 'footer_desktop') {
    continue;
  }

  $full_bleed = in_array($layout, ['hero', 'hero_lore', 'hero_world', 'hero_bosses', 'divider', 'divider_normal'], true);

  // Section-Optionen 
  $opts = [
    'name'       => $layout,
    'container'  => $full_bleed ? 'none' : (get_sub_field('container') ?: 'container-lg'),
    'padding_y'  => $full_bleed ? 'py-0' : (get_sub_field('padding_y') ?: 'py-5'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch ($layout) {
    case 'divider':
      get_template_part('template-parts/flex/layout', 'divider'); break;

    case 'divider_normal':
      get_template_part('template-parts/flex/layout', 'divider-normal'); break;

    case 'home_images':
      get_template_part('template-parts/flex/layout', 'home-images'); break;

    case 'characters_images':
      get_template_part('template-parts/flex/layout', 'characters-images'); break;

    case 'bosses_images':
      get_template_part('template-parts/flex/layout', 'bosses-images'); break;

    case 'hero':
      get_template_part('template-parts/flex/layout', 'hero'); break;

    case 'hero_lore':
      get_template_part('template-parts/flex/layout', 'hero-lore'); break;

    case 'hero_world':
      get_template_part('template-parts/flex/layout', 'hero-world'); break;

    case 'hero_bosses':
      get_template_part('template-parts/flex/layout', 'hero-bosses'); break;

    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

      case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

      case 'description_world':
        get_template_part('template-parts/flex/layout', 'description-world'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;