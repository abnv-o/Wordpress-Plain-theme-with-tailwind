<?php
/**
 * The main template file
 */

get_header(); ?>

<main id="primary" class="site-main container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <?php if (have_posts()) : ?>
                <header class="page-header mb-8">
                    <h1 class="page-title text-3xl font-bold">
                        <?php
                        if (is_home() && !is_front_page()) {
                            single_post_title();
                        } else {
                            esc_html_e('Blog', 'plain-theme');
                        }
                        ?>
                    </h1>
                </header>

                <div class="posts-container space-y-8">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-md overflow-hidden'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('large', array('class' => 'w-full h-64 object-cover')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="p-6">
                                <header class="entry-header mb-4">
                                    <?php
                                    if (is_singular()) :
                                        the_title('<h1 class="entry-title text-2xl font-bold">', '</h1>');
                                    else :
                                        the_title('<h2 class="entry-title text-2xl font-bold"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                                    endif;
                                    ?>
                                    
                                    <div class="entry-meta text-sm text-gray-600 mt-2">
                                        <span class="posted-on">
                                            <?php echo get_the_date(); ?>
                                        </span>
                                        <span class="byline ml-4">
                                            <?php esc_html_e('by', 'plain-theme'); ?> 
                                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                <?php the_author(); ?>
                                            </a>
                                        </span>
                                    </div>
                                </header>

                                <div class="entry-content">
                                    <?php
                                    if (is_singular()) {
                                        the_content();
                                    } else {
                                        the_excerpt();
                                    }
                                    ?>
                                </div>

                                <?php if (!is_singular()) : ?>
                                    <footer class="entry-footer mt-4">
                                        <a href="<?php the_permalink(); ?>" class="read-more text-blue-600 hover:text-blue-800 font-medium">
                                            <?php esc_html_e('Read More', 'plain-theme'); ?>
                                        </a>
                                    </footer>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                // Pagination
                the_posts_pagination(array(
                    'prev_text' => __('Previous', 'plain-theme'),
                    'next_text' => __('Next', 'plain-theme'),
                ));
                ?>

            <?php else : ?>
                <div class="no-posts text-center py-12">
                    <h2 class="text-2xl font-bold mb-4"><?php esc_html_e('Nothing Found', 'plain-theme'); ?></h2>
                    <p class="text-gray-600"><?php esc_html_e('It seems we can\'t find what you\'re looking for.', 'plain-theme'); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="lg:col-span-1">
            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php
get_footer();