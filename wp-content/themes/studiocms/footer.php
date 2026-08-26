<footer class="site-footer">
    <div class="site-container">

        <p>
            &copy;
            <?php echo esc_html( wp_date( 'Y' ) ); ?>
            <?php bloginfo( 'name' ); ?>
        </p>

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
                'menu_class'     => 'site-footer__menu',
            )
        );
        ?>

    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>