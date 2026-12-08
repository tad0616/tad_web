<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(dirname(dirname(__DIR__)))) . '/mainfile.php';
require_once dirname(dirname(__DIR__)) . '/function.php';
// 防 CSRF：須帶有效的 XOOPS token
tad_web_chk_ajax_token();
$sort = 1;
// $msg  = "";
foreach ((array) ($_POST['li'] ?? []) as $PageID) {
    if (!is_my_web_data('tad_web_page', 'PageID', $PageID)) {
        continue;
    }
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_page') . '` SET `PageSort`=? WHERE `PageID`=?';
    Utility::query($sql, 'ii', [$sort, $PageID]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    // $msg .= "$sql<br>";
    $sort++;
}

echo _TAD_SORTED . '(' . date('Y-m-d H:i:s') . ')';
