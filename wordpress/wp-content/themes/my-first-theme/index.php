<?php
/**
 * My First Theme - Index (Fallback) Template
 *
 * This is the fallback template.
 *
 * TEMPLATE HIERARCHY (WordPress priority order):
 * ─────────────────────────────────────────────────────────────
 * Page type           → WordPress tries these files in order:
 * ─────────────────────────────────────────────────────────────
 * Single post         → single.php → index.php
 * Static page         → page.php → index.php
 * Home/blog archive   → home.php → index.php
 * Category archive    → category.php → archive.php → index.php
 * Search results      → search.php → index.php
 * 404 not found       → 404.php → index.php
 * ─────────────────────────────────────────────────────────────
 *
 * If no specific template matches, WordPress falls back to index.php.
 * So index.php is required — it's the final catch-all.
 *
 * This file contains:
 * - get_header()  — outputs header.php
 * - The Loop      — queries and displays posts
 * - get_footer()  — outputs footer.php
 */

/**
 * get_header() outputs the header.php template.
 * This includes <!DOCTYPE>, <head>, wp_head(), opening <body>, etc.
 */
get_header();
?>

<!-- BLOG POST LOOP -->
<?php
if (have_posts()) {
    /**
     * THE WORDPRESS LOOP
     *
     * while (have_posts()) loops through each post that matched the query.
     * the_post() sets up the current post's data so we can access:
     *   - the_title()        — the post title
     *   - the_content()      — the post body
     *   - the_excerpt()      — short preview
     *   - get_the_date()     — publication date
     *   - get_the_author()   — post author name
     */
    while (have_posts()) {
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header">
                <?php
                /**
                 * the_title_attribute() escapes the title for safe HTML output.
                 * We use it inside the <h2> opening tag.
                 */
                ?>
                <h2 class="entry-title">
                    <a href="<?php the_permalink(); ?>" rel="bookmark">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <div class="entry-meta">
                    <?php
                    /**
                     * Display post metadata.
                     *
                     * These conditional tags check if the feature is enabled:
                     * - is_singular()     — is this a single post/page (vs. archive)?
                     * - is_home()         — is this the blog home?
                     * - is_archive()      — is this a category/tag/date archive?
                     */
                    printf(
                        esc_html__('By %s', 'my-first-theme'),
                        '<strong>' . get_the_author() . '</strong>'
                    );
                    ?>

                    <span class="separator"> | </span>

                    <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>
                </div><!-- .entry-meta -->
            </header><!-- .entry-header -->

            <div class="entry-content">
                <?php
                /**
                 * the_excerpt() outputs the post excerpt (short preview).
                 *
                 * If the user manually added an excerpt in the editor, it shows that.
                 * Otherwise, WordPress auto-generates it from the first 55 words.
                 */
                if (is_home() || is_archive() || is_search()) {
                    the_excerpt();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="read-more">
                        <?php esc_html_e('Read More', 'my-first-theme'); ?>
                    </a>
                    <?php
                } else {
                    /**
                     * the_content() outputs the full post content.
                     * It processes shortcodes, embeds, and other features.
                     *
                     * The null parameter is for pagination links if the post
                     * is split across multiple pages with <!--nextpage-->.
                     */
                    the_content();
                }
                ?>
            </div><!-- .entry-content -->

            <footer class="entry-footer">
                <?php
                /**
                 * Display post categories and tags.
                 *
                 * get_the_category() returns an array of category objects.
                 * get_the_tags()     returns an array of tag objects.
                 */
                $categories = get_the_category();
                if ($categories) {
                    echo '<div class="entry-categories">';
                    echo esc_html__('Categories: ', 'my-first-theme');
                    $cat_links = array();
                    foreach ($categories as $cat) {
                        $cat_links[] = '<a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a>';
                    }
                    echo implode(', ', $cat_links);
                    echo '</div>';
                }

                $tags = get_the_tags();
                if ($tags) {
                    echo '<div class="entry-tags">';
                    echo esc_html__('Tags: ', 'my-first-theme');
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

        <?php
    }

    /**
     * Post Navigation
     *
     * WordPress functions to link to prev/next posts.
     */
    the_posts_navigation();

} else {
    /**
     * No posts found.
     *
     * This runs if the query returned no posts.
     * For example, on a search page with no matching results.
     */
    ?>
    <article>
        <header class="entry-header">
            <h1 class="entry-title">
                <?php esc_html_e('Nothing Found', 'my-first-theme'); ?>
            </h1>
        </header><!-- .entry-header -->

        <div class="entry-content">
            <p>
                <?php esc_html_e('It looks like nothing was found at this location.', 'my-first-theme'); ?>
            </p>
        </div><!-- .entry-content -->
    </article><!-- #post-## -->
    <?php
}
?>
<!-- END LOOP -->

<?php
/**
 * get_footer() outputs the footer.php template.
 * This includes site footer, wp_footer(), closing </body>, </html>, etc.
 */
get_footer();
?>
