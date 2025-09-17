<?php
/**
 * The front page template file
 */

get_header(); ?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="hero bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6"><?php bloginfo('name'); ?></h1>
            <p class="text-xl mb-8"><?php bloginfo('description'); ?></p>
            <a href="#content" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                <?php esc_html_e('Get Started', 'plain-theme'); ?>
            </a>
        </div>
    </section>

    <!-- Main Content -->
    <div id="content" class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2"><?php esc_html_e('Fast', 'plain-theme'); ?></h3>
                <p class="text-gray-600"><?php esc_html_e('Lightning fast performance for the best user experience.', 'plain-theme'); ?></p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2"><?php esc_html_e('Reliable', 'plain-theme'); ?></h3>
                <p class="text-gray-600"><?php esc_html_e('Built with modern standards and best practices.', 'plain-theme'); ?></p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2"><?php esc_html_e('Beautiful', 'plain-theme'); ?></h3>
                <p class="text-gray-600"><?php esc_html_e('Clean and modern design that looks great on all devices.', 'plain-theme'); ?></p>
            </div>
        </div>

        <!-- Latest Posts -->
        <section class="mt-16">
            <h2 class="text-3xl font-bold text-center mb-8"><?php esc_html_e('Latest Posts', 'plain-theme'); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 3,
                    'post_status' => 'publish'
                ));

                foreach ($recent_posts as $post) :
                    setup_postdata($post);
                ?>
                    <article class="bg-white rounded-lg shadow-md overflow-hidden">
                        <?php if (has_post_thumbnail($post['ID'])) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php echo get_permalink($post['ID']); ?>">
                                    <?php echo get_the_post_thumbnail($post['ID'], 'medium', array('class' => 'w-full h-48 object-cover')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">
                                <a href="<?php echo get_permalink($post['ID']); ?>" class="hover:text-blue-600">
                                    <?php echo $post['post_title']; ?>
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">
                                <?php echo get_the_date('', $post['ID']); ?>
                            </p>
                            <p class="text-gray-700">
                                <?php echo wp_trim_words($post['post_content'], 20); ?>
                            </p>
                            <a href="<?php echo get_permalink($post['ID']); ?>" class="text-blue-600 hover:text-blue-800 font-medium">
                                <?php esc_html_e('Read More', 'plain-theme'); ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();