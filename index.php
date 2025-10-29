<?php
/**
 * קנאת - קרן לביטוח נזקי טבע וחקלאות
 * דף הבית הראשי
 */

// טעינת קובץ התצורה
require_once 'config.php';

// קבלת השפה הנוכחית
$current_language = get_current_language();
$is_rtl = ($current_language === 'he');
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">
<head>
    <?php echo get_meta_tags(); ?>
    <title><?php echo SITE_NAME; ?></title>
    
    <?php echo load_css_files(); ?>
    
    <!-- Google Fonts - Assistant -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Assistant', sans-serif;
            background-color: #ffffff;
        }
        
        .main-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content-wrapper {
            flex: 1;
        }
        
        /* סגנונות נוספים לאינטגרציה */
        .hero-section {
            position: relative;
            width: 100%;
            height: 669px;
            background: url('hero/img/rectangle-134.png') center/cover no-repeat;
        }
        
        .top-menu {
            position: relative;
            z-index: 10;
            margin-bottom: 0 !important;
        }
        
        .hero {
            margin-top: 0 !important;
            transform: translateY(0);
        }
        
        /* וידוא שאין רווח בין Header ל-Hero */
        .content-wrapper {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        
        /* רוחב מסך מלא */
        body {
            overflow-x: auto;
            width: 100vw;
        }
        
        /* התאמה לרוחב מסך מלא */
        .hero, .top-menu {
            width: 100vw !important;
            min-width: 1920px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- תפריט עליון -->
        <?php echo load_top_menu(); ?>
        <div class="content-wrapper">
            <!-- Hero Section -->
            <?php echo load_hero_component(); ?>
            
            <!-- כאן ניתן להוסיף סקציות נוספות -->
            <main id="main-content" role="main">
                <!-- תוכן עיקרי של האתר יבוא כאן -->
            </main>
        </div>
        
        <!-- Footer -->
        <?php echo load_footer(); ?>
    </div>
    
    <!-- JavaScript -->
    <script src="<?php echo JS_PATH; ?>/main.js"></script>
    
    <script>
        // JavaScript נוסף לאינטראקטיביות
        document.addEventListener('DOMContentLoaded', function() {
            // הוספת אירועים לכפתורים
            const heroButton = document.querySelector('.hero-button');
            if (heroButton) {
                heroButton.addEventListener('click', function() {
                    alert('מעבר לטופס יצירת קשר');
                    // כאן ניתן להוסיף ניווט לטופס או פתיחת modal
                });
            }
            
            // הוספת אירועים לתפריט השפה
            const languageSelector = document.querySelector('.language-selector');
            if (languageSelector) {
                languageSelector.addEventListener('click', function() {
                    // החלפת שפה
                    const currentLang = '<?php echo $current_language; ?>';
                    const newLang = currentLang === 'he' ? 'en' : 'he';
                    window.location.href = '?lang=' + newLang;
                });
            }
            
            // הוספת smooth scrolling לקישורי ניווט
            const navLinks = document.querySelectorAll('nav a[href^="#"]');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
</body>
</html>