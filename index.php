<?php
/**
 * The main template file for Atelier Textile Premium
 *
 * This is the most generic template file and the one
 * that displays the home page when no other template matches.
 *
 * @package Atelier Textile Premium
 */

get_header();
?>

<main id="main-content" role="main" class="site-main">
    <div class="container">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content(
                            sprintf(
                                wp_kses(
                                    /* translators: %s: Name of current post. Only visible on screen readers */
                                    __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'atelier-textile'),
                                    array(
                                        'span' => array(
                                            'class' => array(),
                                        ),
                                    )
                                ),
                                get_the_title()
                            )
                        );
                        ?>
                    </div>
                </article>
                
                <?php
if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
            
            endwhile;
            
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('← Précédent', 'atelier-textile'),
                'next_text' => __('Suivant →', 'atelier-textile'),
            ));
        else :
            get_template_part('template-parts/content', 'none');
        endif;
        ?>
    </div>
</main>

<?php
get_footer();
