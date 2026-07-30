<?php
/**
 * Main template fallback file
 *
 * @package FinAcc_Theme
 */

if (is_front_page()) {
    include(get_template_directory() . '/front-page.php');
} else {
    get_header(); ?>
    <main class="site-main-content">
        <section class="section-padding">
            <div class="container" style="max-width: 900px; margin: 0 auto; padding-top: 4rem; min-height: 60vh;">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <h1 class="visual-section-title" style="margin-bottom: 1.5rem; font-size: 2.5rem; color: #0F172A;"><?php the_title(); ?></h1>
                            <div class="entry-content" style="font-size: 1.1rem; color: #334155; line-height: 1.7;">
                                <?php the_content(); ?>
                            </div>
                        </article>
                        <?php
                    endwhile;
                else :
                    echo '<p>No se encontraron contenidos.</p>';
                endif;
                ?>
            </div>
        </section>
    </main>
    <?php get_footer();
}
