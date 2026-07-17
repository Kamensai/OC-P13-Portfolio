<footer class="site-footer">
    <div class="site-footer__container">

        <?php if ( has_nav_menu( 'footer-menu' ) ) : ?>
            <nav
                class="site-footer__nav"
                aria-label="<?php esc_attr_e( 'Liens légaux', 'sai-theme' ); ?>"
            >
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer-menu',
                        'container'      => false,
                        'menu_class'     => 'site-footer__menu',
                        'menu_id'        => 'footer-menu',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    )
                );
                ?>
            </nav>
        <?php endif; ?>

        <p class="site-footer__copyright">
            <span aria-hidden="true">©</span>
            <?php echo esc_html( wp_date( 'Y' ) ); ?>
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
            <?php esc_html_e( 'Tous droits réservés.', 'sai-theme' ); ?>
        </p>

    </div>
</footer>

<?php get_template_part( 'template-parts/modal-contact' ); ?>

<?php get_template_part( 'template-parts/lightbox' ); ?>

<?php wp_footer(); ?>

</body>
</html>