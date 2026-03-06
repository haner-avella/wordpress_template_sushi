<?php
/**
 * My First Theme - Single Post Template
 *
 * This template displays a single post.
 *
 * TEMPLATE HIERARCHY:
 * When WordPress displays a single post, it tries these files in order:
 * 1. single-{post-type}-{slug}.php  — e.g., single-post-hello-world.php
 * 2. single-{post-type}.php         — e.g., single-post.php
 * 3. single.php                     — ← WE ARE HERE
 * 4. singular.php
 * 5. index.php                      — fallback
 *
 * By creating single.php, WordPress prefers it over index.php for single posts.
 * This lets us display a single post differently than an archive of posts.
 *
 * Differences from index.php:
 * - Show the full post content (not excerpt)
 * - Show comments section
 * - Maybe different sidebar or layout
 * - Show post navigation (prev/next post)
 */

get_header();
?>

<?php
if (have_posts()) {
    while (have_posts()) {
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header">
                <h1 class="entry-title">
                    <?php the_title(); ?>
                </h1>

                <div class="entry-meta">
                    <?php
                    printf(
                        esc_html__('By %s', 'my-first-theme'),
                        '<strong>' . get_the_author() . '</strong>'
                    );
                    ?>

                    <span class="separator"> | </span>

                    <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>

                    <?php
                    /**
                     * Show category and tag links for single posts.
                     * On archives (index.php), we keep this compact.
                     * On single posts, we can be more verbose.
                     */
                    $categories = get_the_category();
                    if ($categories) {
                        echo '<span class="separator"> | </span>';
                        echo esc_html__('In ', 'my-first-theme');
                        $cat_links = array();
                        foreach ($categories as $cat) {
                            $cat_links[] = '<a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a>';
                        }
                        echo implode(', ', $cat_links);
                    }
                    ?>
                </div><!-- .entry-meta -->
            </header><!-- .entry-header -->

            <!-- FEATURED IMAGE -->
            <?php
            /**
             * Display the featured image if one was set.
             *
             * get_post_thumbnail_id() returns the image ID (or false if none).
             * has_post_thumbnail() is a shorthand for checking this.
             *
             * We added 'post-thumbnails' support in functions.php,
             * so this <img> tag will display in the editor.
             */
            if (has_post_thumbnail()) {
                ?>
                <div class="entry-featured-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
                <?php
            }
            ?>

            <div class="entry-content">
                <?php
                /**
                 * the_content() outputs the full post content.
                 *
                 * It processes:
                 * - Shortcodes (e.g., [gallery], [embed], custom shortcodes)
                 * - Embeds (YouTube, Twitter, etc.)
                 * - Paragraphs, images, formatting
                 *
                 * The second parameter is for pagination <!--nextpage--> breaks.
                 */
                the_content();

                /**
                 * wp_link_pages() generates pagination links if the post
                 * was split across multiple pages with <!--nextpage-->.
                 */
                wp_link_pages(array(
                    'before'         => '<div class="page-links">',
                    'after'          => '</div>',
                    'link_before'    => '<span>',
                    'link_after'     => '</span>',
                    'separator'      => ' ',
                    'pagelink'       => __('Page %', 'my-first-theme'),
                    'echo'           => 1,
                ));
                ?>
            </div><!-- .entry-content -->

            <footer class="entry-footer">
                <?php
                /**
                 * Display all tags for this post.
                 * On archives, we might not show tags.
                 * On single posts, we can emphasize them.
                 */
                $tags = get_the_tags();
                if ($tags) {
                    echo '<div class="entry-tags">';
                    echo '<strong>' . esc_html__('Tags:', 'my-first-theme') . '</strong> ';
                    $tag_links = array();
                    foreach ($tags as $tag) {
                        $tag_links[] = '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a>';
                    }
                    echo implode(', ', $tag_links);
                    echo '</div>';
                }
                ?>
            </footer><!-- .entry-footer -->

        </article><!-- #post-## -->

        <!-- POST NAVIGATION (prev/next) -->
        <?php
        /**
         * the_post_navigation() shows links to the previous and next post.
         *
         * This is nice for single posts so readers can browse related posts.
         */
        the_post_navigation();
        ?>

        <!-- COMMENTS SECTION -->
        <?php
        /**
         * comments_template() loads comments.php.
         *
         * This is WordPress' standard template for displaying comments and
         * the comment form. If comments.php doesn't exist, it uses a default.
         *
         * For now, we're using the WordPress default since we don't have comments.php.
         */
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>

        <?php
    }
} else {
    /**
     * No post found.
     * This shouldn't happen on a single post, but handle it just in case.
     */
    ?>
    <article>
        <h1><?php esc_html_e('Post Not Found', 'my-first-theme'); ?></h1>
    </article>
    <?php
}
?>

<?php get_footer(); ?>
