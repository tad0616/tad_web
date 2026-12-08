<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(dirname(dirname(__DIR__)))) . '/mainfile.php';
require_once dirname(dirname(__DIR__)) . '/function.php';
// 防 CSRF：須帶有效的 XOOPS token
tad_web_chk_ajax_token();
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
$sort = 1;
foreach ((array) ($_POST['VideoID'] ?? []) as $VideoID) {
    if (!is_my_web_data('tad_web_video', 'VideoID', $VideoID)) {
        continue;
    }
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_video') . '` SET `VideoSort`=? WHERE `VideoID`=?';
    Utility::query($sql, 'ii', [$sort, $VideoID]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    $sort++;
}

echo _TAD_SORTED . '(' . date('Y-m-d H:i:s') . ')';
