<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header(); ?>

<main id="primary" class="site-main container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto text-center">
        <div class="bg-white rounded-lg shadow-md p-12">
            <h1 class="text-6xl font-bold text-gray-800 mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-gray-600 mb-6"><?php esc_html_e('Page Not Found', 'plain-theme'); ?></h2>
            <p class="text-gray-600 mb-8">
                <?php esc_html_e('Sorry, the page you are looking for could not be found.', 'plain-theme'); ?>
            </p>
            
            <div class="space-y-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <?php esc_html_e('Go Home', 'plain-theme'); ?>
                </a>
                
                <div class="mt-8">
                    <h3 class="text-lg font-semibold mb-4"><?php esc_html_e('Search for something:', 'plain-theme'); ?></h3>
                    <?php get_search_form(); ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
