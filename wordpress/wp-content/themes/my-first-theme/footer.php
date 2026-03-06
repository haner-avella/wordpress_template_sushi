<?php
/**
 * My First Theme - Footer Template
 *
 * This file is included at the bottom of every page using get_footer().
 *
 * It closes the HTML structure opened in header.php:
 * - Closes </div> (container)
 * - Closes </main> (site-main)
 * - Site footer with copyright
 * - wp_footer() hook (critical for plugins and admin bar)
 * - Closes </body> and </html>
 */
?>
        </div><!-- .container -->
    </main><!-- .site-main -->

    <!-- SITE FOOTER -->
    <footer class="site-footer">
        <div class="container">
            <p class="footer-copyright">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
                All rights reserved.
            </p>
        </div><!-- .container -->
    </footer><!-- .site-footer -->

    <?php
    /**
     * wp_footer() is a critical hook.
     *
     * WordPress calls this at the very end of the page to output:
     * - JavaScript code (via wp_enqueue_script)
     * - Admin bar (if user is logged in)
     * - Anything plugins want to output before </body>
     *
     * It MUST be included before closing </body> or WordPress features will break.
     */
    wp_footer();
    ?>

</body>
</html>
