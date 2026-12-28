<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
require_once __DIR__ . '/function.php';
// 防 CSRF：須帶有效的 XOOPS token
tad_web_chk_ajax_token();
$sort = 1;
if (isset($_POST['CateID'])) {
    foreach ((array) $_POST['CateID'] as $CateID) {
        if (!is_my_web_data('tad_web_cate', 'CateID', $CateID)) {
            continue;
        }
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_cate') . '` SET `CateSort`=? WHERE `CateID`=?';
        Utility::query($sql, 'ii', [$sort, $CateID]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
        $sort++;
    }
    echo _TAD_SORTED . '(' . date('Y-m-d H:i:s') . ')';
}
