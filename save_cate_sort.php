<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
require_once __DIR__ . '/function.php';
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
