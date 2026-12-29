<?php
/**
 * The header template for Atelier Textile Premium
 *
 * @package Atelier Textile Premium
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="skip-link"><?php esc_html_e('Aller au contenu principal', 'atelier-textile'); ?></a>

<header class="site-header" role="banner">
    <nav class="nav-container" role="navigation" aria-label="<?php esc_attr_e('Navigation principale', 'atelier-textile'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="<?php bloginfo('name'); ?> - <?php esc_attr_e('Accueil', 'atelier-textile'); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="logo-text">Atelier</span>
                <span class="logo-accent">Textile</span>
            <?php endif; ?>
        </a>

        <button class="nav-toggle" aria-label="<?php esc_attr_e('Ouvrir le menu', 'atelier-textile'); ?>" aria-expanded="false" aria-controls="nav-menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>

        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id'        => 'nav-menu',
            'menu_class'     => 'nav-menu',
            'container'      => false,
            'fallback_cb'    => 'atelier_textile_fallback_menu',
            'depth'          => 1,
        ));
        ?>
    </nav>
</header>

<?php
/**
 * Fallback menu if no menu is assigned
 */
function atelier_textile_fallback_menu() {
    echo '<ul class="nav-menu" id="nav-menu" role="menubar">';
    echo '<li role="none"><a href="' . esc_url(home_url('/#services')) . '" role="menuitem">' . esc_html__('Services', 'atelier-textile') . '</a></li>';
    echo '<li role="none"><a href="' . esc_url(home_url('/#process')) . '" role="menuitem">' . esc_html__('Processus', 'atelier-textile') . '</a></li>';
    echo '<li role="none"><a href="' . esc_url(home_url('/#galerie')) . '" role="menuitem">' . esc_html__('Galerie', 'atelier-textile') . '</a></li>';
    echo '<li role="none"><a href="' . esc_url(home_url('/#temoignages')) . '" role="menuitem">' . esc_html__('Avis', 'atelier-textile') . '</a></li>';
    echo '<li role="none"><a href="' . esc_url(home_url('/#contact')) . '" class="nav-cta" role="menuitem">' . esc_html__('Devis Gratuit', 'atelier-textile') . '</a></li>';
    echo '</ul>';
}
