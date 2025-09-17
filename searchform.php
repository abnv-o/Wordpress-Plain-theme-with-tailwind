<?php
/**
 * Template for displaying search forms
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="flex">
        <label class="sr-only" for="search-field">
            <?php esc_html_e('Search for:', 'plain-theme'); ?>
        </label>
        <input 
            type="search" 
            id="search-field" 
            class="search-field flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
            placeholder="<?php esc_attr_e('Search...', 'plain-theme'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s" 
        />
        <button 
            type="submit" 
            class="search-submit bg-blue-600 text-white px-6 py-2 rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
            <?php esc_html_e('Search', 'plain-theme'); ?>
        </button>
    </div>
</form>
