<?php
/**
 * Footer - Desktop section.
 * Fields: title, subtitle, explore_heading, links, legal_text
 */

$title          = get_sub_field('title');
$subtitle       = get_sub_field('subtitle');
$explore_heading = get_sub_field('explore_heading') ?: __('Explore', 'projecttheme');
$links          = get_sub_field('links');
$legal_text     = get_sub_field('legal_text');
?>
<div class="footer-desktop__inner">
  <img
    class="footer-desktop__divider"
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/footer-divider.svg'); ?>"
    alt=""
    aria-hidden="true"
  >

  <div class="footer-desktop__brand">
    <?php if ($title): ?>
      <h2 class="footer-desktop__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($subtitle): ?>
      <p class="footer-desktop__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>

  <?php if (is_array($links) && $links): ?>
    <nav class="footer-desktop__nav" aria-label="<?php echo esc_attr($explore_heading); ?>">
      <h3 class="footer-desktop__nav-title"><?php echo esc_html($explore_heading); ?></h3>
      <ul class="footer-desktop__links">
        <?php foreach ($links as $row): ?>
          <?php
          $link = isset($row['link']) && is_array($row['link']) ? $row['link'] : [];
          $url = !empty($link['url']) ? $link['url'] : '';
          $link_title = !empty($link['title']) ? $link['title'] : '';
          $target = !empty($link['target']) ? $link['target'] : '_self';
          $rel = $target === '_blank' ? 'noopener noreferrer' : '';
          ?>
          <?php if ($url && $link_title): ?>
            <li>
              <a href="<?php echo esc_url($url); ?>"
                 target="<?php echo esc_attr($target); ?>"
                 rel="<?php echo esc_attr($rel); ?>">
                <?php echo esc_html($link_title); ?>
              </a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </nav>
  <?php endif; ?>

  <?php if ($legal_text): ?>
    <p class="footer-desktop__legal"><?php echo esc_html($legal_text); ?></p>
  <?php endif; ?>
</div>
