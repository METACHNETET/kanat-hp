<?php
/**
 * Template functions and definitions
 * 
 * @package Kanat
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * פונקציות עזר לתבנית
 */

/**
 * הצגת לוגו מותאם או לוגו ברירת מחדל
 */
function kanat_display_logo() {
    $custom_logo_id = get_theme_mod('custom_logo');
    
    if ($custom_logo_id) {
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
        echo '<img src="' . esc_url($logo[0]) . '" alt="' . get_bloginfo('name') . '" class="site-logo" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/logo.png" alt="' . get_bloginfo('name') . '" class="site-logo" />';
    }
}

/**
 * הצגת תפריט עם fallback
 */
function kanat_display_nav_menu($location) {
    if (has_nav_menu($location)) {
        wp_nav_menu(array(
            'theme_location' => $location,
            'menu_class'     => 'navbar',
            'container'      => false,
            'depth'          => 1,
        ));
    } else {
        kanat_fallback_menu();
    }
}

/**
 * קיצור טקסט עם שמירה על מילים שלמות
 */
function kanat_trim_text($text, $length = 100, $more = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    
    return $text . $more;
}

/**
 * בדיקה אם הדף הוא עמוד הבית
 */
function kanat_is_front_page() {
    return is_front_page() || is_home();
}

/**
 * הצגת breadcrumbs
 */
function kanat_breadcrumbs() {
    if (!kanat_is_front_page()) {
        echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Breadcrumbs', 'kanat') . '">';
        echo '<a href="' . home_url() . '">' . __('בית', 'kanat') . '</a>';
        
        if (is_category() || is_single()) {
            echo ' > ';
            the_category(', ');
            if (is_single()) {
                echo ' > ';
                the_title();
            }
        } elseif (is_page()) {
            echo ' > ';
            the_title();
        }
        
        echo '</nav>';
    }
}

/**
 * הצגת מידע על הכותב
 */
function kanat_author_info() {
    $author_id = get_the_author_meta('ID');
    $author_name = get_the_author();
    $author_url = get_author_posts_url($author_id);
    
    echo '<div class="author-info">';
    echo '<span>' . __('נכתב על ידי:', 'kanat') . ' </span>';
    echo '<a href="' . esc_url($author_url) . '">' . esc_html($author_name) . '</a>';
    echo '</div>';
}

/**
 * הצגת תאריך פרסום
 */
function kanat_post_date() {
    echo '<time class="entry-date" datetime="' . get_the_date('c') . '">';
    echo get_the_date();
    echo '</time>';
}

/**
 * הצגת קטגוריות הפוסט
 */
function kanat_post_categories() {
    $categories = get_the_category();
    if (!empty($categories)) {
        echo '<div class="post-categories">';
        foreach($categories as $category) {
            echo '<a href="' . get_category_link($category->term_id) . '" class="category-link">';
            echo esc_html($category->name);
            echo '</a>';
        }
        echo '</div>';
    }
}

/**
 * הצגת תגיות הפוסט
 */
function kanat_post_tags() {
    $tags = get_the_tags();
    if (!empty($tags)) {
        echo '<div class="post-tags">';
        echo '<span>' . __('תגיות:', 'kanat') . ' </span>';
        foreach($tags as $tag) {
            echo '<a href="' . get_tag_link($tag->term_id) . '" class="tag-link">';
            echo esc_html($tag->name);
            echo '</a>';
        }
        echo '</div>';
    }
}