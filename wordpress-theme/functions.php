<?php
/**
 * קנט - Functions and Definitions
 * 
 * @package Kanat
 * @since 1.0.0
 */

// מונע גישה ישירה
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function kanat_setup() {
    
    // תמיכה בתרגום
    load_theme_textdomain('kanat', get_template_directory() . '/languages');
    
    // תמיכה ב-RSS feeds אוטומטי
    add_theme_support('automatic-feed-links');
    
    // תמיכה בכותרת דינמית
    add_theme_support('title-tag');
    
    // תמיכה בתמונות מותאמות
    add_theme_support('post-thumbnails');
    
    // גדלי תמונות מותאמים
    add_image_size('kanat-hero', 1920, 669, true);
    add_image_size('kanat-featured', 800, 400, true);
    add_image_size('kanat-thumbnail', 300, 200, true);
    
    // תמיכה בלוגו מותאם
    add_theme_support('custom-logo', array(
        'height'      => 71,
        'width'       => 122,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    
    // תמיכה בתפריטים
    register_nav_menus(array(
        'primary' => __('תפריט ראשי', 'kanat'),
        'footer'  => __('תפריט תחתון', 'kanat'),
    ));
    
    // תמיכה ב-HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // תמיכה ברקעים מותאמים
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ));
    
    // תמיכה ב-Gutenberg
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    
    // צבעי ערכת הנושא עבור Gutenberg
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => __('סגול ראשי', 'kanat'),
            'slug'  => 'primary-purple',
            'color' => '#452a7a',
        ),
        array(
            'name'  => __('ירוק משני', 'kanat'),
            'slug'  => 'secondary-green',
            'color' => '#0AB285',
        ),
        array(
            'name'  => __('ירוק כהה', 'kanat'),
            'slug'  => 'accent-green',
            'color' => '#09a076',
        ),
    ));
}
add_action('after_setup_theme', 'kanat_setup');

/**
 * רישום ותור CSS ו-JavaScript
 */
function kanat_scripts() {
    
    // CSS Files
    wp_enqueue_style('kanat-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('kanat-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    wp_enqueue_style('kanat-header', get_template_directory_uri() . '/assets/css/header.css', array(), '1.0.0');
    wp_enqueue_style('kanat-hero', get_template_directory_uri() . '/assets/css/hero.css', array(), '1.0.0');
    
    // Google Fonts
    wp_enqueue_style('kanat-fonts', 'https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&display=swap', array(), null);
    
    // JavaScript Files
    wp_enqueue_script('kanat-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // הוסף את URL של האתר ל-JavaScript
    wp_localize_script('kanat-main', 'kanat_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('kanat_nonce'),
        'site_url' => home_url('/'),
    ));
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'kanat_scripts');

/**
 * רישום Sidebar ו-Widget Areas
 */
function kanat_widgets_init() {
    
    register_sidebar(array(
        'name'          => __('Sidebar ראשי', 'kanat'),
        'id'            => 'sidebar-1',
        'description'   => __('Sidebar ראשי של האתר', 'kanat'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widgets', 'kanat'),
        'id'            => 'footer-widgets',
        'description'   => __('אזור widgets בתחתית האתר', 'kanat'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'kanat_widgets_init');

/**
 * Fallback Menu
 */
function kanat_fallback_menu() {
    $menu_items = array(
        array('url' => '#customer-service', 'title' => 'שירות לקוחות'),
        array('url' => '#whats-new', 'title' => 'מה חדש?'),
        array('url' => '#about', 'title' => 'אודות'),
        array('url' => '#insurance-branches', 'title' => 'ענפי ביטוח'),
    );
    
    echo '<ul class="navbar">';
    foreach ($menu_items as $item) {
        echo '<li><a href="' . esc_url($item['url']) . '" class="menu-link">' . esc_html($item['title']) . '</a></li>';
    }
    echo '</ul>';
}

/**
 * Customizer הגדרות
 */
function kanat_customize_register($wp_customize) {
    
    // Company Information Section
    $wp_customize->add_section('kanat_company_info', array(
        'title'    => __('פרטי החברה', 'kanat'),
        'priority' => 30,
    ));
    
    // Company Description
    $wp_customize->add_setting('kanat_company_description', array(
        'default'           => 'קרן לביטוח נזקי טבע וחקלאות',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_company_description', array(
        'label'   => __('תיאור החברה', 'kanat'),
        'section' => 'kanat_company_info',
        'type'    => 'textarea',
    ));
    
    // Phone Number
    $wp_customize->add_setting('kanat_phone', array(
        'default'           => '1-800-KANAT',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_phone', array(
        'label'   => __('מספר טלפון', 'kanat'),
        'section' => 'kanat_company_info',
        'type'    => 'tel',
    ));
    
    // Email
    $wp_customize->add_setting('kanat_email', array(
        'default'           => 'info@kanat.co.il',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('kanat_email', array(
        'label'   => __('כתובת אימייל', 'kanat'),
        'section' => 'kanat_company_info',
        'type'    => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('kanat_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('kanat_address', array(
        'label'   => __('כתובת החברה', 'kanat'),
        'section' => 'kanat_company_info',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'kanat_customize_register');

/**
 * פונקציות נוספות
 */

// מגביל את אורך התקציר
function kanat_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'kanat_excerpt_length', 999);

// משנה את סיום התקציר
function kanat_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'kanat_excerpt_more');

// הוסף RTL לגופנים
function kanat_add_rtl_support() {
    wp_enqueue_style('kanat-rtl', get_template_directory_uri() . '/rtl.css', array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'kanat_add_rtl_support');

/**
 * Security enhancements
 */

// הסר מידע גרסה
function kanat_remove_version_info() {
    return '';
}
add_filter('the_generator', 'kanat_remove_version_info');

// הסר מטא תגים מיותרים
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

/**
 * Performance optimizations
 */

// הסר emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// נקה wp_head
remove_action('wp_head', 'wp_shortlink_wp_head');

/**
 * Include additional files
 */

// Include customizer
require get_template_directory() . '/inc/customizer.php';

// Include template functions
require get_template_directory() . '/inc/template-functions.php';

// Include template tags
require get_template_directory() . '/inc/template-tags.php';