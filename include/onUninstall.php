<?php

use XoopsModules\Tad_web\Update;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_uninstall_tad_web(&$module)
{
    global $xoopsDB;
    Update::uninstall_sql();
    $date = date('Ymd');
    rename(XOOPS_ROOT_PATH . '/uploads/tad_web', XOOPS_ROOT_PATH . "/uploads/tad_web_bak_{$date}");

    return true;
}
