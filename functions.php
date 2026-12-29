<?php
/**
 * Atelier Textile Premium - Theme Functions
 * Version portable : contenu géré via l'admin WordPress
 *
 * @package Atelier Textile Premium
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function atelier_textile_setup() {
    load_theme_textdomain('atelier-textile', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    register_nav_menus(array(
        'primary' => __('Menu Principal', 'atelier-textile'),
        'footer'  => __('Menu Footer', 'atelier-textile'),
    ));
}
add_action('after_setup_theme', 'atelier_textile_setup');

/**
 * Enqueue scripts and styles
 */
function atelier_textile_scripts() {
    wp_enqueue_style(
        'atelier-textile-styles',
        get_template_directory_uri() . '/css/styles.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_style(
        'atelier-textile-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&display=swap',
        array(),
        null
    );

    wp_enqueue_script(
        'atelier-textile-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0.0',
        true
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'atelier_textile_scripts');

/**
 * Register widget areas for footer
 */
function atelier_textile_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Column 1', 'atelier-textile'),
        'id'            => 'footer-column-1',
        'description'   => __('Première colonne du footer', 'atelier-textile'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-heading">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 2', 'atelier-textile'),
        'id'            => 'footer-column-2',
        'description'   => __('Deuxième colonne du footer', 'atelier-textile'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-heading">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 3', 'atelier-textile'),
        'id'            => 'footer-column-3',
        'description'   => __('Troisième colonne du footer', 'atelier-textile'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-heading">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'atelier_textile_widgets_init');

/**
 * Customizer: Contact information
 */
function atelier_textile_customize_register($wp_customize) {
    $wp_customize->add_section('atelier_contact_info', array(
        'title'    => __('Informations de Contact', 'atelier-textile'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('atelier_phone', array(
        'default'           => '+33123456789',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('atelier_phone', array(
        'label'   => __('Téléphone', 'atelier-textile'),
        'section' => 'atelier_contact_info',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('atelier_email', array(
        'default'           => 'contact@atelier-textile.fr',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_control('atelier_email', array(
        'label'   => __('Email', 'atelier-textile'),
        'section' => 'atelier_contact_info',
        'type'    => 'email',
    ));

    $wp_customize->add_setting('atelier_address', array(
        'default'           => '123 Rue des Créateurs, 75001 Paris',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('atelier_address', array(
        'label'   => __('Adresse', 'atelier-textile'),
        'section' => 'atelier_contact_info',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'atelier_textile_customize_register');

/**
 * Excerpt adjustments
 */
function atelier_textile_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'atelier_textile_excerpt_length');

function atelier_textile_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'atelier_textile_excerpt_more');

/**
 * Body classes
 */
function atelier_textile_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'atelier_textile_body_classes');
