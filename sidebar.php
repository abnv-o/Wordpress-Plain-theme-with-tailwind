<?php
/**
 * The sidebar containing the main widget area
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area">
    <div class="bg-white rounded-lg shadow-md p-6">
        <?php dynamic_sidebar('sidebar-1'); ?>
    </div>
</aside>
