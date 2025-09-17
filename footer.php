    </div><!-- #content -->

    <footer id="colophon" class="site-footer bg-gray-800 text-white">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="footer-widget">
                    <h3 class="text-lg font-semibold mb-4"><?php bloginfo('name'); ?></h3>
                    <p class="text-gray-300"><?php bloginfo('description'); ?></p>
                </div>
                
                <div class="footer-widget">
                    <h3 class="text-lg font-semibold mb-4"><?php esc_html_e('Quick Links', 'plain-theme'); ?></h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'space-y-2',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
                
                <div class="footer-widget">
                    <h3 class="text-lg font-semibold mb-4"><?php esc_html_e('Contact', 'plain-theme'); ?></h3>
                    <p class="text-gray-300"><?php esc_html_e('Get in touch with us', 'plain-theme'); ?></p>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. 
                    <?php esc_html_e('All rights reserved.', 'plain-theme'); ?>
                </p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>