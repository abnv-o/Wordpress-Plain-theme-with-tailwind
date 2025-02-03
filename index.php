<?php get_header(); ?>
<main>
    <?php 
    while (have_posts()) : the_post();
        the_content(); // Ensures Elementor content renders
    endwhile;
    ?>
</main>
<?php get_footer(); ?>
