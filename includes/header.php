<?php
/**
 * Header חלק עליון של האתר
 */
?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="description" content="<?php echo SITE_DESCRIPTION; ?>" />
<meta name="keywords" content="ביטוח חקלאי, נזקי טבע, קנאת, ביטוח" />
<meta name="author" content="קנאת - קרן לביטוח נזקי טבע וחקלאות" />

<!-- Open Graph Meta Tags -->
<meta property="og:title" content="<?php echo SITE_NAME; ?>" />
<meta property="og:description" content="<?php echo SITE_DESCRIPTION; ?>" />
<meta property="og:type" content="website" />
<meta property="og:url" content="<?php echo SITE_URL; ?>" />

<!-- Favicon -->
<link rel="icon" type="image/png" href="hero/img/logo.png" />
<link rel="apple-touch-icon" href="hero/img/logo.png" />

<!-- CSS Files -->
<?php echo load_css_files(); ?>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&display=swap" rel="stylesheet">