<?php
/**
 * קנט - Footer Template
 * 
 * @package Kanat
 * @since 1.0.0
 */
?>

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="footer-content container">
            
            <div class="footer-widgets">
                
                <div class="footer-section company-info">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p><?php _e('כי לטבע חוקים משלו', 'kanat'); ?></p>
                    
                    <?php if (get_theme_mod('kanat_company_description')) : ?>
                        <p><?php echo esc_html(get_theme_mod('kanat_company_description')); ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="footer-section quick-links">
                    <h4><?php _e('קישורים מהירים', 'kanat'); ?></h4>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_id'        => 'footer-menu',
                        'container'      => false,
                        'menu_class'     => 'footer-menu',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
                
                <div class="footer-section contact-info">
                    <h4><?php _e('יצירת קשר', 'kanat'); ?></h4>
                    
                    <?php if (get_theme_mod('kanat_phone')) : ?>
                        <p>
                            <strong><?php _e('טלפון:', 'kanat'); ?></strong> 
                            <a href="tel:<?php echo esc_attr(get_theme_mod('kanat_phone')); ?>">
                                <?php echo esc_html(get_theme_mod('kanat_phone')); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('kanat_email')) : ?>
                        <p>
                            <strong><?php _e('אימייל:', 'kanat'); ?></strong> 
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('kanat_email')); ?>">
                                <?php echo esc_html(get_theme_mod('kanat_email')); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('kanat_address')) : ?>
                        <p>
                            <strong><?php _e('כתובת:', 'kanat'); ?></strong><br>
                            <?php echo esc_html(get_theme_mod('kanat_address')); ?>
                        </p>
                    <?php endif; ?>
                </div>
                
                <?php if (is_active_sidebar('footer-widgets')) : ?>
                    <div class="footer-section footer-widgets-area">
                        <?php dynamic_sidebar('footer-widgets'); ?>
                    </div>
                <?php endif; ?>
                
            </div>
            
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p class="copyright">
                        &copy; <?php echo date('Y'); ?> 
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php bloginfo('name'); ?>
                        </a>
                        - <?php _e('כל הזכויות שמורות', 'kanat'); ?>
                    </p>
                    
                    <p class="developer-credit">
                        <?php _e('פותח על ידי:', 'kanat'); ?> 
                        <a href="mailto:D0527181611@GMAIL.COM">
                            <?php _e('דבורה זילברשטיין', 'kanat'); ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>
        
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>