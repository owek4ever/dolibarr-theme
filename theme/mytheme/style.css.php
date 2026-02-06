<?php
// Look for main.inc.php relative to the custom folder path
require_once __DIR__.'/../../../main.inc.php'; 
require_once DOL_DOCUMENT_ROOT.'/core/lib/functions2.lib.php';

define('ISLOADEDBYSTEELSHEET', '1');

// Load variables from local file
require __DIR__.'/theme_vars.inc.php';

top_httphead('text/css');

// Allow browser caching for performance
if (empty($dolibarr_nocache)) {
    header('Cache-Control: max-age=10800, public, must-revalidate');
}

// Normalize color variables for CSS injection
$colorbackvmenu1 = implode(',', colorStringToArray($colorbackvmenu1));

// Include global Dolibarr UI components (badges, buttons, etc)
require __DIR__.'/global.inc.php';
?>

/* --- Custom UI Overrides --- */

/* 1. Flatten the sidebar */
.vmenu, .vmenu .menu_contenu {
    border-right: none !important;
    border-bottom: none !important;
    background-color: rgb(<?php echo $colorbackvmenu1; ?>) !important;
}

/* 2. Rounded Search Bar */
input.search-input {
    border-radius: 20px !important;
    padding-left: 15px !important;
    border: 1px solid #ccc !important;
}

/* 3. Modern Sidebar Links */
.vmenu .menu_contenu a {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
    color: #bdc3c7 !important;
}

.vmenu .menu_contenu_full_active a {
    color: #ffffff !important;
    font-weight: bold !important;
    background: rgba(255,255,255,0.05) !important;
}

/* 4. Remove list borders for modern feel */
.list_titre {
    border-bottom: 2px solid #f0f0f0 !important;
    text-transform: none !important;
    font-weight: 600 !important;
}