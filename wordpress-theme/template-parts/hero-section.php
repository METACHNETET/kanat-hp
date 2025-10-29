<?php
/**
 * Hero Section Template Part
 * 
 * @package Kanat
 * @since 1.0.0
 */

// קבלת נתונים מ-Customizer או מברירת מחדל
$hero_title = get_theme_mod('kanat_hero_title', 'קנט - קרן לביטוח נזקי טבע וחקלאות');
$hero_subtitle_1 = get_theme_mod('kanat_hero_subtitle_1', 'כי לטבע חוקים משלו');
$hero_subtitle_2 = get_theme_mod('kanat_hero_subtitle_2', 'הגן על העסק שלך עם ביטוח של קנט');
$hero_button_text = get_theme_mod('kanat_hero_button_text', 'לפרטים נוספים');
$hero_button_url = get_theme_mod('kanat_hero_button_url', '#contact');
$hero_background = get_theme_mod('kanat_hero_background', get_template_directory_uri() . '/assets/images/hero-background.jpg');
?>

<section class="hero" style="background-image: url('<?php echo esc_url($hero_background); ?>');">
    
    <!-- תמונת services -->
    <img class="services-image" src="<?php echo get_template_directory_uri(); ?>/assets/images/services.png" alt="" aria-hidden="true" />
    
    <div class="hero-content">
        
        <!-- לוגו Hero -->
        <?php if (has_custom_logo()) : ?>
            <div class="hero-logo">
                <?php the_custom_logo(); ?>
            </div>
        <?php else : ?>
            <img class="hero-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" />
        <?php endif; ?>
        
        <!-- כותרת ראשית -->
        <h1 class="hero-title">
            <?php echo esc_html($hero_title); ?><br>
            <?php echo esc_html($hero_subtitle_1); ?>
        </h1>
        
        <!-- כותרת משנית -->
        <p class="hero-subtitle">
            <?php echo esc_html($hero_subtitle_2); ?>
        </p>
        
        <!-- כפתור קריאה לפעולה -->
        <a href="<?php echo esc_url($hero_button_url); ?>" class="hero-button btn">
            <?php echo esc_html($hero_button_text); ?>
        </a>
        
    </div>
    
</section>