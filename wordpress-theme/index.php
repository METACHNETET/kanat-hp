<?php
/**
 * קנט - דף הבית ראשי
 * 
 * זהו הקובץ הראשי של ערכת הנושא לוורדפרס
 * 
 * @package Kanat
 * @since 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    
    <?php if (is_home() || is_front_page()) : ?>
        <!-- Hero Section -->
        <?php get_template_part('template-parts/hero-section'); ?>
    <?php endif; ?>
    
    <?php if (have_posts()) : ?>
        
        <div class="container">
            <div class="posts-grid">
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                
                                <div class="entry-meta">
                                    <time datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                    <?php if (get_the_category()) : ?>
                                        <span class="categories">
                                            <?php the_category(', '); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>
                            
                            <div class="entry-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more btn">
                                    קרא עוד
                                </a>
                            </footer>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            </div>
            
            <!-- Navigation -->
            <?php 
            the_posts_navigation(array(
                'prev_text' => __('פוסטים קודמים', 'kanat'),
                'next_text' => __('פוסטים חדשים יותר', 'kanat'),
            )); 
            ?>
            
        </div>
        
    <?php else : ?>
        
        <div class="container">
            <div class="no-posts">
                <h1><?php _e('לא נמצאו פוסטים', 'kanat'); ?></h1>
                <p><?php _e('מצטערים, לא נמצאו פוסטים תואמים לחיפוש שלך.', 'kanat'); ?></p>
                
                <?php if (is_search()) : ?>
                    <div class="search-form-container">
                        <?php get_search_form(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    <?php endif; ?>
    
</main>

<?php
get_sidebar();
get_footer();
?>