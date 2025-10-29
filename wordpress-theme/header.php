<?php
/**
 * קנט - Header Template
 * 
 * @package Kanat
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e('דלג לתוכן הראשי', 'kanat'); ?>
    </a>

    <header id="masthead" class="site-header top-menu" role="banner">
        <div class="header-container">
            
            <!-- כניסה לאיזור אישי -->
            <div class="personal-area">
                <div class="rectangle" aria-hidden="true"></div>
                <img class="union" src="<?php echo get_template_directory_uri(); ?>/assets/images/union.png" alt="" aria-hidden="true" />
                <span class="personal-area-text"><?php _e('כניסה לאיזור אישי', 'kanat'); ?></span>
            </div>
            
            <!-- כפתורי פעולה -->
            <div class="header-actions">
                <button class="search-button" aria-label="<?php esc_attr_e('חיפוש', 'kanat'); ?>" type="button">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/search-icon.png" alt="" />
                </button>
                
                <button class="notifications-button" aria-label="<?php esc_attr_e('התראות', 'kanat'); ?>" type="button">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/notifications-icon.png" alt="" />
                </button>
                
                <div class="language-selector-wrapper">
                    <button class="language-selector" aria-label="<?php esc_attr_e('בחר שפה', 'kanat'); ?>" type="button">
                        <span><?php _e('English', 'kanat'); ?></span>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow.png" alt="" aria-hidden="true" />
                    </button>
                </div>
            </div>
            
            <!-- תפריט המבורגר (מובייל) -->
            <button class="hamburger-button" aria-label="<?php esc_attr_e('תפריט ראשי', 'kanat'); ?>" type="button">
                <span></span>
            </button>
            
            <!-- תפריט ניווט -->
            <nav class="main-navigation" aria-label="<?php esc_attr_e('תפריט ראשי', 'kanat'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'menu_class'     => 'navbar',
                    'fallback_cb'    => 'kanat_fallback_menu',
                ));
                ?>
            </nav>
            
            <!-- לוגו -->
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <div class="site-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <div class="site-title-wrapper">
                        <?php if (is_front_page() && is_home()) : ?>
                            <h1 class="site-title">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php bloginfo('name'); ?>
                                </a>
                            </h1>
                        <?php else : ?>
                            <p class="site-title">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php bloginfo('name'); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                        
                        <?php $description = get_bloginfo('description', 'display'); ?>
                        <?php if ($description || is_customize_preview()) : ?>
                            <p class="site-description"><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
        
        <!-- קו תחתון -->
        <img class="bottom-line" src="<?php echo get_template_directory_uri(); ?>/assets/images/line.png" alt="" aria-hidden="true" />
        
    </header><!-- #masthead -->