<?php
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
require_once __DIR__ . '/function.php';
// 防 CSRF：須帶有效的 XOOPS token
tad_web_chk_ajax_token();
$sort = 1;
$WebID = empty($_GET['WebID']) ? '' : (int) $_GET['WebID'];
chk_ajax_web_owner($WebID);
$display_plugins = [];
foreach ((array) ($_POST['tr'] ?? []) as $dirname) {
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_plugins') . '` SET `PluginSort`=? WHERE `PluginDirname`=? AND `WebID`=?';
    Utility::query($sql, 'isi', [$sort, $dirname, $WebID]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    $display_plugins[] = $dirname;
    $sort++;
}
// save_web_config('web_plugin_display_arr', implode(',', $display_plugins), $WebID);
mk_menu_var_file($WebID);
echo _TAD_SORTED . '(' . date('Y-m-d H:i:s') . ')';
