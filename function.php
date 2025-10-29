<?php
/**
 * קנאת - פונקציות עזר
 */

/**
 * פונקציה ליצירת תגי CSS
 */
function load_css_files() {
    $css_files = CSS_FILES;
    $output = '';
    
    foreach ($css_files as $name => $path) {
        $output .= "<link rel=\"stylesheet\" href=\"{$path}\" />\n    ";
    }
    
    // הוספת CSS של רכיבים נוספים
    $output .= "<link rel=\"stylesheet\" href=\"/topmenu/globals.css\" />\n    ";
    $output .= "<link rel=\"stylesheet\" href=\"/topmenu/styleguide.css\" />\n    ";
    $output .= "<link rel=\"stylesheet\" href=\"/topmenu/style.css\" />\n    ";
    $output .= "<link rel=\"stylesheet\" href=\"/hero/hero.css\" />\n    ";
    
    return $output;
}

/**
 * פונקציה ליצירת תפריט ניווט
 */
function generate_navigation_menu() {
    $menu_items = MENU_ITEMS;
    $output = '';
    
    foreach ($menu_items as $key => $item) {
        $class = "text-wrapper-" . (count($menu_items) - array_search($key, array_keys($menu_items)) + 2);
        $output .= "<a href=\"{$item['url']}\" class=\"{$class}\">{$item['text']}</a>\n  ";
    }
    
    return $output;
}

/**
 * פונקציה לטעינת header
 */
function load_header() {
    ob_start();
    include BASE_PATH . '/includes/header.php';
    return ob_get_clean();
}

/**
 * פונקציה לטעינת footer
 */
function load_footer() {
    ob_start();
    include BASE_PATH . '/includes/footer.php';
    return ob_get_clean();
}

/**
 * פונקציה לטעינת רכיב hero
 */
function load_hero_component() {
    ob_start();
    include BASE_PATH . '/components/hero.php';
    return ob_get_clean();
}

/**
 * פונקציה לטעינת תפריט עליון
 */
function load_top_menu() {
    ob_start();
    ?>
    <header class="top-menu" role="banner">
      <div class="group">
        <div class="div">
          <div class="rectangle" aria-hidden="true"></div>
          <img class="union" src="topmenu/img/union.png" alt="" aria-hidden="true" />
          <span class="text-wrapper">כניסה לאיזור אישי</span>
        </div>
        <div class="group-2">
          <button class="img-button" aria-label="חיפוש" type="button">
            <img class="image" src="topmenu/img/image.png" alt="" />
          </button>
          <button class="vector-button" aria-label="התראות" type="button">
            <img class="vector-icon" src="topmenu/img/Vector.png" alt="" />
          </button>
          <div class="group-3">
            <button class="language-selector" aria-label="בחר שפה" type="button">
              <span class="text-wrapper-2">English</span>
              <img class="vector-2" src="topmenu/img/arrow.png" alt="" aria-hidden="true" />
            </button>
          </div>
        </div>
        <button class="hamburger-button" aria-label="תפריט ראשי" type="button"></button>
        <nav class="navbar" aria-label="תפריט ראשי">
          <?php echo generate_navigation_menu(); ?>
        </nav>        
        <a href="#home" class="image-link" aria-label="דף הבית">
          <img class="image" src="topmenu/img/image-1.png" alt="לוגו" />
        </a>
      </div>
      <img class="bottom-line" src="topmenu/img/line.png" alt="" aria-hidden="true" />
    </header>
    <?php
    return ob_get_clean();
}

/**
 * פונקציה לבדיקת קיום קובץ
 */
function safe_include($file_path) {
    if (file_exists($file_path)) {
        return include $file_path;
    }
    return false;
}

/**
 * פונקציה להדפסת meta tags
 */
function get_meta_tags() {
    return '
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="' . SITE_DESCRIPTION . '" />
    <meta name="keywords" content="ביטוח חקלאי, נזקי טבע, קנאת, ביטוח" />
    <meta name="author" content="קנאת - קרן לביטוח נזקי טבע וחקלאות" />
    <meta property="og:title" content="' . SITE_NAME . '" />
    <meta property="og:description" content="' . SITE_DESCRIPTION . '" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="' . SITE_URL . '" />
    ';
}

/**
 * פונקציה לניקוי וסינון קלט
 */
function sanitize_input($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * פונקציה לבדיקת שפה נתמכת
 */
function is_valid_language($lang) {
    return in_array($lang, AVAILABLE_LANGUAGES);
}

/**
 * פונקציה לקבלת השפה הנוכחית
 */
function get_current_language() {
    $lang = isset($_GET['lang']) ? sanitize_input($_GET['lang']) : DEFAULT_LANGUAGE;
    return is_valid_language($lang) ? $lang : DEFAULT_LANGUAGE;
}
?>