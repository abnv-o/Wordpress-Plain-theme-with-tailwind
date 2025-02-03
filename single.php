<?php
get_header(); // Load the standard header
?>

<div class="elementor-container">
    <?php
    while (have_posts()) : the_post();
        the_content(); // LET ELEMENTOR CONTROL EVERYTHING
    endwhile;
    ?>
</div>

<?php
get_footer(); // Load the standard footer
?>
