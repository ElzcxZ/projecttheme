
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="site-footer__inner">
      <div class="site-footer__brand">
        <?php get_template_part( 'template-parts/components/logo' ); ?>
        <p class="site-footer__subtitle"><?php esc_html_e( 'School project not affiliated with FromSoftware', 'projecttheme' ); ?></p>
      </div>

      <nav class="site-footer__explore" aria-label="<?php esc_attr_e( 'Explore', 'projecttheme' ); ?>">
        <h3 class="site-footer__explore-title"><?php esc_html_e( 'Explore', 'projecttheme' ); ?></h3>
        <?php
        wp_nav_menu( array(
          'theme_location' => 'menu-main',
          'menu_id'        => 'site-footer-explore',
          'menu_class'     => 'site-footer__links',
          'container'      => false,
          'fallback_cb'    => false,
        ) );

        $menu_locations = get_nav_menu_locations();
        $footer_menu_items = ! empty( $menu_locations['menu-footer'] )
          ? wp_get_nav_menu_items( $menu_locations['menu-footer'] )
          : [];
        $legal_menu_items = array_filter(
          is_array( $footer_menu_items ) ? $footer_menu_items : [],
          function ( $item ) {
            return in_array( sanitize_title( $item->title ), [ 'privacy-policy', 'legal-notice' ], true );
          }
        );
        if ( $legal_menu_items ) :
          ?>
          <ul class="site-footer__links site-footer__policy-links">
            <?php foreach ( $legal_menu_items as $item ) : ?>
              <li><a href="<?php echo esc_url( $item->url ); ?>"><?php echo esc_html( $item->title ); ?></a></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </nav>

      <p class="site-footer__legal">
        <?php esc_html_e( 'All game images belong to their respective copyright holders, including FromSoftware and Bandai Namco Entertainment.', 'projecttheme' ); ?>
      </p>

    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
