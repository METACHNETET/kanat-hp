<?php
/**
 * Customizer additions
 * 
 * @package Kanat
 * @since 1.0.0
 */

/**
 * Hero Section Customizer
 */
function kanat_hero_customizer($wp_customize) {
    
    // Hero Section
    $wp_customize->add_section('kanat_hero_section', array(
        'title'    => __('Hero Section', 'kanat'),
        'priority' => 25,
    ));
    
    // Hero Title
    $wp_customize->add_setting('kanat_hero_title', array(
        'default'           => 'קנט - קרן לביטוח נזקי טבע וחקלאות',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_hero_title', array(
        'label'   => __('כותרת ראשית', 'kanat'),
        'section' => 'kanat_hero_section',
        'type'    => 'text',
    ));
    
    // Hero Subtitle 1
    $wp_customize->add_setting('kanat_hero_subtitle_1', array(
        'default'           => 'כי לטבע חוקים משלו',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_hero_subtitle_1', array(
        'label'   => __('כותרת משנה 1', 'kanat'),
        'section' => 'kanat_hero_section',
        'type'    => 'text',
    ));
    
    // Hero Subtitle 2
    $wp_customize->add_setting('kanat_hero_subtitle_2', array(
        'default'           => 'הגן על העסק שלך עם ביטוח של קנט',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_hero_subtitle_2', array(
        'label'   => __('כותרת משנה 2', 'kanat'),
        'section' => 'kanat_hero_section',
        'type'    => 'text',
    ));
    
    // Hero Button Text
    $wp_customize->add_setting('kanat_hero_button_text', array(
        'default'           => 'לפרטים נוספים',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('kanat_hero_button_text', array(
        'label'   => __('טקסט הכפתור', 'kanat'),
        'section' => 'kanat_hero_section',
        'type'    => 'text',
    ));
    
    // Hero Button URL
    $wp_customize->add_setting('kanat_hero_button_url', array(
        'default'           => '#contact',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('kanat_hero_button_url', array(
        'label'   => __('קישור הכפתור', 'kanat'),
        'section' => 'kanat_hero_section',
        'type'    => 'url',
    ));
    
    // Hero Background
    $wp_customize->add_setting('kanat_hero_background', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'kanat_hero_background', array(
        'label'    => __('תמונת רקע', 'kanat'),
        'section'  => 'kanat_hero_section',
        'settings' => 'kanat_hero_background',
    )));
}
add_action('customize_register', 'kanat_hero_customizer');