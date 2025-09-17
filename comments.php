<?php
/**
 * The template for displaying comments
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title text-2xl font-bold mb-6">
            <?php
            $comments_number = get_comments_number();
            if ('1' === $comments_number) {
                printf(
                    esc_html__('One thought on &ldquo;%1$s&rdquo;', 'plain-theme'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx(
                        '%1$s thought on &ldquo;%2$s&rdquo;',
                        '%1$s thoughts on &ldquo;%2$s&rdquo;',
                        $comments_number,
                        'comments title',
                        'plain-theme'
                    )),
                    number_format_i18n($comments_number),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list space-y-6">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'callback'   => 'plain_theme_comment',
            ));
            ?>
        </ol>

        <?php
        the_comments_navigation(array(
            'prev_text' => __('Older comments', 'plain-theme'),
            'next_text' => __('Newer comments', 'plain-theme'),
        ));
        ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="no-comments"><?php esc_html_e('Comments are closed.', 'plain-theme'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply'          => __('Leave a Reply', 'plain-theme'),
        'title_reply_to'       => __('Leave a Reply to %s', 'plain-theme'),
        'cancel_reply_link'    => __('Cancel Reply', 'plain-theme'),
        'label_submit'         => __('Post Comment', 'plain-theme'),
        'class_form'           => 'comment-form bg-white p-6 rounded-lg shadow-md',
        'class_submit'         => 'submit bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors',
    ));
    ?>
</div>

<?php
/**
 * Custom comment callback
 */
function plain_theme_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class('comment bg-gray-50 p-4 rounded-lg'); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment-body">
            <div class="comment-meta flex items-center mb-3">
                <div class="comment-author vcard">
                    <?php echo get_avatar($comment, 40, '', '', array('class' => 'rounded-full mr-3')); ?>
                    <cite class="fn font-semibold"><?php comment_author_link(); ?></cite>
                </div>
                <div class="comment-metadata text-sm text-gray-600 ml-4">
                    <a href="<?php echo esc_url(get_comment_link($comment, $args)); ?>">
                        <time datetime="<?php comment_time('c'); ?>">
                            <?php printf(esc_html__('%1$s at %2$s', 'plain-theme'), get_comment_date(), get_comment_time()); ?>
                        </time>
                    </a>
                    <?php edit_comment_link(__('Edit', 'plain-theme'), '<span class="edit-link ml-2">', '</span>'); ?>
                </div>
            </div>

            <?php if ('0' == $comment->comment_approved) : ?>
                <p class="comment-awaiting-moderation text-yellow-600"><?php esc_html_e('Your comment is awaiting moderation.', 'plain-theme'); ?></p>
            <?php endif; ?>

            <div class="comment-content">
                <?php comment_text(); ?>
            </div>

            <?php
            comment_reply_link(array_merge($args, array(
                'add_below' => 'comment',
                'depth'     => $depth,
                'max_depth' => $args['max_depth'],
                'class'     => 'reply text-blue-600 hover:text-blue-800 text-sm',
            )));
            ?>
        </div>
    <?php
}
