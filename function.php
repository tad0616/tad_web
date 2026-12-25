<?php

use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Tools as TadWebTools;

// 清除快取或更新模組後的第一個請求，核心還沒載入各模組的 preloads，類別要自行載入
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_web\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_web/preloads/autoloader.php';
}
// 網站設定頁與頁尾的快速登入會用到，沒有安裝 tad_login 時略過
if (!class_exists('XoopsModules\Tad_login\Tools') && is_file(XOOPS_ROOT_PATH . '/modules/tad_login/preloads/autoloader.php')) {
    require XOOPS_ROOT_PATH . '/modules/tad_login/preloads/autoloader.php';
}

require_once __DIR__ . '/include/token.php';

// 交給佈景的選單（佈景直接輸出 title，依 XOOPS 慣例須先跳脫），遞迴處理子選單
if (!function_exists('tad_web_escape_menu_titles')) {
    function tad_web_escape_menu_titles($menu)
    {
        if (!is_array($menu)) {
            return $menu;
        }
        foreach ($menu as $k => $item) {
            if (!is_array($item)) {
                continue;
            }
            if (isset($item['title']) && is_string($item['title'])) {
                $menu[$k]['title'] = htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8');
            }
            if (isset($item['submenu']) && is_array($item['submenu'])) {
                $menu[$k]['submenu'] = tad_web_escape_menu_titles($item['submenu']);
            }
        }

        return $menu;
    }
}

// 將清單（陣列或以分隔符號串接的字串）轉成「值 => true」的對照表，供樣板以 isset() 判斷，
// 取代樣板中的 |in_array（Smarty 4 會對未註冊的 PHP 函式修飾器發出棄用通知）
if (!function_exists('tad_web_value_map')) {
    function tad_web_value_map($list, $separator = ',')
    {
        if (is_string($list)) {
            $list = '' === $list ? [] : explode($separator, $list);
        }
        if (!is_array($list)) {
            return [];
        }
        $map = [];
        foreach ($list as $value) {
            if (is_scalar($value) && '' !== (string) $value) {
                $map[(string) $value] = true;
            }
        }

        return $map;
    }
}

defined('_EZCLASS') || define('_EZCLASS', 'https://class.tn.edu.tw');
defined('_IS_EZCLASS') || define('_IS_EZCLASS', XOOPS_URL == _EZCLASS);
$is_ezclass = _IS_EZCLASS;

// 本模組的附件改用 TadWebTools::files()；其他模組（例如 apply）載入本檔後仍會用到 $TadUpFiles
$TadUpFiles = new TadUpFiles('tad_web');

$subdir = isset($WebID) ? "/{$WebID}" : '';
$TadUpFiles->set_dir('subdir', $subdir);

require_once XOOPS_ROOT_PATH . '/modules/tad_web/class/WebCate.php';

//判斷是否對該模組有管理權限

$LoginMemID = $LoginMemName = $LoginMemNickName = $LoginWebID = $LoginParentID = $LoginParentName = $LoginParentMemID = '';
$MyWebs     = [];
$isMyWeb    = false;
if ($xoopsUser) {
    if (!isset($_SESSION['tad_web_adm'])) {
        $_SESSION['tad_web_adm'] = $xoopsUser->isAdmin();
    }
    //我的班級ID（陣列）
    $MyWebs = TadWebTools::MyWebID('all');

    //目前瀏覽的是否是我的班級？
    $isMyWeb = (!empty($_SESSION['tad_web_adm'])) ? true : in_array($WebID, $MyWebs);
} else {
    $LoginMemID       = isset($_SESSION['LoginMemID']) ? $_SESSION['LoginMemID'] : null;
    $LoginMemName     = isset($_SESSION['LoginMemName']) ? $_SESSION['LoginMemName'] : null;
    $LoginMemNickName = isset($_SESSION['LoginMemNickName']) ? $_SESSION['LoginMemNickName'] : null;
    $LoginWebID       = isset($_SESSION['LoginWebID']) ? $_SESSION['LoginWebID'] : null;

    $LoginParentID    = isset($_SESSION['LoginParentID']) ? $_SESSION['LoginParentID'] : null;
    $LoginParentName  = isset($_SESSION['LoginParentName']) ? $_SESSION['LoginParentName'] : null;
    $LoginParentMemID = isset($_SESSION['LoginParentMemID']) ? $_SESSION['LoginParentMemID'] : null;
}

//區塊位置
xoops_loadLanguage('main', 'tad_web');
$BlockPositionTitle = ['block1' => _MD_TCW_TOP_CENTER_BLOCK, 'block2' => _MD_TCW_TOP_LEFT_BLOCK, 'block3' => _MD_TCW_TOP_LEFT_BLOCK, 'block4' => _MD_TCW_BOTTOM_CENTER_BLOCK, 'block5' => _MD_TCW_BOTTOM_LEFT_BLOCK, 'block6' => _MD_TCW_BOTTOM_RIGHT_BLOCK, 'side' => _MD_TCW_SIDE_BLOCK, 'uninstall' => _MD_TCW_UNINSTALL_BLOCK];

/********************* 自訂函數 *********************/

// 清除多人網頁的內部區塊的值（web_blocks.json 是舊版所有人共用的暫存檔）
function clear_block_cache($WebID)
{
    foreach (['web_blocks.json', 'web_blocks_guest.json', 'web_blocks_rss.json'] as $name) {
        $web_blocks_file = XOOPS_VAR_PATH . "/tad_web/$WebID/{$name}";
        is_file($web_blocks_file) && unlink($web_blocks_file);
    }
    clear_power_cache($WebID);
}

// 清除額外設定的儲存值
function clear_plugin_setup($WebID, $plugin)
{
    $plugin_setup_values_file = XOOPS_VAR_PATH . "/tad_web/$WebID/$plugin/setup_values.json";
    is_file($plugin_setup_values_file) && unlink($plugin_setup_values_file);
}

// 清除小幫手設定的儲存值
function clear_assistant_cache($WebID, $plugin)
{
    $assistant_cache_file = XOOPS_VAR_PATH . "/tad_web/$WebID/$plugin/assistants.json";
    if (file_exists($assistant_cache_file)) {
        unlink($assistant_cache_file);
    }

}

// 清除所有網站設定值
function clear_tad_web_config($WebID)
{
    $tad_web_config_file = XOOPS_VAR_PATH . "/tad_web/$WebID/tad_web_config.json";
    if (file_exists($tad_web_config_file)) {
        unlink($tad_web_config_file);
    }
}

// 清除通知
function clear_tad_web_notice()
{
    $tad_web_notice_file = XOOPS_VAR_PATH . "/tad_web/tad_web_notice.json";
    if (file_exists($tad_web_notice_file)) {
        unlink($tad_web_notice_file);
    }
}

// 清除我的網站資料
function clear_my_webs_data($WebID)
{
    global $xoopsUser;
    if ($xoopsUser) {

        $uid = (!empty($_SESSION['tad_web_adm']) && isset($_SESSION['tad_web'][$WebID]['WebOwnerUid'])) ? $_SESSION['tad_web'][$WebID]['WebOwnerUid'] : $xoopsUser->uid();

        $my_webs_data_file = XOOPS_VAR_PATH . "/tad_web/my_webs_data/$uid.json";
        if (file_exists($my_webs_data_file)) {
            unlink($my_webs_data_file);
        }
        unset($_SESSION['tad_web'][$WebID]);
    }
}

// 清除權限設定值
function clear_power_cache($WebID)
{
    $power_cache_file = XOOPS_VAR_PATH . "/tad_web/$WebID/web_power.json";
    if (file_exists($power_cache_file)) {
        unlink($power_cache_file);
    }
}

//取得已安裝的區塊
function get_blocks($WebID)
{
    global $xoopsDB;
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `WebID`=? ORDER BY `BlockSort`';
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $Blocks = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $Blocks[] = $all;
    }

    return $Blocks;
}

//取得區塊
function get_block($BlockID)
{
    global $xoopsDB;
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `BlockID`=?';
    $result = Utility::query($sql, 'i', [$BlockID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $block = $xoopsDB->fetchArray($result);
    return $block;
}

//取得所有區塊設定
function get_dir_blocks($mode = '')
{
    global $xoopsConfig;
    $dir_blocks_file = XOOPS_ROOT_PATH . '/uploads/tad_web/dir_blocks.json';
    if (file_exists($dir_blocks_file) and '' == $mode) {
        $Config = get_json_file($dir_blocks_file);
    } else {
        is_file($dir_blocks_file) && unlink($dir_blocks_file);
        $Config  = [];
        $plugins = get_dir_plugins();

        foreach ($plugins as $plugin) {
            $config_blocks_file = XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$plugin}/config_blocks.php";
            if (file_exists($config_blocks_file)) {
                require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$plugin}/langs/{$xoopsConfig['language']}.php";
                include $config_blocks_file;
                $Config[$plugin] = $blocksArr;
                $blocksArr       = [];
            }
        }

        put_json_file($dir_blocks_file, $Config);
    }

    return $Config;
}

//寫入 json 設定檔
function put_json_file($file, $array)
{
    is_file($file) && unlink($file);
    $json = json_encode($array, JSON_UNESCAPED_UNICODE);
    file_put_contents($file, $json);
}

//讀出 json 設定檔陣列
function get_json_file($file)
{
    $array = json_decode(file_get_contents($file), true);

    return $array;
}

//取得各外掛及系統所有區塊(onUpdate.php)
function get_all_blocks($value = 'title')
{

    $myts         = \MyTextSanitizer::getInstance();
    $block_option = [];
    //來自plugin的區塊
    $allBlockConfig = get_dir_blocks();

    foreach ($allBlockConfig as $plugin => $blockConfig) {
        foreach ($blockConfig as $func => $block) {
            if ('plugin' === $value) {
                $block_option[$func] = $plugin;
            } elseif (isset($block[$value]) and 'config' === $value) {
                $block_option[$func] = $block['config'];
            } elseif (isset($block[$value]) and 'tpl' === $value) {
                $block_option[$func] = $block['tpl'];
            } elseif (isset($block[$value]) and 'position' === $value) {
                $block_option[$func] = $block['position'];
            } else {
                $name                = $myts->htmlSpecialChars($block['name']);
                $block_option[$func] = $name;
            }
        }
    }

    return $block_option;
}

function get_position_blocks($WebID, $BlockPosition, $plugin = '')
{
    global $xoopsDB, $plugin_menu_var;
    if ('uninstall' === $BlockPosition) {
        //找出這個網站已經安裝的分享區塊
        if (empty($plugin)) {
            $share_blocks_id  = get_share_blocks($WebID);
            $all_share_blocks = is_array($share_blocks_id) ? implode(',', $share_blocks_id) : '';
            $andShareBlocks   = empty($all_share_blocks) ? '' : "AND a.`BlockID` NOT IN ({$all_share_blocks})";
            $andBlockPosition = "(a.`WebID`='{$WebID}' AND (a.`BlockPosition`='uninstall' OR a.`BlockPosition`='')) OR (a.`plugin`='share' AND a.`WebID`!='{$WebID}' {$andShareBlocks})";
        } else {
            $andBlockPosition = "(a.`WebID`='{$WebID}' AND (a.`BlockPosition`='uninstall' OR a.`BlockPosition`='') AND a.`plugin`='{$plugin}' )";
        }
    } else {
        $andBlockPosition = empty($plugin) ? "a.`WebID`='{$WebID}' and a.`BlockPosition`='{$BlockPosition}'" : "a.`WebID`='{$WebID}' and a.`BlockPosition`='{$BlockPosition}' and a.`plugin`='{$plugin}'";
    }

    $sql = 'SELECT a.*, b.`PluginTitle` FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` AS a
    LEFT JOIN `' . $xoopsDB->prefix('tad_web_plugins') . '` AS b ON a.`plugin` = b.`PluginDirname` AND a.`WebID` = b.`WebID`
    WHERE ' . $andBlockPosition . ' ORDER BY a.`BlockSort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $Blocks = [];
    $i      = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $plugin = $all['plugin'];
        if ('custom' !== $plugin and 'share' !== $plugin and 'system' !== $plugin) {
            if (empty($plugin_menu_var[$plugin])) {
                continue;
            }
        }

        $Blocks[$i]               = $all;
        $Blocks[$i]['BlockShare'] = !empty($all['ShareFrom']) ? 1 : 0;
        $BlockEnable              = 1 == $all['BlockEnable'] ? '1' : '0';
        $config                   = json_decode($all['BlockConfig'], true);
        $Blocks[$i]['config']     = is_array($config) ? $config : [];

        $Blocks[$i]['icon'] = "<img src=\"images/show{$BlockEnable}.gif\" id=\"{$all['BlockID']}_icon\" alt=\"{$all['BlockTitle']}\" title=\"{$BlockEnable}\" style=\"cursor: pointer;\" onClick=\"enableBlock('{$all['BlockID']}')\" >";
        $i++;
    }

    return $Blocks;
}

//取得某網站有使用的分享區塊ID
function get_share_blocks($WebID)
{
    global $xoopsDB;
    $share_blocks = [];
    $sql          = 'SELECT `ShareFrom` FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `WebID`=? AND `plugin`=? AND `ShareFrom` > 0';
    $result       = Utility::query($sql, 'is', [$WebID, 'custom']) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($ShareFromID) = $xoopsDB->fetchRow($result)) {
        $share_blocks[] = $ShareFromID;
    }

    if (empty($share_blocks)) {
        return;
    }

    return $share_blocks;
}

//取得所有顯示的區塊
function get_web_blocks($WebID, $plugin = '', $BlockEnable = 1)
{
    global $xoopsDB;
    $andBlockPlugin = empty($plugin) ? '' : "AND `plugin`='{$plugin}'";
    $andBlockEnable = null === $BlockEnable ? '' : "AND `BlockEnable`='{$BlockEnable}'";
    $sql            = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `WebID`=? ' . $andBlockEnable . ' ' . $andBlockPlugin;
    $result         = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $i      = 0;
    $Blocks = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $Blocks[$i] = $all;
        $i++;
    }

    return $Blocks;
}

//自動取得tad_web_blocks的最新排序
function max_blocks_sort($WebID, $BlockPosition)
{
    global $xoopsDB;
    $sql    = 'SELECT MAX(`BlockSort`) FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `WebID`=? AND `BlockPosition`=?';
    $result = Utility::query($sql, 'is', [$WebID, $BlockPosition]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);

    return ++$sort;
}

//取得角色陣列
function get_web_roles($defWebID = '', $defRole = '')
{
    global $xoopsDB;

    $andWebID = empty($defWebID) ? '' : "AND `WebID`='$defWebID'";
    $andRole  = empty($defRole) ? '' : "AND `role`='$defRole'";
    $sql      = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_web_roles') . "` WHERE 1 $andWebID $andRole";
    $result   = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $users = [];
    $i     = 0;
    while (list($uid) = $xoopsDB->fetchRow($result)) {
        $users[$i] = $uid;
        $i++;
    }

    return $users;
}

//網站配色設定可寫入的設定名稱
function tad_web_color_config_names()
{
    return [
        'navbar_bg_top', 'navbar_color', 'navbar_hover', 'navbar_color_hover',
        'bg_color', 'container_bg_color',
        'center_text_color', 'center_link_color', 'center_hover_color', 'center_header_color', 'center_border_color',
        'side_bg_color', 'side_text_color', 'side_link_color', 'side_hover_color', 'side_header_color', 'side_border_color',
    ];
}

//檢查是否為合法的 CSS 顏色值（#色碼、顏色名稱、rgb()／hsl()），空字串視為清除
function tad_web_valid_color($color)
{
    $color = trim((string) $color);
    return '' === $color || 1 === preg_match('/^(#[0-9a-f]{3,8}|[a-z]{3,20}|(rgb|hsl)a?\([0-9.,%\s\/]+\))$/i', $color);
}

//只允許 http／https 網址，不合法時回傳空字串（用於輸出前過濾）
function tad_web_safe_url($url)
{
    $url = trim((string) $url);
    return 1 === preg_match('/^https?:\/\/[^\s"\'<>]+$/i', $url) ? $url : '';
}

//整理使用者輸入的網址：未寫協定時補上 https://，非 http／https 則清空（用於存入前）
function tad_web_normalize_url($url)
{
    $url = trim((string) $url);
    if ('' !== $url && !preg_match('/^[a-z][a-z0-9+.\-]*:/i', $url)) {
        $url = 'https://' . ltrim($url, '/');
    }
    return tad_web_safe_url($url);
}

//整理要存入日期欄位的值：空白、零日期或無法解析時回傳 null（日期欄位可為 NULL，MySQL strict 模式不接受空字串與零日期）
function tad_web_date_or_null($date, $with_time = false)
{
    $date = trim((string) $date);
    if ('' === $date || 0 === strpos($date, '0000-00-00')) {
        return null;
    }
    $time = strtotime($date);
    if (false === $time) {
        return null;
    }
    return date($with_time ? 'Y-m-d H:i:s' : 'Y-m-d', $time);
}

//YouTube 影片 ID 只允許英數、底線與減號，不合法時回傳空字串
function tad_web_valid_youtube_id($id)
{
    $id = trim((string) $id);
    return 1 === preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id) ? $id : '';
}

//取得所有網站設定值
function get_web_all_config($WebID = '')
{
    global $xoopsDB;

    if (empty($WebID)) {
        return;
    }

    $tad_web_config_file = XOOPS_VAR_PATH . "/tad_web/$WebID/tad_web_config.json";
    Utility::test($tad_web_config_file, 'tad_web_config_file', 'dd');

    if (file_exists($tad_web_config_file)) {
        $tad_web_config = json_decode(file_get_contents($tad_web_config_file), true);
        Utility::test($tad_web_config, 'tad_web_config', 'dd');
    } else {
        if (file_exists(XOOPS_ROOT_PATH . '/themes/for_tad_web_theme/theme_config.php') or file_exists(XOOPS_ROOT_PATH . '/themes/for_tad_web_theme_2/theme_config.php')) {
            if (file_exists(XOOPS_ROOT_PATH . '/themes/for_tad_web_theme/theme_config.php')) {
                require XOOPS_ROOT_PATH . '/themes/for_tad_web_theme/theme_config.php';
            } elseif (file_exists(XOOPS_ROOT_PATH . '/themes/for_tad_web_theme_2/theme_config.php')) {
                require XOOPS_ROOT_PATH . '/themes/for_tad_web_theme_2/theme_config.php';
            }
            Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web");
            Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web/my_webs_data");
            Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web/{$WebID}");
            Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}");
            Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/bg");
            Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/head");
            Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo");

            if (!file_exists(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo/{$tad_web_config['web_logo']}")) {
                if (!file_exists(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/auto_logo/auto_logo.png")) {
                    mklogoPic($WebID);
                }
                copy(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/auto_logo/auto_logo.png", XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo/{$tad_web_config['web_logo']}");

                chmod(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo/{$tad_web_config['web_logo']}", 0777);
            }
        } else {
            Utility::web_error("Need to install 'for_tad_web_theme' or 'for_tad_web_theme_2'theme.");
        }

        $sql    = 'SELECT `ConfigName`,`ConfigValue` FROM `' . $xoopsDB->prefix('tad_web_config') . '` WHERE `WebID`=?';
        $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($ConfigName, $ConfigValue) = $xoopsDB->fetchRow($result)) {
            $tad_web_config[$ConfigName] = $ConfigValue;
        }

        file_put_contents($tad_web_config_file, json_encode($tad_web_config, 256));
    }

    // 舊資料可能存有不合法的顏色值，輸出到佈景前先排除
    if (is_array($tad_web_config)) {
        foreach (tad_web_color_config_names() as $colorName) {
            if (isset($tad_web_config[$colorName]) && !tad_web_valid_color($tad_web_config[$colorName])) {
                $tad_web_config[$colorName] = '';
            }
        }
    }

    return $tad_web_config;
}

//儲存網站設定
function save_web_config($ConfigName, $ConfigValue, $WebID)
{
    global $xoopsDB;

    if (is_array($ConfigValue)) {
        $ConfigValue = implode(';', $ConfigValue);
    }

    $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_web_config') . '` (`ConfigName`, `ConfigValue`, `WebID`) VALUES (?, ?, ?)';
    Utility::query($sql, 'ssi', [(string) $ConfigName, (string) $ConfigValue, $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $file = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/web_config.php";
    is_file($file) && unlink($file);
    clear_tad_web_config($WebID);
}

//取得資料庫中的外掛資料
function get_db_plugins($WebID = '', $only_enable = false)
{
    global $xoopsDB;
    $andEnable = ($only_enable) ? "AND `PluginEnable`='1'" : '';

    //取得tad_web_plugins資料表中該網站所有設定值
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_plugins') . '` WHERE `WebID`=? ' . $andEnable . ' ORDER BY `PluginSort`';
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $dirname           = $all['PluginDirname'];
        $plugins[$dirname] = $all;
    }

    return $plugins;
}

function get_db_plugin($WebID = '', $dirname = '')
{
    global $xoopsDB;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_plugins') . '` WHERE `WebID` =? AND `PluginDirname` =?';
    $result = Utility::query($sql, 'is', [$WebID, $dirname]) or Utility::web_error($sql, __FILE__, __LINE__);

    $all = $xoopsDB->fetchArray($result);

    return $all;
}

//取得硬碟中外掛模組的名稱陣列
function get_dir_plugins($mode = '')
{
    $dir_plugins_file = XOOPS_ROOT_PATH . '/uploads/tad_web/dir_plugins.json';
    if (file_exists($dir_plugins_file) and '' == $mode) {
        $plugins = get_json_file($dir_plugins_file);
    } else {
        $dir = XOOPS_ROOT_PATH . '/modules/tad_web/plugins/';
        if (is_dir($dir)) {
            if ($dh = opendir($dir)) {
                while (false !== ($file = readdir($dh))) {
                    if ('dir' === filetype($dir . $file)) {
                        if ('.' === mb_substr($file, 0, 1)) {
                            continue;
                        }
                        if (!empty($file)) {
                            $plugins[] = $file;
                        }
                    }
                }
                closedir($dh);
            }
        }
        sort($plugins);

        put_json_file($dir_plugins_file, $plugins);
    }

    return $plugins;
}

//取得所有外掛
function get_plugins($WebID = '', $mode = 'show', $only_enable = false)
{
    global $TadUpFiles, $xoopsDB;

    $pluginsVal = get_db_plugins($WebID, $only_enable);

    $dir         = XOOPS_ROOT_PATH . '/modules/tad_web/plugins/';
    $dir_plugins = get_dir_plugins();
    foreach ($dir_plugins as $file) {
        if ($only_enable and empty($pluginsVal)) {
            continue;
        }

        $pluginVal = get_db_plugin($WebID, $file);
        include $dir . $file . '/config.php';

        //發現新外掛時，預設啟用之
        if (empty($pluginVal)) {
            $sort = plugins_max_sort($WebID, $file);
            $sql  = 'REPLACE INTO `' . $xoopsDB->prefix('tad_web_plugins') . '` (`PluginDirname`, `PluginTitle`, `PluginSort`, `PluginEnable`, `WebID`) VALUES (?, ?, ?, ?, ?)';
            Utility::query($sql, 'ssisi', [$file, $pluginConfig['name'], $sort, '1', $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        }

        $pluginConfigs[$file] = $pluginConfig;
    }

    $new_pluginsVal = get_db_plugins($WebID, $only_enable);
    $i              = 0;
    foreach ($new_pluginsVal as $dirname => $plugin) {
        $plugins[$i]['dirname'] = $dirname;
        $plugins[$i]['config']  = $pluginConfigs[$dirname];
        $plugins[$i]['db']      = $new_pluginsVal[$dirname];

        if ('edit' === $mode) {
            // $plugins[$i]['upform'] = $TadUpFiles->upform(true, $dirname, '1', false);
        }

        $i++;
    }

    //die(var_export($plugins));
    return $plugins;
}

function plugins_max_sort($WebID, $dirname)
{
    global $xoopsDB;

    $sql    = 'SELECT MAX(`PluginSort`) FROM `' . $xoopsDB->prefix('tad_web_plugins') . '` WHERE `WebID` =? AND `PluginDirname` =?';
    $result = Utility::query($sql, 'is', [$WebID, $dirname]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);
    $sort++;

    return $sort;
}

//共同樣板部份
function common_template($WebID, $web_all_config = '')
{
    global $xoopsTpl, $xoopsDB;

    if ($WebID) {
        $xoopsTpl->assign('WebID', $WebID);

        if (!file_exists(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header.png")) {
            output_head_file($WebID);
        }
        if (!file_exists(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header_480.png")) {
            output_head_file_480($WebID);
        }
        if (empty($web_all_config)) {
            $web_all_config = get_web_all_config($WebID);
        }

        if (empty($web_all_config['default_class'])) {
            $sql    = 'SELECT MAX(`CateID`) FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `ColName` = ? AND `CateEnable` = ? AND `WebID` = ?';
            $result = Utility::query($sql, 'ssi', ['aboutus', '1', $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

            list($default_class) = $xoopsDB->fetchRow($result);
            save_web_config('default_class', $default_class, $WebID);
            $web_all_config['default_class'] = $default_class;
        }
        // die(var_export($web_all_config));
        foreach ($web_all_config as $ConfigName => $ConfigValue) {
            if ('login_config' === $ConfigName) {
                $ConfigValue = explode(';', $ConfigValue);
                $xoopsTpl->assign('login_config_map', tad_web_value_map($ConfigValue));
            }
            $xoopsTpl->assign($ConfigName, $ConfigValue);
        }
        // 頁首背景是否為自行上傳的圖檔（檔名以 head_{WebID}_ 開頭）
        $web_head = isset($web_all_config['web_head']) ? (string) $web_all_config['web_head'] : '';
        $xoopsTpl->assign('web_head_uploaded', false !== strpos($web_head, "head_{$WebID}_"));
        // 背景圖是否為自行上傳（供佈景以變數判斷，取代樣板中的 |strpos）
        $web_bg = isset($web_all_config['web_bg']) ? (string) $web_all_config['web_bg'] : '';
        $xoopsTpl->assign('web_bg_uploaded', false !== strpos($web_bg, "bg_{$WebID}_"));
    }

    // return $web_all_config;
}

//製作選單
function mk_menu_var_file($WebID = null)
{
    global $xoopsDB;
    if (empty($WebID)) {
        return;
    }

    $myts        = \MyTextSanitizer::getInstance();
    $all_plugins = get_plugins($WebID, 'show');
    Utility::test($all_plugins, 'all_plugins', 'dd');

    $current = "<?php\n";
    $i       = 1;
    foreach ($all_plugins as $plugin) {
        $dirname = $plugin['dirname'];

        if ('system' === $dirname) {
            continue;
        }

        if ('1' != $plugin['db']['PluginEnable']) {
            $current .= "if(defined('_SHOW_UNABLE') and _SHOW_UNABLE=='1'){\n";
        }

        $safeDirname = var_export((string) $dirname, true);
        $safeWebID   = (int) $WebID;
        $safeEnable  = (int) ($plugin['db']['PluginEnable'] ?? 0);

        $current .= "\$menu_var[{$safeDirname}]['id']     = " . (int) $i . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['title']  = " . var_export((string) ($plugin['db']['PluginTitle'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['url']    = " . var_export("{$dirname}.php?WebID={$safeWebID}", true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['target'] = '_self';\n";
        $current .= "\$menu_var[{$safeDirname}]['WebID']  = '{$safeWebID}';\n";
        $current .= "\$menu_var[{$safeDirname}]['dirname']  = {$safeDirname};\n";
        $current .= "\$menu_var[{$safeDirname}]['cate'] = " . var_export((string) ($plugin['config']['cate'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['cate_table'] = " . var_export((string) ($plugin['config']['cate_table'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['short']  = " . var_export((string) ($plugin['config']['short'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['icon']   = " . var_export((string) ($plugin['config']['icon'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['enable']     = {$safeEnable};\n";
        $current .= "\$menu_var[{$safeDirname}]['setup']   = " . var_export((string) ($plugin['config']['setup'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['add']   = " . var_export((string) ($plugin['config']['add'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['menu']   = " . var_export((string) ($plugin['config']['menu'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['export']   = " . var_export((string) ($plugin['config']['export'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['tag']   = " . var_export((string) ($plugin['config']['tag'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['top_score']   = " . var_export((string) ($plugin['config']['top_score'] ?? ''), true) . ";\n";
        $current .= "\$menu_var[{$safeDirname}]['assistant']   = " . var_export((string) ($plugin['config']['assistant'] ?? ''), true) . ";\n";

        if ('1' != $plugin['db']['PluginEnable']) {
            $current .= "}\n\n";
        } else {
            $current .= "\n";
        }

        if ('1' == $plugin['db']['PluginEnable']) {
            $plugin_enable_arr[] = $dirname;
        }

        $i++;
    }

    if (!empty($WebID)) {
        $file = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/menu_var.php";
        Utility::test($plugin_enable_arr, 'plugin_enable_arr', 'dd');
        save_web_config('web_plugin_enable_arr', implode(',', $plugin_enable_arr), $WebID);
    }

    file_put_contents($file, $current);

    $display_blocks_arr = get_web_blocks($WebID);

    if (empty($display_blocks_arr)) {
        //取得系統所有區塊
        $block_option   = get_all_blocks();
        $block_plugin   = get_all_blocks('plugin');
        $block_config   = get_all_blocks('config');
        $block_position = get_all_blocks('position');

        //存入既有設定
        $sort = 1;
        foreach ($block_option as $func => $name) {
            $BlockEnable = 1;

            if (isset($block_config[$func]) and !empty($block_config[$func])) {
                $BlockConfig = json_encode($block_config[$func], JSON_UNESCAPED_UNICODE);
            } else {
                $BlockConfig = '';
            }

            $BlockConfig = str_replace('{{WebID}}', $WebID, $BlockConfig);
            $sql         = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_blocks') . '` (`BlockName`, `BlockCopy`, `BlockTitle`, `BlockContent`, `BlockEnable`, `BlockConfig`, `BlockPosition`, `BlockSort`, `WebID`, `plugin`, `ShareFrom`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
            Utility::query($sql, 'sisssssiisi', [$func, 0, $name, '', $BlockEnable, $BlockConfig, (string) $block_position[$func], $sort, $WebID, (string) $block_plugin[$func], 0]) or Utility::web_error($sql, __FILE__, __LINE__);
            $sort++;
        }
    }
}

function get_tad_web_mems($MemID)
{
    global $xoopsDB;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_mems') . '` WHERE `MemID`=?';
    $result = Utility::query($sql, 'i', [$MemID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $all = $xoopsDB->fetchArray($result);

    $sql    = 'SELECT `MemNum`,`CateID` FROM `' . $xoopsDB->prefix('tad_web_link_mems') . '` WHERE `MemID`=? LIMIT 0,1';
    $result = Utility::query($sql, 'i', [$MemID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($MemNum, $CateID) = $xoopsDB->fetchRow($result);
    $all['MemNum']         = $MemNum;
    $all['CateID']         = $CateID;

    return $all;
}

function get_tad_web_parent($ParentID = '', $code = '')
{
    global $xoopsDB;
    if (!empty($code)) {
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` WHERE `ParentID`=? AND `code`=?';
        $result = Utility::query($sql, 'is', [$ParentID, $code]) or Utility::web_error($sql, __FILE__, __LINE__);
    } else {
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` WHERE `ParentID`=?';
        $result = Utility::query($sql, 'i', [$ParentID]) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    $all = $xoopsDB->fetchArray($result);

    return $all;
}

function get_tad_web_link_mems($MemID = '', $CateID = '')
{
    global $xoopsDB;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_link_mems') . '` WHERE `MemID`=? AND `CateID`=?';
    $result = Utility::query($sql, 'ii', [$MemID, $CateID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $all = $xoopsDB->fetchArray($result);
    // die(var_export($all));
    return $all;
}

//取得網頁下成員的人數
function memAmount($WebID = '')
{
    global $xoopsDB;

    $sql    = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_web_link_mems') . '` WHERE `WebID` =?';
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($count) = $xoopsDB->fetchRow($result);

    return $count;
}

//登出按鈕
function logout_button($interface_menu = [])
{
    return $interface_menu;
}

//取得目前的學年學期陣列
function get_seme()
{
    global $xoopsDB;
    $y = date('Y');
    $m = date('n');
    $d = date('j');
    if ($m >= 8) {
        $ys[0] = $y - 1911;
        $ys[1] = 1;
    } elseif ($m >= 2) {
        $ys[0] = $y - 1912;
        $ys[1] = 2;
    } else {
        $ys[0] = $y - 1912;
        $ys[1] = 1;
    }

    return $ys;
}

function getAllCateName($ColName = '', $WebID = '', $CateID = '')
{
    return [];
}

//更新刪除時是否限制身份
function onlyMine($uid_col = 'uid')
{
    global $xoopsUser, $MyWebs, $WebID;
    if (!empty($_SESSION['tad_web_adm'])) {
        return '';
    } elseif (is_array($MyWebs) && in_array($WebID, $MyWebs)) {
        return '';
    } elseif (!is_object($xoopsUser)) {
        // 未登入或以學生／家長身分登入者，只能透過 isMyAssistantPost() 修改自己發布的內容
        return 'AND 1=0';
    }
    $uid = (int) $xoopsUser->uid();

    return "AND `{$uid_col}`='{$uid}'";
}

//以流水號取得某筆tad_web資料
function get_tad_web($WebID = '', $enable = false, $use_session = true)
{
    global $xoopsDB, $isMyWeb;
    if (empty($WebID)) {
        return;
    }

    if (isset($_SESSION['tad_web'][$WebID]['WebID']) and $use_session) {
        if ($enable and (empty($_SESSION['tad_web'][$WebID]))) {
            redirect_header('index.php', 3, _MD_TCW_WEB_NOT_EXIST);
        }

        return $_SESSION['tad_web'][$WebID];
    }

    $andEnable = ($enable and !$isMyWeb and empty($_SESSION['tad_web_adm'])) ? "AND `WebEnable`='1'" : '';

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID`=? ' . $andEnable;
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);
    if ($data) {
        if (_IS_EZCLASS) {
            $used_size         = redis_do($WebID, 'get', '', 'used_size');
            $data['used_size'] = $used_size;
        }

        $_SESSION['tad_web'][$WebID] = $data;

        if ($enable and (empty($data))) {
            redirect_header('index.php', 3, _MD_TCW_WEB_NOT_EXIST);
        }

        return $data;
    } else {
        redirect_header('index.php', 3, _MD_TCW_WEB_NOT_EXIST);
    }
}

function get_web_uid($WebID)
{
    global $xoopsDB;
    $sql               = 'SELECT `WebOwnerUid` FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID`=?';
    $result            = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    list($WebOwnerUid) = $xoopsDB->fetchRow($result);
    return $WebOwnerUid;
}

//取得網站資訊
function getAllWebInfo($get_col = 'WebTitle')
{
    global $xoopsDB;
    // 同一次請求內重複呼叫時直接用快取，避免每個列表都重撈整張網站表
    static $cache = [];

    // 欄位名稱會直接組進 SQL，只允許 tad_web 的文字欄位
    if (!in_array($get_col, ['WebTitle', 'WebName', 'WebOwner'], true)) {
        $get_col = 'WebTitle';
    }
    if (isset($cache[$get_col])) {
        return $cache[$get_col];
    }

    $sql    = 'SELECT `WebID`, `' . $get_col . '` FROM `' . $xoopsDB->prefix('tad_web') . '` ORDER BY `WebSort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $Webs = [];
    while (list($WebID, $data) = $xoopsDB->fetchRow($result)) {
        $Webs[$WebID] = $data;
    }
    $cache[$get_col] = $Webs;

    return $Webs;
}

//取得分類名稱
function getLevelName($WebID = '')
{
    global $xoopsDB;
    $sql    = 'SELECT `WebTitle` FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID`=?';
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($WebTitle) = $xoopsDB->fetchRow($result);

    return $WebTitle;
}

//立即寄出
function send_now($email = '', $title = '', $content = '', $ColName = '', $ColSN = '', $WebID = '')
{
    global $xoopsDB;

    $xoopsMailer                           = getMailer();
    $xoopsMailer->multimailer->ContentType = 'text/html';
    $xoopsMailer->addHeaders('MIME-Version: 1.0');
    // 第 4 個參數核心未使用（標頭已由 addHeaders() 加入），原本傳入未定義的 $headers 會產生警告
    $msg = ($xoopsMailer->sendMail($email, $title, $content, '')) ? true : false;

    if ($ColName and $msg) {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_mail_log') . '` (`ColName`, `ColSN`, `WebID`, `Mail`, `MailDate`) VALUES (?, ?, ?, ?, ?)';
        Utility::query($sql, 'siiss', [$ColName, $ColSN, $WebID, $email, $now]) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    return $msg;
}

//製作logo圖
function mklogoPic($WebID = '')
{
    $Class = get_tad_web($WebID);
    if ($Class['WebName'] && $Class['WebTitle']) {
        $WebName  = $Class['WebName'];
        $WebTitle = $Class['WebTitle'];

        if (function_exists('mb_strwidth')) {
            $n  = mb_strwidth($WebName) / 2;
            $n2 = mb_strwidth($WebTitle) / 2;
        } else {
            $n  = mb_strlen($WebName) / 3;
            $n2 = mb_strlen($WebTitle) / 3;
        }
        // die('$n:' . $n);
        //$width=50*$n+35;
        // $size = round(800 / $n, 0);
        // if ($size > 70) {
        $size      = 60;
        $pic_size1 = ($size + 24) * $n;
        $x         = $size + 10;
        $size2     = 20;
        $pic_size2 = ($size2 + 8) * $n2;
        // } else {
        //     $x     = round(800 / $n, 0) + 10;
        //     $size2 = 17;
        // }
        $y = $size + 65;

        $pic_size = ($pic_size1 > $pic_size2) ? $pic_size1 : $pic_size2;

        // header('Content-type: image/png');
        $im = @imagecreatetruecolor($pic_size, 140) or die(_MD_TCW_MKPIC_ERROR);
        imagesavealpha($im, true);

        $white = imagecolorallocate($im, 255, 255, 255);

        //$trans_colour = imagecolorallocatealpha($im, 157,211,223, 127);
        $trans_colour = imagecolorallocatealpha($im, 255, 255, 255, 127);
        imagefill($im, 0, 0, $trans_colour);

        $text_color  = imagecolorallocate($im, 0, 0, 0);
        $text_color2 = imagecolorallocatealpha($im, 255, 255, 255, 50);

        $gd = gd_info();
        if ($gd['JIS-mapped Japanese Font Support']) {
            $WebTitle = iconv('UTF-8', 'shift_jis', $WebTitle);
            $WebName  = iconv('UTF-8', 'shift_jis', $WebName);
        }

        imagettftext($im, $size, 0, 0, $x, $text_color, XOOPS_ROOT_PATH . '/modules/tad_web/class/font.ttf', $WebName);
        imagettftextoutline(
            $im,   // image location ( you should use a variable )
            $size, // font size
            0,     // angle in °
            0,     // x
            $x,    // y
            $text_color,
            $white,
            XOOPS_ROOT_PATH . '/modules/tad_web/class/font.ttf',
            $WebName, // pattern
            2         // outline width
        );

        imagettftext($im, $size2, 0, 0, $y, $text_color, XOOPS_ROOT_PATH . '/modules/tad_web/class/font.ttf', $WebTitle);
        imagettftextoutline(
            $im,    // image location ( you should use a variable )
            $size2, // font size
            0,      // angle in °
            0,      // x
            $y,     // y
            $text_color,
            $white,
            XOOPS_ROOT_PATH . '/modules/tad_web/class/font.ttf',
            $WebTitle, // pattern
            1          // outline width
        );

        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}");
        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/auto_logo");

        imagepng($im, XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/auto_logo/auto_logo.png");
    }
}

//製作logo圖
function mkTitleImg($WebID = '', $filename = '', $title = '', $color = '#ABBF6B', $border_color = '#FFFFFF', $size = '30', $font = 'font.ttf')
{
    if (empty($title)) {
        return;
    }

    if (function_exists('mb_strlen')) {
        $n = mb_strlen($title, _CHARSET);
    } else {
        $n = mb_strlen($title) / 3;
    }
    if (empty($size)) {
        return;
    }
    $width  = $size * 1.5 * $n;
    $height = $size * 3;

    $x = 2;
    $y = $size * 2;

    list($color_r, $color_g, $color_b)                      = sscanf($color, '#%02x%02x%02x');
    list($border_color_r, $border_color_g, $border_color_b) = sscanf($border_color, '#%02x%02x%02x');

    // header('Content-type: image/png');
    $im = @imagecreatetruecolor($width, $height) or die(_MD_TCW_MKPIC_ERROR . "({$title}->{$size} , {$width} x {$height})");
    imagesavealpha($im, true);

    $trans_colour = imagecolorallocatealpha($im, 255, 255, 255, 127);
    imagefill($im, 0, 0, $trans_colour);

    $text_color        = imagecolorallocate($im, $color_r, $color_g, $color_b);
    $text_border_color = imagecolorallocatealpha($im, $border_color_r, $border_color_g, $border_color_b, 50);

    $gd = gd_info();
    if ($gd['JIS-mapped Japanese Font Support']) {
        $title = iconv('UTF-8', 'shift_jis', $title);
    }

    imagettftext($im, $size, 0, $x, $y, $text_color, XOOPS_ROOT_PATH . "/modules/tad_web/class/{$font}", $title);
    if ('transparent' !== $border_color) {
        imagettftextoutline(
            $im,   // image location ( you should use a variable )
            $size, // font size
            0,     // angle in °
            $x,    // x
            $y,    // y
            $text_color,
            $text_border_color,
            XOOPS_ROOT_PATH . "/modules/tad_web/class/{$font}",
            $title, // pattern
            2       // outline width
        );
    }
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/image/");

    imagepng($im, XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/image/{$filename}.png");
}

function imagettftextoutline(&$im, $size, $angle, $x, $y, &$col, &$outlinecol, $fontfile, $text, $width)
{
    $width = (int) $width;
    // For every X pixel to the left and the right
    for ($xc = $x - abs($width); $xc <= $x + abs($width); $xc++) {
        // For every Y pixel to the top and the bottom
        for ($yc = $y - abs($width); $yc <= $y + abs($width); $yc++) {
            // Draw the text in the outline color
            $text1 = imagettftext($im, $size, $angle, $xc, $yc, $outlinecol, $fontfile, $text);
        }
    }
    // Draw the main text
    $text2 = imagettftext($im, $size, $angle, $x, $y, $col, $fontfile, $text);
}

//取得圖片選項
function import_img($path = '', $col_name = 'logo', $col_sn = '', $desc = '', $safe_name = false)
{
    global $xoopsDB;
    if (false !== mb_strpos($path, 'http')) {
        $path = str_replace(XOOPS_URL, XOOPS_ROOT_PATH, $path);
    }
    if (empty($path)) {
        return;
    }

    if (!is_dir($path) and !is_file($path)) {
        return;
    }

    $db_files = [];

    $sql             = 'SELECT `files_sn`,`file_name`,`original_filename` FROM `' . $xoopsDB->prefix('tad_web_files_center') . '` WHERE `col_name`=? AND `col_sn`=?';
    $result          = Utility::query($sql, 'si', [$col_name, $col_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
    $db_files_amount = 0;
    while (list($files_sn, $file_name, $original_filename) = $xoopsDB->fetchRow($result)) {
        $db_files[$files_sn] = $original_filename;
        $db_files_amount++;
    }
    if (!empty($db_files_amount)) {
        return;
    }

    if (is_dir($path)) {
        if ($dh = opendir($path)) {
            while (false !== ($file = readdir($dh))) {
                if ('.' === $file or '..' === $file or 'Thumbs.db' === $file) {
                    continue;
                }

                $type = filetype($path . '/' . $file);

                if ('dir' !== $type) {
                    if (!in_array($file, $db_files)) {
                        import_file($path . '/' . $file, $col_name, $col_sn, null, null, $desc, $safe_name);
                    }
                }
            }
            closedir($dh);
        }
    } elseif (is_file($path)) {
        import_file($path, $col_name, $col_sn, null, null, $desc, $safe_name);
    }
}

//移除預設圖片
function fixed_img($uploads_path = '', $col_name = 'logo', $col_sn = '')
{
    global $xoopsDB;

    if (false !== mb_strpos($uploads_path, 'http')) {
        $uploads_path = str_replace(XOOPS_URL, XOOPS_ROOT_PATH, $uploads_path);
    }

    if (empty($uploads_path)) {
        return;
    }

    if (!is_dir($uploads_path)) {
        return;
    }

    $db_files = [];

    $sql = "UPDATE " . $xoopsDB->prefix('tad_web_files_center') . "
    SET `sub_dir` = ?
    WHERE `col_name` = ? AND `col_sn` = ?";
    Utility::query($sql, 'ssi', ["/{$col_sn}/{$col_name}", $col_name, $col_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = "SELECT files_sn, file_name, original_filename
    FROM " . $xoopsDB->prefix('tad_web_files_center') . "
    WHERE col_name = ? AND col_sn = ?";

    $result = Utility::query($sql, 'si', [$col_name, $col_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $db_files_amount = 0;
    while (list($files_sn, $file_name, $original_filename) = $xoopsDB->fetchRow($result)) {
        $db_files[$files_sn] = $original_filename;
        $db_files_amount++;
    }

    if (empty($db_files_amount)) {
        return;
    }

    if (is_dir($uploads_path)) {
        if ($dh = opendir($uploads_path)) {
            while (false !== ($file = readdir($dh))) {
                if ('.' === $file or '..' === $file or 'Thumbs.db' === $file or 'thumbs.db' === $file) {
                    continue;
                }
                $pic       = "$uploads_path/$file";
                $thumb_pic = "$uploads_path/thumbs/$file";
                $type      = filetype($pic);

                if ('dir' !== $type) {
                    if (in_array($file, $db_files)) {
                        $files_sn = array_search($file, $db_files);
                        TadWebTools::img_files($col_sn, $col_name)->item($col_name, $col_sn)->delete($files_sn, true);
                        is_file($pic) && unlink($pic);
                    } elseif (is_link($pic)) {
                        unlink($pic);
                    } elseif (!file_exists($thumb_pic)) {
                        Utility::generateThumbnail($pic, $thumb_pic);
                    }
                }
            }
            closedir($dh);
        }
    }

    if (is_link($uploads_path . '/thumbs')) {
        delete_tad_web_directory($uploads_path . '/thumbs');
        Utility::mk_dir($uploads_path . '/thumbs');
    }
}

// 取得背景或標題圖的預設圖片
function get_default_img($dir)
{

    if (substr($dir, -1) !== '/') {
        $dir .= '/';
    }
    $files = [];
    if (is_dir($dir)) {
        if ($dh = opendir($dir)) {
            while (false !== ($file = readdir($dh))) {
                $type = filetype($dir . $file);

                if ('dir' != $type and '.' != substr($file, 0, 1) and strpos($file, '.db') === false) {
                    $data['file_name'] = $file;
                    $data['tb_path']   = str_replace(XOOPS_ROOT_PATH, XOOPS_URL, "{$dir}thumbs/{$file}");
                    $files[$file]      = $data;
                }
            }
            closedir($dh);
        }
    }

    ksort($files, SORT_NATURAL);

    return $files;
}

//匯入圖檔
function import_file($file_name = '', $col_name = '', $col_sn = '', $main_width = '', $thumb_width = '90', $desc = '', $safe_name = false)
{

    if (!in_array($col_name, ['bg', 'logo', 'head'], true)) {
        return;
    }

    try {
        TadWebTools::img_files($col_sn, $col_name)->item($col_name, $col_sn)->import(
            $file_name,
            mode: PATH_SEPARATOR === ':' ? 'link' : 'copy',
            thumbWidth: (int) $thumb_width,
            description: (string) $desc,
            keepName: !$safe_name
        );
    } catch (TadFilesException $e) {
        // 預設圖片無法匯入時略過，仍可使用其他圖片
    }
}

//依網站名稱重新產生文字圖，放在 logo 的第一張，並更新標題圖
function update_auto_logo($WebID)
{
    mklogoPic($WebID);

    try {
        // 同一位置的舊圖會一併移除；網站設定以檔名指定 logo，所以檔名要固定
        TadWebTools::img_files($WebID, 'logo')->item('logo', $WebID, 1)->import(
            XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/auto_logo/auto_logo.png",
            thumbWidth: 150,
            description: 'auto_logo.png',
            fileName: 'auto_logo'
        );
    } catch (TadFilesException $e) {
        // 沒有網站名稱時不會產生文字圖，沿用原本的 logo
    }

    output_head_file($WebID);
    output_head_file_480($WebID);
}

//取得子網站的背景、標題圖或 logo，供設定頁選擇；實體檔已不存在的不列出
function get_web_imgs($WebID, $kind)
{
    $imgs = [];
    foreach (TadWebTools::img_files($WebID, $kind)->item($kind, $WebID)->files() as $files_sn => $file) {
        if ($file->exists()) {
            $imgs[] = ['files_sn' => $files_sn, 'file_name' => $file->fileName, 'tb_path' => $file->thumbUrl()];
        }
    }

    return $imgs;
}

// 以下三個舊版附件物件供其他模組（例如 apply）使用，本模組改用 TadWebTools::img_files()
function TadUpFilesBg($WebID)
{
    $TadUpFilesBg = new TadUpFiles('tad_web', "/{$WebID}/bg", null, '', '/thumbs');

    $TadUpFilesBg->set_thumb('100px', '60px', '#000', 'center center', 'no-repeat', 'contain');

    return $TadUpFilesBg;
}

function TadUpFilesLogo($WebID)
{
    $TadUpFilesLogo = new TadUpFiles('tad_web', "/{$WebID}/logo", null, '', '/thumbs');

    $TadUpFilesLogo->set_thumb('100px', '60px', '#000', 'center center', 'no-repeat', 'contain');

    return $TadUpFilesLogo;
}

function TadUpFilesHead($WebID)
{
    $TadUpFilesHead = new TadUpFiles('tad_web', "/{$WebID}/head", null, '', '/thumbs');

    $TadUpFilesHead->set_thumb('100px', '60px', '#000', 'center center', 'no-repeat', 'contain');

    return $TadUpFilesHead;
}

//取得tad_web_cate分類選單的選項（單層選單）
function get_tad_web_cate_menu_options($default_CateID = '0')
{
    global $xoopsDB;
    $sql    = 'SELECT `CateID`, `CateName` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` ORDER BY `CateSort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $option = '';
    while (list($CateID, $CateName) = $xoopsDB->fetchRow($result)) {
        $selected = ($CateID == $default_CateID) ? 'selected = "selected"' : '';
        $option .= "<option value='" . (int) $CateID . "' $selected>" . htmlspecialchars((string) $CateName, ENT_QUOTES, 'UTF-8') . '</option>';
    }

    return $option;
}

//取得所有分類下的網站
function get_web_cate_arr()
{
    global $xoopsDB, $MyWebs;

    if (!isset($MyWebs)) {
        $MyWebs = TadWebTools::MyWebID();
    }

    $other_web_url_arr = TadWebTools::get_web_config('other_web_url');

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebEnable`=? AND `WebID` > 0 ORDER BY `WebSort`, `WebTitle`';
    $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

    $data_arr = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }
        if (empty($WebID)) {
            continue;
        }
        $all['other_web_url']               = isset($other_web_url_arr[$WebID]) ? $other_web_url_arr[$WebID] : '';
        $all['isMyWeb']                     = (!empty($_SESSION['tad_web_adm'])) ? true : in_array($WebID, $MyWebs);
        $data_arr[$CateID][$WebID]          = $all;
        $data_arr[$CateID]['WebID'][$WebID] = $WebID;
    }
    //die(var_export($data_arr));
    return $data_arr;
}

//製作文字圖片
function output_head_file($WebID)
{
    if (empty($WebID)) {
        return;
    }
    //先刪掉舊檔
    $filename = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header.png";
    if (file_exists($filename)) {
        unlink($filename);
    }

    $width      = 1280;
    $height     = 240;
    $all_config = get_web_all_config($WebID);
    foreach ($all_config as $k => $v) {
        $$k = $v;
    }

    $bg_filename = strpos($web_head, "head_{$WebID}_") !== false ? XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/head/{$web_head}" : XOOPS_ROOT_PATH . "/modules/tad_web/images/head/{$web_head}";

    // 檢查檔案是否存在及可讀取
    if (!file_exists($bg_filename) || !is_readable($bg_filename)) {
        // 使用預設圖片或記錄錯誤
        $bg_filename = XOOPS_ROOT_PATH . "/modules/tad_web/images/head/default.png";
        if (!file_exists($bg_filename)) {
            return;
        }
    }

    list($bg_width, $bg_height) = getimagesize($bg_filename);

    $type = mb_strtolower(mb_substr(mb_strrchr($bg_filename, '.'), 1));
    if ('jpeg' === $type) {
        $type = 'jpg';
    }

    switch ($type) {
        case 'bmp':
            $bg_im = @imagecreatefromwbmp($bg_filename);
            break;
        case 'gif':
            $bg_im = @imagecreatefromgif($bg_filename);
            break;
        case 'jpg':
            $bg_im = @imagecreatefromjpeg($bg_filename);
            break;
        case 'png':
            $bg_im = @imagecreatefrompng($bg_filename);
            break;
        default:
            return 'Unsupported picture type!';
    }

    // 檢查圖片是否成功載入
    if ($bg_im === false) {
        return;
    }

    if ($width != $bg_width) {
        Utility::generateThumbnail(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/head/{$web_head}", XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/head/{$web_head}", $width);
    }

    $im = @imagecreatetruecolor($width, $height);
    imagecolortransparent($im, imagecolorallocatealpha($im, 0, 0, 0, 127));
    imagealphablending($im, true);
    imagesavealpha($im, true);
    if (file_exists($bg_filename) && $bg_im !== false) {
        //縮放比例
        $rate     = round($bg_width / $width, 4);
        $head_top = abs((int) $head_top);
        $bg_top   = round($head_top * $rate, 0);

        //背景圖
        imagecopyresampled($im, $bg_im, 0, 0, 0, (int) round((float) $bg_top), (int) round((float) $width), (int) round((float) $bg_height), (int) round((float) $bg_width), (int) round((float) $bg_height));
    }

    $logo_filename = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo/{$web_logo}";
    if (file_exists($logo_filename) && is_readable($logo_filename)) {
        list($logo_width, $logo_height) = getimagesize($logo_filename);

        $type = mb_strtolower(mb_substr(mb_strrchr($logo_filename, '.'), 1));
        if ('jpeg' === $type) {
            $type = 'jpg';
        }

        $logo_im = false;
        switch ($type) {
            case 'bmp':
                $logo_im = @imagecreatefromwbmp($logo_filename);
                break;
            case 'gif':
                $logo_im = @imagecreatefromgif($logo_filename);
                break;
            case 'jpg':
                $logo_im = @imagecreatefromjpeg($logo_filename);
                break;
            case 'png':
                $logo_im = @imagecreatefrompng($logo_filename);
                if ($logo_im !== false) {
                    imagecolortransparent($logo_im, imagecolorallocatealpha($logo_im, 0, 0, 0, 127));
                    imagealphablending($logo_im, true);
                    imagesavealpha($logo_im, true);
                }
                break;
            default:
                $logo_im = false;
        }

        //logo圖
        if ($logo_im !== false) {
            imagecopyresampled($im, $logo_im, (int) round((float) $logo_left), (int) round((float) $logo_top), 0, 0, (int) round((float) $logo_width), (int) round((float) $logo_height), (int) round((float) $logo_width), (int) round((float) $logo_height));
        }
    }

    // header('Content-type: image/png');
    $save = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header.png";
    imagepng($im, $save);
}

//製作文字圖片
function output_head_file_480($WebID)
{
    global $xoopsUser;
    if (empty($WebID)) {
        return;
    }
    //先刪掉舊檔
    $filename = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header_480.png";

    if (file_exists($filename)) {
        unlink($filename);
    }

    $width      = 400;
    $height     = 200;
    $all_config = get_web_all_config($WebID);
    foreach ($all_config as $k => $v) {
        $$k = $v;
    }

    $im = @imagecreatetruecolor($width, $height);
    imagecolortransparent($im, imagecolorallocatealpha($im, 0, 0, 0, 127));
    imagealphablending($im, true);
    imagesavealpha($im, true);

    $bg_filename = strpos($web_head, "head_{$WebID}_") !== false ? XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/head/{$web_head}" : XOOPS_ROOT_PATH . "/modules/tad_web/images/head/{$web_head}";
    $bg_im       = false;

    if (file_exists($bg_filename) && is_readable($bg_filename)) {
        list($bg_width, $bg_height) = getimagesize($bg_filename);

        //縮放比例
        $bg_width      = empty($bg_width) ? 1 : $bg_width;
        $rate          = round($width / $bg_width, 2);
        $new_bg_height = round($bg_height * $rate, 0);

        $head_top     = abs((int) $head_top);
        $bg_top       = round($head_top * $rate, 0);
        $new_bg_width = $width;

        $type = mb_strtolower(mb_substr(mb_strrchr($bg_filename, '.'), 1));
        if ('jpeg' === $type) {
            $type = 'jpg';
        }

        switch ($type) {
            case 'bmp':
                $bg_im = @imagecreatefromwbmp($bg_filename);
                break;
            case 'gif':
                $bg_im = @imagecreatefromgif($bg_filename);
                break;
            case 'jpg':
                $bg_im = @imagecreatefromjpeg($bg_filename);
                break;
            case 'png':
                $bg_im = @imagecreatefrompng($bg_filename);
                break;
            default:
                $bg_im = false;
        }

        //背景圖
        if ($bg_im !== false) {
            imagecopyresampled($im, $bg_im, 0, 0, 0, 0, (int) round((float) $new_bg_width), (int) round((float) $new_bg_height), (int) round((float) $bg_width), (int) round((float) $bg_height));
        }
    }

    $logo_filename = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/logo/{$web_logo}";
    $logo_im       = false;

    if (file_exists($logo_filename) && is_readable($logo_filename)) {
        list($logo_width, $logo_height) = getimagesize($logo_filename);
        $logo_width                     = empty($logo_width) ? 1 : $logo_width;
        $new_logo_height                = round($logo_height * (380 / $logo_width), 0);
        $new_logo_width                 = 380;

        $type = mb_strtolower(mb_substr(mb_strrchr($logo_filename, '.'), 1));
        if ('jpeg' === $type) {
            $type = 'jpg';
        }

        switch ($type) {
            case 'bmp':
                $logo_im = @imagecreatefromwbmp($logo_filename);
                break;
            case 'gif':
                $logo_im = @imagecreatefromgif($logo_filename);
                break;
            case 'jpg':
                $logo_im = @imagecreatefromjpeg($logo_filename);
                break;
            case 'png':
                $logo_im = @imagecreatefrompng($logo_filename);
                if ($logo_im !== false) {
                    imagecolortransparent($logo_im, imagecolorallocatealpha($logo_im, 0, 0, 0, 127));
                    imagealphablending($logo_im, true);
                    imagesavealpha($logo_im, true);
                }
                break;
            default:
                $logo_im = false;
        }

        if ($logo_im !== false) {
            $logo_left = ($width - $new_logo_width) / 2;
            $logo_top  = ($height - $new_logo_height) / 2;

            //logo圖
            imagecopyresampled($im, $logo_im, (int) round((float) $logo_left), (int) round((float) $logo_top), 0, 0, (int) round((float) $new_logo_width), (int) round((float) $new_logo_height), (int) round((float) $logo_width), (int) round((float) $logo_height));
        }
    }

    // header('Content-type: image/png');
    $save = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/header_480.png";
    imagepng($im, $save);
    chmod($save, 0777);
}

function delete_tad_web_directory($dirname)
{
    if (is_dir($dirname)) {
        $dir_handle = opendir($dirname);
    }

    if (!$dir_handle) {
        return false;
    }

    while ($file = readdir($dir_handle)) {
        if ('.' !== $file && '..' !== $file) {
            if (!is_dir($dirname . '/' . $file)) {
                unlink($dirname . '/' . $file);
            } else {
                delete_tad_web_directory($dirname . '/' . $file);
            }
        }
    }
    closedir($dir_handle);
    rmdir($dirname);

    return true;
}

//寫入已使用空間
function check_quota($WebID = '')
{
    global $xoopsDB, $xoopsUser;
    $data = '';
    $dir  = XOOPS_ROOT_PATH . '/uploads/tad_web/';

    $dir_size = get_dir_size("{$dir}{$WebID}/");
    $size     = size2mb($dir_size);
    save_web_config('used_size', $size, $WebID);

    if (_IS_EZCLASS) {
        redis_do($WebID, 'set', '', 'used_size', $dir_size);
    }
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web') . '` SET `used_size`=? WHERE `WebID`=?';
    Utility::query($sql, 'ii', [$dir_size, $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $_SESSION['tad_web'][$WebID]['used_size'] = $dir_size;

    if ($xoopsUser) {
        clear_my_webs_data($WebID);
    }
}

//檢查已使用空間
function get_quota($WebID = '')
{
    global $xoopsModuleConfig, $Web;
    $Web = get_tad_web($WebID);

    $defalt_used_size = round((int) $Web['used_size'] / 1048576, 2);

    $user_default_quota = empty($xoopsModuleConfig['user_space_quota']) ? 500 : (int) $xoopsModuleConfig['user_space_quota'];

    $space_quota = TadWebTools::get_web_config('space_quota', $WebID, 'db');

    $user_space_quota = (empty($space_quota) or 'default' === $space_quota) ? $user_default_quota : (int) $space_quota;

    if ($defalt_used_size >= $user_space_quota) {
        redirect_header("index.php?WebID={$WebID}", 3, sprintf(_MD_TCW_NO_SPACE, $WebID, $defalt_used_size, $user_space_quota));
        exit;
    }
}

function size2mb($size)
{
    $mb = round($size / (1024 * 1024), 0);

    return $mb;
}

function roundsize($size)
{
    $i   = 0;
    $iec = ['B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB'];
    while (($size / 1024) > 1) {
        $size = $size / 1024;
        $i++;
    }

    return (round($size, 1) . ' ' . $iec[$i]);
}

function get_dir_size($dir_name)
{
    $dir_size = 0;
    if (is_dir($dir_name)) {
        if ($dh = opendir($dir_name)) {
            while (false !== ($file = readdir($dh))) {
                if ('.' !== $file && '..' !== $file) {
                    if (is_file($dir_name . '/' . $file)) {
                        $dir_size += filesize($dir_name . '/' . $file);
                    }
                    /* check for any new directory inside this directory */
                    if (is_dir($dir_name . '/' . $file)) {
                        $dir_size += get_dir_size($dir_name . '/' . $file);
                    }
                }
            }
        }
    }
    closedir($dh);

    return $dir_size;
}

//取得額外設定的儲存值
function get_plugin_setup_values($WebID = '', $plugin = '')
{
    global $xoopsDB, $xoopsConfig;

    Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web");
    Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web/$WebID/");
    Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web/$WebID/$plugin/");
    $plugin_setup_values_file = XOOPS_VAR_PATH . "/tad_web/$WebID/$plugin/setup_values.json";

    if (file_exists($plugin_setup_values_file)) {
        $values = json_decode(file_get_contents($plugin_setup_values_file), true);
    } else {
        $myts       = \MyTextSanitizer::getInstance();
        $setup_file = XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$plugin}/setup.php";
        if (file_exists($setup_file)) {
            require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$plugin}/langs/{$xoopsConfig['language']}.php";
            require $setup_file;
        }

        $sql    = 'SELECT `name`, `type`, `value` FROM `' . $xoopsDB->prefix('tad_web_plugins_setup') . '` WHERE `WebID`=? AND `plugin`=?';
        $result = Utility::query($sql, 'is', [$WebID, $plugin]) or Utility::web_error($sql, __FILE__, __LINE__);

        $setup_db_values = [];
        //`theme_id`, `name`, `type`, `value`
        while (list($name, $type, $value) = $xoopsDB->fetchRow($result)) {
            $setup_db_values[$name] = $value;
        }

        foreach ($plugin_setup as $k => $setup) {
            $name          = $setup['name'];
            $value         = isset($setup_db_values[$name]) ? $myts->htmlSpecialChars($setup_db_values[$name]) : $setup['default'];
            $values[$name] = $value;
        }

        file_put_contents($plugin_setup_values_file, json_encode($values, 256));
    }

    return $values;
}

//刪除tad_web某筆資料資料確認
function delete_tad_web_chk($WebID = '', $g2p = 0)
{
    global $xoopsDB, $xoopsTpl;
    if (empty($WebID)) {
        return;
    }

    $pluginsVal = get_db_plugins($WebID);
    $i          = 0;
    foreach ($pluginsVal as $dirname => $plugin) {
        $plugins[$i]['dirname']     = $dirname;
        $plugins[$i]['PluginTitle'] = $plugin['PluginTitle'];
        $plugin_name                = "tad_web_{$dirname}";
        if (!class_exists($$plugin_name)) {
            require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$dirname}/class.php";
            $$plugin_name = new $plugin_name($WebID);
        }
        $plugins[$i]['total'] = $$plugin_name->get_total();

        $i++;
    }

    $xoopsTpl->assign('plugins', $plugins);
    $xoopsTpl->assign('WebID', $WebID);
    $xoopsTpl->assign('g2p', $g2p);
}

//刪除tad_web某筆資料資料
function delete_tad_web($WebID = '')
{
    global $xoopsDB;
    $WebID = (int) $WebID;
    if (empty($WebID)) {
        return;
    }

    $pluginsVal = get_db_plugins($WebID);
    $i          = 0;
    foreach ($pluginsVal as $dirname => $plugin) {
        $plugins[$i]['dirname']     = $dirname;
        $plugins[$i]['PluginTitle'] = $plugin['PluginTitle'];
        $plugin_name                = "tad_web_{$dirname}";
        if (!class_exists($$plugin_name)) {
            require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$dirname}/class.php";
            $$plugin_name = new $plugin_name($WebID);
        }
        $$plugin_name->delete_all();

        $i++;
    }
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_tags') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_power') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_blocks') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_plugins_setup') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_plugins') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_roles') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_config') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID` = ?';
    Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    unset($_SESSION['tad_web'][$WebID]);

    $file = XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}/web_config.php";
    is_file($file) && unlink($file);

    //網站的檔案會整個目錄移除，附件紀錄（背景圖、標題圖、LOGO、老師與班級照片等）也依目錄一併清除
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_files_center') . '` WHERE `sub_dir` = ? OR `sub_dir` LIKE ?';
    Utility::query($sql, 'ss', ["/{$WebID}", "/{$WebID}/%"]) or Utility::web_error($sql, __FILE__, __LINE__);

    //刪除所有附檔
    if (!delete_tad_web_directory(XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}")) {
        Utility::web_error('無法刪除資料夾' . XOOPS_ROOT_PATH . "/uploads/tad_web/{$WebID}");
    }
    if (!delete_tad_web_directory(XOOPS_VAR_PATH . "/tad_web/{$WebID}")) {
        Utility::web_error('無法刪除資料夾' . XOOPS_VAR_PATH . "/tad_web/{$WebID}");
    }
}

//更新最後被拜訪日期
function update_last_accessed($WebID = '')
{
    global $xoopsDB;

    $last_accessed = date('Y-m-d H:i:s');

    if (_IS_EZCLASS) {
        redis_do($WebID, 'set', '', 'last_accessed', $last_accessed);
    } else {
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web') . '` SET `last_accessed`=? WHERE `WebID`=?';
        Utility::query($sql, 'si', [$last_accessed, $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

function redis_do($WebID, $act = 'set', $plugin = '', $key = '', $value = '')
{
    if (class_exists('Redis')) {
        $redis = new Redis();
        // $redis->connect('120.115.2.85', 6379);
        $redis->connect('127.0.0.1', 6379);
        $KEY = !empty($plugin) ? "$WebID:$plugin:$key" : "$WebID:$key";

        if ($act == 'set') {
            return $redis->set($KEY, $value);
        } elseif ($act == 'incr') {
            return $redis->incr($KEY);
        } else {

            return $redis->get($KEY);
        }
    }
}

//依編輯器插入的分頁記號拆開內文；不斷行空白可能存成 &nbsp; 或字元本身，樣式裡的空格也可能不同
function tad_web_split_pages($content)
{
    $pattern = '~<div style="page-break-after:\s*always;?">\s*<span style="display:\s*none;?">(?:&nbsp;|\xC2\xA0)</span>\s*</div>~';

    return preg_split($pattern, (string) $content) ?: [(string) $content];
}

/**  * 獲取文章內容(當前分頁)
 * @param string $content 文章內容
 * @param int $page 頁數
 * @return array
 */
function get_article_content($content, $page = 1)
{
    $page = $page ? (int) $page : 1;

    $article = ['info' => [], 'pages' => 1];

    if (!empty($content)) {
        $contents = tad_web_split_pages($content);

        $article['pages'] = count($contents);

        ($page > $article['pages']) && $page = $article['pages'];

        $article['info'] = $contents[$page - 1];
    }

    return $article;
}

//以流水號取得某筆tad_web_notice資料
function get_tad_web_notice($NoticeID = '')
{
    global $xoopsDB;

    if (empty($NoticeID)) {
        return;
    }

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_notice') . '` WHERE `NoticeID` = ?';
    $result = Utility::query($sql, 'i', [$NoticeID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

//取得系統預設的OpenID登入方式
function get_sys_openid()
{
    $auth_method          = [];
    $TadLoginModuleConfig = Utility::getXoopsModuleConfig('tad_login');
    if ($TadLoginModuleConfig) {
        $auth_method = $TadLoginModuleConfig['auth_method'];
    }

    return $auth_method;
}

//設定小幫手
function set_assistant($WebID, $CateID = '', $MemID = '', $plugin = '')
{
    global $xoopsDB;
    if (empty($CateID) or empty($MemID)) {
        return;
    }

    // 分類與學生都必須屬於此網站
    $sql    = 'SELECT a.`CateID` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS b ON b.`WebID`=a.`WebID` WHERE a.`CateID`=? AND a.`WebID`=? AND b.`MemID`=? LIMIT 0,1';
    $result = Utility::query($sql, 'iii', [(int) $CateID, (int) $WebID, (int) $MemID]) or Utility::web_error($sql, __FILE__, __LINE__);
    if (!is_my_web_id($WebID) || !$xoopsDB->fetchRow($result)) {
        return;
    }

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_cate_assistant') . '` (`CateID`, `AssistantType`, `AssistantID`, `plugin`) VALUES (?, ?, ?, ?)';
    Utility::query($sql, 'isis', [$CateID, 'MemID', $MemID, $plugin]) or Utility::web_error($sql, __FILE__, __LINE__);
}

//儲存小幫手的編輯紀錄
function save_assistant_post($WebID, $plugin = '', $CateID = '', $ColName = '', $ColSN = '')
{
    global $xoopsDB;

    if (empty($ColName) or empty($ColSN)) {
        return;
    }

    $AssistantID = (int) ($_SESSION['AssistantID'][$CateID] ?? 0);

    if (empty($AssistantID)) {
        return;
    }

    $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_web_assistant_post') . '` ( `plugin`, `ColName`, `ColSN`, `CateID`, `AssistantType`, `AssistantID` ) VALUES ( ?, ?, ?, ?, ?, ? )';
    Utility::query($sql, 'ssiisi', [$plugin, $ColName, $ColSN, $CateID, $_SESSION['AssistantType'][$CateID] ?? null, $AssistantID]) or Utility::web_error($sql, __FILE__, __LINE__);
    clear_assistant_cache($WebID, $plugin);
}

//刪除資料時，一併刪除小幫手的編輯紀錄
function delete_assistant_post($WebID, $plugin, $ColName, $ColSN)
{
    global $xoopsDB;

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_assistant_post') . '` WHERE `plugin`=? AND `ColName`=? AND `ColSN`=?';
    Utility::query($sql, 'ssi', [$plugin, $ColName, (int) $ColSN]) or Utility::web_error($sql, __FILE__, __LINE__);
    clear_assistant_cache($WebID, $plugin);
}

//檢查某個內容是否是小幫手發的
function is_assistant($WebID, $plugin = '', $DefCateID = '', $DefColName = '', $DefColSN = '')
{
    global $xoopsDB;
    $assistant_cache_file = XOOPS_VAR_PATH . "/tad_web/$WebID/$plugin/assistants.json";
    $mems                 = [];
    if (file_exists($assistant_cache_file)) {
        $mems = json_decode(file_get_contents($assistant_cache_file), true);
    } else {
        $sql    = 'SELECT b.`ColName`, b.`ColSN`, b.`CateID`, b.`AssistantType`, b.`AssistantID` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web_assistant_post') . '` AS b ON a.`CateID`=b.`CateID` WHERE a.`WebID`=? AND b.`plugin`=?';
        $result = Utility::query($sql, 'is', [$WebID, $plugin]) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($ColName, $ColSN, $CateID, $AssistantType, $AssistantID) = $xoopsDB->fetchRow($result)) {
            if ('MemID' === $AssistantType) {
                $mem = get_tad_web_mems($AssistantID);
            } elseif ('ParentID' === $AssistantType) {
                $mem = get_tad_web_parent($AssistantID);
            }
            $mems[$CateID][$ColName][$ColSN] = $mem;
        }
        Utility::mk_dir(dirname($assistant_cache_file));
        file_put_contents($assistant_cache_file, json_encode($mems, 256));
    }
    if (isset($mems[$DefCateID][$DefColName][$DefColSN])) {
        return $mems[$DefCateID][$DefColName][$DefColSN];
    }
}

//是否有管理權（或由自己發布的），判斷是否要秀出管理工具
function isCanEdit($WebID = null, $plugin = '', $CateID = '', $ColName = '', $ColSN = '')
{
    global $isMyWeb;

    // $_SESSION['isAssistant'][$plugin] = $CateID;
    // $_SESSION['AssistantType'][$CateID]   = 'MemID';
    // $_SESSION['AssistantID'][$CateID]     = $_SESSION['LoginMemID'];

    if (!empty($WebID) and $isMyWeb) {
        return true;
    } elseif (!empty($_SESSION['tad_web_adm'])) {
        return true;
    } elseif ($ColName and $ColSN) {
        $mem = is_assistant($WebID, $plugin, $CateID, $ColName, $ColSN);
        // die(var_export($mem));
        // array(
        //     'MemID' => '1',
        //     'MemName' => 'stu1',
        //     'MemNickName' => 'stu1',
        //     'MemSex' => '1',
        //     'MemUnicode' => '106001',
        //     'MemBirthday' => '2001-10-18',
        //     'MemExpertises' => '',
        //     'uid' => '0',
        //     'MemUname' => 'stu1',
        //     'MemPasswd' => 'stu1',
        //     'MemNum' => '1',
        //     'CateID' => '1',
        // )
        return isMyAssistantPost($WebID, $plugin, $CateID, $ColName, $ColSN);
    } elseif ($CateID and $plugin) {
        if (isset($_SESSION['isAssistant'][$plugin], $_SESSION['LoginWebID']) && $CateID == $_SESSION['isAssistant'][$plugin] && $WebID == $_SESSION['LoginWebID']) {
            return true;
        }

        return false;
    }

    return false;
}

function chk_self_web($WebID, $other = null)
{
    global $isMyWeb, $MyWebs;

    $WebID = (int) $WebID;
    if ($isMyWeb) {
        return true;
    }

    if ($MyWebs) {
        redirect_header('index.php?WebID=' . (int) $MyWebs[0], 3, _MD_TCW_AUTO_TO_HOME);
    }

    // 學生／家長小幫手：須有小幫手身分，且只能操作自己登入的網站
    if (!empty($other) && isset($_SESSION['LoginWebID']) && (int) $_SESSION['LoginWebID'] === $WebID) {
        return true;
    }

    redirect_header("index.php?WebID={$WebID}", 3, _MD_TCW_NOT_OWNER);
}

//以 WebID 判斷目前使用者是否為該網站管理者（不依賴全域 $isMyWeb，供 AJAX 端點使用）
function is_my_web_id($WebID)
{
    global $MyWebs;
    if (!empty($_SESSION['tad_web_adm'])) {
        return true;
    }
    $WebID = (int) $WebID;
    if (empty($WebID) || empty($MyWebs) || !is_array($MyWebs)) {
        return false;
    }
    return in_array($WebID, array_map('intval', $MyWebs), true);
}

//是否為訪客（沒有以網站帳號、學生或家長身分登入）
function tad_web_is_guest()
{
    global $xoopsUser;

    return !is_object($xoopsUser) && empty($_SESSION['tad_web_adm']) && empty($_SESSION['LoginWebID'])
        && empty($_SESSION['LoginMemID']) && empty($_SESSION['LoginParentID']);
}

//網站是否已關閉，且目前使用者不是該網站的管理者（直接查資料表，工作階段裡的可能是關閉前的資料）
function tad_web_is_closed($WebID)
{
    global $xoopsDB;

    if (is_my_web_id($WebID)) {
        return false;
    }
    $sql    = 'SELECT `WebEnable` FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID`=?';
    $result = Utility::query($sql, 'i', [(int) $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    $row    = $xoopsDB->fetchArray($result);

    return '1' !== (string) ($row['WebEnable'] ?? '');
}

// 查詢條件：排除目前使用者沒有觀看權限的分類與資料，讓筆數限制和分頁只計算看得到的資料。$alias 為資料表的別名
function tad_web_readable_sql($WebID, $ColName = '', $alias = '')
{
    if (empty($WebID) || is_my_web_id($WebID)) {
        return '';
    }

    $power  = new \XoopsModules\Tad_web\Power($WebID);
    $prefix = $alias ? "`{$alias}`." : '';
    $and    = '';
    foreach (array_filter(['CateID', $ColName]) as $col) {
        $deny = $can = [];
        foreach ((array) $power->get_power('read', $col) as $sn => $power_val) {
            // 權限設定相同時，判斷結果也相同，每種設定只檢查一次
            if (!empty($power_val) && !($can[$power_val] ??= $power->check_power('read', $col, $sn, '', false))) {
                $deny[] = (int) $sn;
            }
        }
        if ($deny) {
            $and .= " AND {$prefix}`{$col}` NOT IN (" . implode(',', $deny) . ')';
        }
    }

    return $and;
}

// 以內容所屬的網站（不是網址上的網站）檢查資料本身與所屬分類的觀看權限
function tad_web_can_read($WebID, $ColName, $ColSN, $CateID, $plugin)
{
    $power   = new \XoopsModules\Tad_web\Power($WebID);
    $isOwner = is_my_web_id($WebID);

    return $power->check_power('read', $ColName, $ColSN, $plugin, $isOwner)
        && (empty($CateID) || $power->check_power('read', 'CateID', $CateID, $plugin, $isOwner));
}

// 內容頁檢查：資料不存在時回到列表；不屬於網址上的網站時，轉到所屬網站的同一筆資料，由該網站檢查觀看權限
function tad_web_chk_owner($data, $ColName, $ColSN, $WebID)
{
    $page = basename((string) $_SERVER['SCRIPT_NAME']);
    if (empty($data)) {
        redirect_header("{$page}?WebID=" . (int) $WebID, 3, _MD_TCW_DATA_NOT_EXIST);
    }
    // 全站共用的行事曆事件不屬於任何網站（WebID 為 0），留在目前的網站顯示
    if (!empty($data['WebID']) && (int) $data['WebID'] !== (int) $WebID) {
        header("location: {$page}?WebID=" . (int) $data['WebID'] . "&{$ColName}=" . (int) $ColSN);
        exit;
    }
}

// 「由學生上傳，並於截止日後公開」的作品，截止前只有網站管理者和登入此網站的學生、家長可以開啟，
// 看得到哪些檔案由 tad_web_works_files() 決定
function tad_web_works_is_open($WebID, $WorksKind, $WorksDate)
{
    return 'mem_after_end' !== $WorksKind || strtotime((string) $WorksDate) < time() || is_my_web_id($WebID)
        || (!empty($_SESSION['LoginWebID']) && (int) $_SESSION['LoginWebID'] === (int) $WebID);
}

// 目前使用者看得到某件作品的哪些檔案，作品頁、編輯表單與下載共用。$work 為作品的資料，傳回檔案編號，沒有限制時傳回 null。
// 「由學生上傳，並於截止日後公開」的作品，截止前學生（包括小幫手）只看得到自己交的檔案，家長只看得到自己孩子交的，
// 發布作品時附上的檔案則都看得到
function tad_web_works_files($work)
{
    global $xoopsDB;

    if (empty($work['WorksID']) || 'mem_after_end' !== $work['WorksKind'] || strtotime((string) $work['WorksDate']) < time() || is_my_web_id($work['WebID'])) {
        return null;
    }
    $WebID   = (int) $work['WebID'];
    $WorksID = (int) $work['WorksID'];

    // 登入此網站的學生，或家長的孩子
    $mems = [];
    if ((int) ($_SESSION['LoginWebID'] ?? 0) === $WebID) {
        $mems = array_filter([(int) ($_SESSION['LoginMemID'] ?? 0), (int) ($_SESSION['LoginParentMemID'] ?? 0)]);
    }

    // 每個檔案是哪位學生交的
    $owner  = [];
    $sql    = 'SELECT `MemID`, `all_files_sn` FROM `' . $xoopsDB->prefix('tad_web_works_content') . '` WHERE `WorksID`=? AND `WebID`=?';
    $result = Utility::query($sql, 'ii', [$WorksID, $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($MemID, $all_files_sn) = $xoopsDB->fetchRow($result)) {
        $owner += array_fill_keys(explode(',', (string) $all_files_sn), (int) $MemID);
    }

    // 不在學生紀錄中的檔案，可能是發布時附上的，也可能是 2.4 以前再次上傳時從紀錄遺漏的學生作品。
    // 老師附上的檔案有會員編號；沒有會員編號的，只有小幫手發布的作品才視為附上的檔案
    $sql                = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_web_assistant_post') . '` WHERE `plugin`=? AND `ColName`=? AND `ColSN`=?';
    $result             = Utility::query($sql, 'ssi', ['works', 'WorksID', $WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);
    list($by_assistant) = $xoopsDB->fetchRow($result);

    $only = [];
    foreach (TadWebTools::files($WebID)->item('WorksID', $WorksID)->files() as $file) {
        if (isset($owner[$file->id]) ? in_array($owner[$file->id], $mems, true) : ($file->uid > 0 || $by_assistant)) {
            $only[] = $file->id;
        }
    }

    return $only;
}

// 留言簿的回覆沒有自己的分類，觀看權限依所屬主題的分類
function tad_web_discuss_cate($ReDiscussID, $CateID)
{
    global $xoopsDB;

    if (empty($ReDiscussID)) {
        return $CateID;
    }
    $sql    = 'SELECT `CateID` FROM `' . $xoopsDB->prefix('tad_web_discuss') . '` WHERE `DiscussID`=?';
    $result = Utility::query($sql, 'i', [(int) $ReDiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);
    $row    = $xoopsDB->fetchArray($result);

    return $row['CateID'] ?? $CateID;
}

// 目前使用者能不能看到某筆資料，供附件下載檢查，規則和內容頁相同。$row 為該筆資料的內容
function tad_web_can_view($WebID, $plugin, $ColName, $ColSN, $row)
{
    // 網站管理者看得到自己網站的所有資料
    if (is_my_web_id($WebID)) {
        return true;
    }
    if (tad_web_is_closed($WebID)) {
        return false;
    }
    // 小幫手編輯自己發布的資料時（包括草稿），要能開啟原有的附件
    if (isMyAssistantPost($WebID, $plugin, $row['CateID'], $ColName, $ColSN)) {
        return true;
    }

    $CateID = $row['CateID'];
    $show   = true;
    if ('news' === $plugin) {
        // 草稿
        $show = '1' == $row['NewsEnable'];
    } elseif ('homework' === $plugin) {
        // 還沒到發布時間的聯絡簿
        $show = !empty($row['HomeworkPostDate']) && $row['HomeworkPostDate'] <= date('Y-m-d H:i:s');
    } elseif ('works' === $plugin) {
        $show = tad_web_works_is_open($WebID, $row['WorksKind'], $row['WorksDate']);
    } elseif ('discuss' === $plugin) {
        $CateID = tad_web_discuss_cate($row['ReDiscussID'], $CateID);
    }

    return $show && tad_web_can_read($WebID, $ColName, $ColSN, $CateID, $plugin);
}

//以資料表與主鍵查出所屬網站，判斷目前使用者是否為該網站管理者
function is_my_web_data($table, $ColName, $ColSN)
{
    global $xoopsDB;
    $table   = preg_replace('/[^a-z0-9_]/', '', (string) $table);
    $ColName = preg_replace('/[^A-Za-z0-9_]/', '', (string) $ColName);
    $ColSN   = (int) $ColSN;
    if (empty($table) || empty($ColName) || empty($ColSN)) {
        return false;
    }
    $sql         = 'SELECT `WebID` FROM `' . $xoopsDB->prefix($table) . "` WHERE `{$ColName}`=?";
    $result      = Utility::query($sql, 'i', [$ColSN]) or Utility::web_error($sql, __FILE__, __LINE__);
    list($WebID) = $xoopsDB->fetchRow($result);
    return is_my_web_id($WebID);
}

//儲存後轉到指定頁面；有附件不符規定而沒有存入時，先顯示原因
function tad_web_go($url): never
{
    if ('' !== TadWebTools::$file_error) {
        redirect_header($url, 5, TadWebTools::$file_error);
    }
    header("location: {$url}");
    exit;
}

//檢查權限後送出附件
function tad_web_download($WebID, $files_sn, $table, $ColName): never
{
    $WebID = chk_file_download($WebID, $files_sn, $table, $ColName);
    TadWebTools::files($WebID)->downloadOrRedirect((int) $files_sn);
}

//附件下載前檢查：檔案須屬於此網站的某筆資料，且目前使用者看得到那筆資料。傳回檔案所屬的網站編號
function chk_file_download($WebID, $files_sn, $table, $ColName)
{
    global $xoopsDB;

    $WebID   = (int) $WebID;
    $table   = preg_replace('/[^a-z0-9_]/', '', (string) $table);
    $ColName = preg_replace('/[^A-Za-z0-9_]/', '', (string) $ColName);
    $ok      = false;

    $file = TadWebTools::files($WebID)->find((int) $files_sn);
    if ($file && $file->itemName === $ColName && $table) {
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix($table) . "` WHERE `{$ColName}`=?";
        $result = Utility::query($sql, 'i', [(int) $file->itemSn]) or Utility::web_error($sql, __FILE__, __LINE__);
        $row    = $xoopsDB->fetchArray($result);
        // 舊的下載連結沒有 WebID，此時以資料所屬網站檢查權限
        if (!empty($row) && empty($WebID)) {
            $WebID = (int) $row['WebID'];
        }
        if (!empty($row) && (int) $row['WebID'] === $WebID) {
            $plugin = substr($table, strlen('tad_web_'));
            $ok     = tad_web_can_view($WebID, $plugin, $ColName, (int) $file->itemSn, $row);
            // 作品截止前不能下載其他學生交的檔案，發布作品的小幫手也一樣
            if ($ok && 'works' === $plugin) {
                $only = tad_web_works_files($row);
                $ok   = null === $only || in_array($file->id, $only, true);
            }
        }
    }

    if (!$ok) {
        redirect_header("index.php?WebID={$WebID}", 3, _MD_TCW_NOW_READ_POWER);
    }

    return $WebID;
}

//AJAX 端點：非該網站管理者時回應 403 並結束
function chk_ajax_web_owner($WebID)
{
    if (!is_my_web_id($WebID)) {
        http_response_code(403);
        exit;
    }
}

//檢查目前的小幫手是否為某筆資料的發布者（且仍在該網站、該分類擔任小幫手）
function isMyAssistantPost($WebID, $plugin = '', $CateID = '', $ColName = '', $ColSN = '')
{
    if (empty($plugin) || empty($CateID) || empty($ColName) || empty($ColSN)) {
        return false;
    }
    if (!isset($_SESSION['LoginWebID'], $_SESSION['isAssistant'][$plugin], $_SESSION['AssistantType'][$CateID], $_SESSION['AssistantID'][$CateID])) {
        return false;
    }
    if ((int) ($_SESSION['LoginWebID'] ?? 0) !== (int) $WebID || (int) ($_SESSION['isAssistant'][$plugin] ?? 0) !== (int) $CateID) {
        return false;
    }

    $mem = is_assistant($WebID, $plugin, $CateID, $ColName, $ColSN);
    if (empty($mem)) {
        return false;
    }

    $AssistantType = $_SESSION['AssistantType'][$CateID] ?? null;
    if (!in_array($AssistantType, ['MemID', 'ParentID'], true) || empty($mem[$AssistantType])) {
        return false;
    }

    return (int) $mem[$AssistantType] === (int) ($_SESSION['AssistantID'][$CateID] ?? 0);
}

//修改、刪除前檢查：資料須屬於該網站，且目前使用者為網站管理者、發布者本人或發布該資料的小幫手；否則導回
function chk_edit_data($table, $ColName, $ColSN, $WebID, $plugin = '')
{
    global $xoopsDB, $xoopsUser, $isMyWeb;

    $table   = preg_replace('/[^a-z0-9_]/', '', (string) $table);
    $ColName = preg_replace('/[^A-Za-z0-9_]/', '', (string) $ColName);
    $ColSN   = (int) $ColSN;
    $WebID   = (int) $WebID;

    $data = [];
    if ($table && $ColName && $ColSN && $WebID) {
        $sql    = 'SELECT `CateID`, `uid` FROM `' . $xoopsDB->prefix($table) . "` WHERE `{$ColName}`=? AND `WebID`=?";
        $result = Utility::query($sql, 'ii', [$ColSN, $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $data   = $xoopsDB->fetchArray($result);
    }

    if (empty($data)) {
        redirect_header("index.php?WebID={$WebID}", 3, _MD_TCW_NOT_OWNER);
    }

    if (!empty($_SESSION['tad_web_adm']) || $isMyWeb) {
        return $data;
    } elseif (isMyAssistantPost($WebID, $plugin, $data['CateID'], $ColName, $ColSN)) {
        return $data;
    } elseif (is_object($xoopsUser) && (int) $data['uid'] === (int) $xoopsUser->uid()) {
        return $data;
    }

    redirect_header("index.php?WebID={$WebID}", 3, _MD_TCW_NOT_OWNER);
}
