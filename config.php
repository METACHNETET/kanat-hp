<?php
/**
 * קנאת - קרן לביטוח נזקי טבע וחקלאות
 * קובץ תצורה ראשי
 */

// הגדרות בסיסיות
define('SITE_NAME', 'קנאת - קרן לביטוח נזקי טבע וחקלאות');
define('SITE_DESCRIPTION', 'הגן על העסק שלך עם ביטוח של קנאת');
define('SITE_URL', 'http://localhost:8000');
define('BASE_PATH', dirname(__FILE__));

// הגדרות שפה
define('DEFAULT_LANGUAGE', 'he');
define('AVAILABLE_LANGUAGES', ['he', 'en']);

// הגדרות תצוגה
define('HERO_TITLE', 'קנאת - קרן לביטוח נזקי טבע וחקלאות<br>כי לטבע חוקים משלו');
define('HERO_SUBTITLE', 'הגן על העסק שלך עם ביטוח של קנאת');

// הגדרות תפריט
define('MENU_ITEMS', [
    'home' => ['text' => 'דף הבית', 'url' => '#home'],
    'insurance-branches' => ['text' => 'ענפי ביטוח', 'url' => '#insurance-branches'],
    'about' => ['text' => 'אודות', 'url' => '#about'],
    'whats-new' => ['text' => 'מה חדש?', 'url' => '#whats-new'],
    'customer-service' => ['text' => 'שירות לקוחות', 'url' => '#customer-service']
]);

// הגדרות נתיבים
define('ASSETS_PATH', '/assests');
define('IMAGES_PATH', ASSETS_PATH . '/img');
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');

// הגדרות טעינת קבצי CSS
define('CSS_FILES', [
    'main' => CSS_PATH . '/main.css',
    'header' => CSS_PATH . '/header.css',
    'hero' => CSS_PATH . '/hero.css'
]);

// הגדרות אבטחה
ini_set('display_errors', 1);
error_reporting(E_ALL);

// הגדרת אזור זמן
date_default_timezone_set('Asia/Jerusalem');

// טעינת הפונקציות
require_once BASE_PATH . '/function.php';
?>