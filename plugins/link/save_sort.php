<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(dirname(dirname(__DIR__)))) . '/mainfile.php';
require_once dirname(dirname(__DIR__)) . '/function.php';
// 防 CSRF：須帶有效的 XOOPS token
tad_web_chk_ajax_token();
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
$sort = 1;
foreach ((array) ($_POST['LinkID'] ?? []) as $LinkID) {
    if (!is_my_web_data('tad_web_link', 'LinkID', $LinkID)) {
        continue;
    }
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_link') . '` SET `LinkSort`=? WHERE `LinkID`=?';
    Utility::query($sql, 'ii', [$sort, $LinkID]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    $sort++;
}

echo _TAD_SORTED . '(' . date('Y-m-d H:i:s') . ')';
