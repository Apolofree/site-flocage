<?php
/**
 * The front page template file for Atelier Textile Premium
 *
 * If the user has set a static page as the front page, this template
 * displays its content. Otherwise, it shows the latest posts.
 *
 * @package Atelier Textile Premium
 */

get_header();
?>

<main id="main-content" role="main" class="site-main">
    
    <?php
    // Check if a static page is set as front page
    $front_page_id = get_option('page_on_front');
    
    if ($front_page_id) {
        // Display the static front page content
        $front_page = get_post($front_page_id);
        if ($front_page) {
            setup_postdata($front_page);
            ?>
            <article id="post-<?php echo esc_attr($front_page->ID); ?>" <?php post_class('front-page-content', $front_page); ?>>
                <div class="entry-content">
                    <?php echo apply_filters('the_content', $front_page->post_content); ?>
                </div>
            </article>
            <?php
            wp_reset_postdata();
        }
    } else {
        // No static page set, show latest posts
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                    </header>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            the_posts_pagination();
        else :
            get_template_part('template-parts/content', 'none');
        endif;
    }
    ?>
    
</main>

<?php
get_footer();
