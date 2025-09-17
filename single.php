<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<main id="primary" class="site-main container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-md overflow-hidden'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large', array('class' => 'w-full h-64 object-cover')); ?>
                    </div>
                <?php endif; ?>
                
                <div class="p-8">
                    <header class="entry-header mb-6">
                        <?php the_title('<h1 class="entry-title text-3xl font-bold">', '</h1>'); ?>
                        
                        <div class="entry-meta text-sm text-gray-600 mt-4">
                            <span class="posted-on">
                                <?php echo get_the_date(); ?>
                            </span>
                            <span class="byline ml-4">
                                <?php esc_html_e('by', 'plain-theme'); ?> 
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                    <?php the_author(); ?>
                                </a>
                            </span>
                            <span class="cat-links ml-4">
                                <?php the_category(', '); ?>
                            </span>
                        </div>
                    </header>

                    <div class="entry-content prose max-w-none">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'plain-theme'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>

                    <footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <?php the_tags('<span class="text-sm text-gray-600">Tags: </span>', ', ', ''); ?>
                        </div>
                        
                        <?php if (get_edit_post_link()) : ?>
                            <div class="edit-link">
                                <?php
                                edit_post_link(
                                    sprintf(
                                        wp_kses(
                                            __('Edit <span class="screen-reader-text">%s</span>', 'plain-theme'),
                                            array(
                                                'span' => array(
                                                    'class' => array(),
                                                ),
                                            )
                                        ),
                                        get_the_title()
                                    ),
                                    '<span class="text-sm text-blue-600 hover:text-blue-800">',
                                    '</span>'
                                );
                                ?>
                            </div>
                        <?php endif; ?>
                    </footer>
                </div>
            </article>

            <?php
            // Post navigation
            the_post_navigation(array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'plain-theme') . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'plain-theme') . '</span> <span class="nav-title">%title</span>',
            ));
            ?>

            <?php
            // Comments
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>
</main>

<?php
get_footer();