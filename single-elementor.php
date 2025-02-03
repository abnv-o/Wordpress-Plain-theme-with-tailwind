<?php
/**
 * Template Name: Elementor Full Control
 * Template Post Type: post
 */
get_header();
?>

<div class="elementor-container">
    <?php
    while (have_posts()) : the_post();
        the_content(); // FULL ELEMENTOR CONTROL
    endwhile;
    ?>
</div>

<?php get_footer(); ?>
