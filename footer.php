<?php
use XoopsModules\Tadtools\FancyBox;
use XoopsModules\Tadtools\FooTable;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_login\Tools as TadLoginTools;
use XoopsModules\Tad_web\Power;
use XoopsModules\Tad_web\Tools as TadWebTools;
use XoopsModules\Tad_web\WebCate;
use Xmf\Request;

$mod_css_v = file_exists(XOOPS_ROOT_PATH . '/modules/tad_web/css/module.css') ? filemtime(XOOPS_ROOT_PATH . '/modules/tad_web/css/module.css') : time();
$xoTheme->addStylesheet("modules/tad_web/css/module.css?v={$mod_css_v}");
$xoTheme->addStylesheet('modules/tadtools/css/xoops.css');

$xoopsTpl->assign('op', $op);
// 防 CSRF：提供樣板使用的 token，並載入自動補 token 的腳本
$xoopsTpl->assign('tad_web_token_query', tad_web_token_query());
tad_web_add_token_js();
$xoopsTpl->assign('WebTitle', $WebTitle);
$xoopsTpl->assign('Web', $Web);
$xoopsTpl->assign('_IS_EZCLASS', _IS_EZCLASS);

$xoopsTpl->assign('nowTS', time());
$xoopsTpl->assign('today', date('Y-m-d'));

if (isset($LoginWebID)) {
    $xoopsTpl->assign('LoginMemID', $LoginMemID);
    $xoopsTpl->assign('LoginMemName', $LoginMemName);
    $xoopsTpl->assign('LoginMemNickName', $LoginMemNickName);
    $xoopsTpl->assign('LoginWebID', $LoginWebID);
    $LoginCateID = isset($LoginCateID) ? $LoginCateID : '';
    $xoopsTpl->assign('LoginCateID', $LoginCateID);
}

if (isset($LoginParentID)) {
    $xoopsTpl->assign('LoginParentID', $LoginParentID);
    $xoopsTpl->assign('LoginParentName', $LoginParentName);
    $xoopsTpl->assign('LoginParentMemID', $LoginParentMemID);
    $xoopsTpl->assign('LoginWebID', $LoginWebID);
    $LoginCateID = isset($LoginCateID) ? $LoginCateID : '';
    $xoopsTpl->assign('LoginCateID', $LoginCateID);
}

// 當前 當前
if (!empty($plugin)) {
    $xoopsTpl->assign('plugin', $plugin);
    $xoopsTpl->assign('now_plugin', $plugin_menu_var[$plugin] ?? []);
}

// 從 menu_var.php 讀出來的檔，較原始
$xoopsTpl->assign('plugin_menu_var', $plugin_menu_var);
// 整理後的檔，會隨著簡化選單而架構有所不同
if (!empty($Web)) {
    Utility::test($menu_var, 'var', 'dd');
    $xoopsTpl->assign('menu_var', tad_web_escape_menu_titles($menu_var));
}

$xoopsTpl->assign('isMyWeb', $isMyWeb);
$xoopsTpl->assign('your_version', $xoopsModule->version());
if (!defined('_DISPLAY_MODE')) {
    define('_DISPLAY_MODE', 'page');
}
Utility::test(_DISPLAY_MODE, 'test', 'dd');
$xoopsTpl->assign('web_display_mode', _DISPLAY_MODE);

if ($WebID and _DISPLAY_MODE === 'home') {
    $xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) ($WebTitle), ENT_QUOTES, 'UTF-8'));
    $xoopsTpl->assign('xoops_sitename', htmlspecialchars((string) ($WebName), ENT_QUOTES, 'UTF-8'));
    $xoopsTpl->assign('logo_img', XOOPS_URL . "/uploads/tad_web/{$WebID}/header_480.png");
    $xoopsTpl->assign('fb_description', htmlspecialchars((string) ($WebName), ENT_QUOTES, 'UTF-8', false));
} elseif ($WebID and _DISPLAY_MODE !== 'home') {
    $xoopsTpl->assign('xoops_sitename', htmlspecialchars((string) ($WebName), ENT_QUOTES, 'UTF-8'));
    $xoopsTpl->assign('logo_img', XOOPS_URL . "/uploads/tad_web/{$WebID}/header_480.png");
}

$FooTable = new FooTable();
$FooTable->render();

//區塊
get_tad_web_blocks($WebID);

//登入區塊及選單
if (!empty($_SESSION['LoginMemID']) or !empty($_SESSION['LoginParentID']) or $xoopsUser) {
    tad_web_my_menu($WebID);
    get_marquee();
} else {
    tad_web_login($WebID);
}

//取得通知內容
function get_marquee()
{
    global $xoopsDB, $xoopsTpl;
    $user_kind = '';
    if (!empty($_SESSION['LoginMemID'])) {
        $user_kind = 'mem';
    } elseif (!empty($_SESSION['LoginParentID'])) {
        $user_kind = 'parent';
    } else {
        $user_kind = 'master';
    }

    $tad_web_notice_file = XOOPS_VAR_PATH . "/tad_web/tad_web_notice.json";
    if (file_exists($tad_web_notice_file)) {
        $data_arr = get_json_file($tad_web_notice_file);
    } else {
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_notice') . '` ORDER BY `NoticeDate` DESC LIMIT 0,5';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $data_arr = [];
        while (false !== ($data = $xoopsDB->fetchArray($result))) {
            $NoticeID                               = $data['NoticeID'];
            $data_arr[$NoticeID]                    = $data;
            $data_arr[$NoticeID]['NoticeShortDate'] = mb_substr($data['NoticeDate'], 0, 10);
        }
        file_put_contents($tad_web_notice_file, json_encode($data_arr, 256));
    }
    $marquee_arr = [];
    foreach ($data_arr as $NoticeID => $Notice) {
        if (!empty($Notice['NoticeWho'])) {
            if (strpos($Notice['NoticeWho'], $user_kind) !== false) {
                $marquee_arr[$NoticeID] = $Notice;
            }
        } else {
            $marquee_arr[$NoticeID] = $Notice;
        }
    }

    $xoopsTpl->assign('marquee_arr', $marquee_arr);

    if ($marquee_arr) {
        $FancyBox = new FancyBox('.show_notice', '480px', '480px');
        $FancyBox->render(false);
    }
}

//我的選單
function tad_web_my_menu($defaltWebID)
{
    global $xoopsDB, $xoopsTpl, $xoopsUser, $MyWebID, $xoopsModuleConfig, $WebTitle;

    //未登入
    if (!$xoopsUser and empty($_SESSION['LoginMemID']) and empty($_SESSION['LoginParentID'])) {
    } else {
        $defaltWebName = '';
        if (!empty($_SESSION['LoginMemID'])) {
            $user_kind   = 'mem';
            $user_name   = $_SESSION['LoginMemName'] ?? null;
            $defaltWebID = $_SESSION['LoginWebID'] ?? null;
            $back_home   = empty($WebTitle) ? _MD_TCW_HOME : sprintf(_MD_TCW_TO_MY_WEB, htmlspecialchars((string) $WebTitle, ENT_QUOTES, 'UTF-8'));
            // $add_power = ['discuss'];
            $add_power = [];
            //小幫手
            if (!isset($_SESSION['isAssistant'])) {
                $sql    = 'SELECT `CateID`, `plugin` FROM `' . $xoopsDB->prefix('tad_web_cate_assistant') . '` WHERE `AssistantType`=? AND `AssistantID`=?';
                $result = Utility::query($sql, 'si', ['MemID', $_SESSION['LoginMemID']]) or Utility::web_error($sql, __FILE__, __LINE__);
                while (list($CateID, $plugin_dir) = $xoopsDB->fetchRow($result)) {
                    $add_power[]                          = $plugin_dir;
                    $_SESSION['isAssistant'][$plugin_dir] = $CateID;
                    $_SESSION['AssistantType'][$CateID]   = 'MemID';
                    $_SESSION['AssistantID'][$CateID]     = $_SESSION['LoginMemID'];
                }
            } else {
                $add_power = array_keys((array) ($_SESSION['isAssistant'] ?? []));
            }
            // die(var_export($add_power));
        } elseif (!empty($_SESSION['LoginParentID'])) {
            $user_kind   = 'parent';
            $user_name   = $_SESSION['LoginParentName'] ?? null;
            $defaltWebID = $_SESSION['LoginWebID'] ?? null;
            $back_home   = empty($WebTitle) ? _MD_TCW_HOME : sprintf(_MD_TCW_TO_MY_WEB, htmlspecialchars((string) $WebTitle, ENT_QUOTES, 'UTF-8'));
            $add_power   = ['discuss']; //小幫手
            if (!isset($_SESSION['isAssistant'])) {
                $sql    = 'SELECT `CateID`, `plugin` FROM `' . $xoopsDB->prefix('tad_web_cate_assistant') . '` WHERE `AssistantType` = ? AND `AssistantID` = ?';
                $result = Utility::query($sql, 'si', ['ParentID', $_SESSION['LoginParentID']]) or Utility::web_error($sql, __FILE__, __LINE__);

                while (list($CateID, $plugin_dir) = $xoopsDB->fetchRow($result)) {
                    $add_power[]                          = $plugin_dir;
                    $_SESSION['isAssistant'][$plugin_dir] = $CateID;
                    $_SESSION['AssistantType'][$CateID]   = 'ParentID';
                    $_SESSION['AssistantID'][$CateID]     = $_SESSION['LoginParentID'];
                }
            }
        } else {
            $user_kind = 'xoops';
            $user_name = $xoopsUser->name();
            $add_power = [];
            $MyWebID   = TadWebTools::MyWebID('1');

            $showDefWebID = $defaltWebID;
            $is_tad_web_adm = !empty($_SESSION['tad_web_adm']);
            $get_WebID      = Request::getInt('WebID');
            $uid            = $is_tad_web_adm ? get_web_uid($showDefWebID) : $xoopsUser->uid();

            // 預設值，避免未進入下方判斷時產生未定義變數
            $webs             = [];
            $size             = $quota             = $defalt_used_size             = $percentage             = '';
            $progress_color   = '';
            $defaltWebName    = $defaltWebTitle    = '';
            $back_home        = '';

            $my_webs_data_file = XOOPS_VAR_PATH . "/tad_web/my_webs_data/$uid.json";

            if ($is_tad_web_adm && $get_WebID > 0) {
                $MyWebID[$get_WebID] = $get_WebID;
            }

            $AllMyWebID = implode(',', $MyWebID);
            if (empty($AllMyWebID)) {
                // redirect_header(XOOPS_URL, 3, "{$user_name} 名下無任何班網，請重新申請或換個方式登入。");
            }

            $MyWebID = $is_tad_web_adm ? $get_WebID : $defaltWebID;
            Utility::test($my_webs_data_file, 'MyWebID', 'dd');
            if ($MyWebID) {
                // 管理員檢視他站時，清單混有管理員自己的網站，不讀寫該站長的快取，避免污染站長的「我的網站」清單
                $use_webs_cache = !$is_tad_web_adm;
                if ($use_webs_cache && file_exists($my_webs_data_file)) {
                    $webs = get_json_file($my_webs_data_file);
                    $webs = is_array($webs) ? $webs : [];
                    Utility::test($webs, 'webs', 'dd');
                }
                // 快取不存在，或快取中缺少自己名下的網站（快取過期）時，重新查詢
                if (!empty($AllMyWebID) && (!$use_webs_cache || !file_exists($my_webs_data_file) || (!isset($webs[$MyWebID]) && in_array((int) $MyWebID, array_map('intval', explode(',', $AllMyWebID)), true)))) {
                    $webs = [];
                    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebID` IN (' . $AllMyWebID . ') ORDER BY `WebSort`';
                    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
                    $i      = $defalt_used_size      = 0;

                    while (false !== ($all = $xoopsDB->fetchArray($result))) {
                        foreach ($all as $k => $v) {
                            $$k = $v;
                        }

                        $webs[$WebID]['title'] = $WebTitle;
                        $webs[$WebID]['WebID'] = $WebID;
                        $webs[$WebID]['name']  = $WebName;

                        if (_IS_EZCLASS) {
                            $webs[$WebID]['used_size'] = redis_do($WebID, 'get', '', 'used_size');
                        } else {
                            $webs[$WebID]['used_size'] = $used_size;
                        }

                        $webs[$WebID]['url'] = preg_match('/modules\/tad_web/', $_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] . "?WebID={$WebID}" : XOOPS_URL . "/modules/tad_web/index.php?WebID={$WebID}";

                        $i++;
                    }
                    if ($use_webs_cache) {
                        file_put_contents($my_webs_data_file, json_encode($webs, 256));
                    }
                }

                if (!empty($showDefWebID)) {
                    $defaltWebID = $showDefWebID;
                }

                $defaltWebID = $is_tad_web_adm ? $get_WebID : $defaltWebID;

                $defaltWebTitle   = isset($webs[$defaltWebID]['title']) ? $webs[$defaltWebID]['title'] : '';
                $defaltWebName    = isset($webs[$defaltWebID]['name']) ? $webs[$defaltWebID]['name'] : '';
                $defalt_used_size = isset($webs[$defaltWebID]['used_size']) ? (int) $webs[$defaltWebID]['used_size'] : 0;

                $back_home = empty($defaltWebName) ? _MD_TCW_HOME : sprintf(_MD_TCW_TO_MY_WEB, htmlspecialchars((string) $defaltWebName, ENT_QUOTES, 'UTF-8'));

                if (!defined('_SHOW_UNABLE')) {
                    define('_SHOW_UNABLE', '1');
                }
                $space_quota = TadWebTools::get_web_config('space_quota', $defaltWebID);
                $space_quota = empty($space_quota) ? 500 : $space_quota;
                $quota       = (empty($space_quota) or $space_quota == "default") ? $xoopsModuleConfig['user_space_quota'] : $space_quota;

                $size = size2mb($defalt_used_size);

                $percentage = $quota > 0 ? round($size / $quota, 2) * 100 : 0;

                if ($percentage <= 70) {
                    $progress_color = 'success';
                } elseif ($percentage <= 90) {
                    $progress_color = 'warning';
                } elseif ($percentage > 90) {
                    $progress_color = 'danger';
                }
            }

            $xoopsTpl->assign('size', $size);
            $xoopsTpl->assign('quota', $quota);
            $xoopsTpl->assign('defalt_used_size', $defalt_used_size);
            $xoopsTpl->assign('percentage', $percentage);
            $xoopsTpl->assign('progress_color', $progress_color);
            $xoopsTpl->assign('webs', $webs);
            $xoopsTpl->assign('adm_defaltWebName', sprintf(_MD_TCW_ADM_DEFALTWEBNAME, htmlspecialchars((string) $defaltWebName, ENT_QUOTES, 'UTF-8')));

            if (isset($_SESSION['isAssistant'])) {
                $xoopsTpl->assign('isAssistant', $_SESSION['isAssistant']);
                $xoopsTpl->assign('AssistantTypeArr', $_SESSION['AssistantType'] ?? null);
                $xoopsTpl->assign('AssistantIDArr', $_SESSION['AssistantID'] ?? null);
            }

            //已關閉網站
            $MyClosedWebID = array_values(array_filter(array_map('intval', (array) TadWebTools::MyWebID('0'))));
            if ($MyClosedWebID) {
                $placeholders = implode(',', array_fill(0, count($MyClosedWebID), '?'));
                $types        = str_repeat('i', count($MyClosedWebID));
                $sql          = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web') . "` WHERE `WebID` IN ({$placeholders}) ORDER BY `WebSort`";
                $result       = Utility::query($sql, $types, $MyClosedWebID) or Utility::web_error($sql, __FILE__, __LINE__);

                $i = 0;

                while (false !== ($all = $xoopsDB->fetchArray($result))) {
                    foreach ($all as $k => $v) {
                        $$k = $v;
                    }

                    $closed_webs[$i]['title'] = $WebTitle;
                    $closed_webs[$i]['WebID'] = $WebID;
                    $closed_webs[$i]['name']  = $WebName;
                    $closed_webs[$i]['url']   = XOOPS_URL . "/modules/tad_web/config.php?WebID={$WebID}&op=enable_my_web&" . tad_web_token_query();

                    $i++;
                }
            }

            $closed_webs = isset($closed_webs) ? $closed_webs : '';
            $xoopsTpl->assign('closed_webs', $closed_webs);
        }

        $menu_var = [];
        if (!empty($defaltWebID)) {
            if (!file_exists(XOOPS_ROOT_PATH . "/uploads/tad_web/{$defaltWebID}/menu_var.php")) {
                mk_menu_var_file($defaltWebID);
            }
            require XOOPS_ROOT_PATH . "/uploads/tad_web/{$defaltWebID}/menu_var.php";
        }
        Utility::test($menu_var, 'menu_var', 'dd');
        Utility::test($add_power, 'add_power', 'dd');
        $xoopsTpl->assign('user_kind', $user_kind);
        $xoopsTpl->assign('say_hi', sprintf(_MD_TCW_HI, htmlspecialchars((string) $user_name, ENT_QUOTES, 'UTF-8')));
        $xoopsTpl->assign('back_home', $back_home);
        $xoopsTpl->assign('defaltWebID', $defaltWebID);
        $xoopsTpl->assign('menu_plugins', $menu_var);
        $xoopsTpl->assign('add_power', $add_power);
        $xoopsTpl->assign('add_power_map', tad_web_value_map($add_power));
        $xoopsTpl->assign('defaltWebName', $defaltWebName);
    }
}

//以流水號秀出某筆tad_web_mems資料內容
function tad_web_login($WebID, $config = [])
{
    global $xoopsUser, $xoopsTpl;

    if ($xoopsUser or !empty($_SESSION['LoginMemID']) or !empty($_SESSION['LoginParentID'])) {
        return;
    }
    $_SESSION['login_from'] = XOOPS_URL . "/modules/tad_web/index.php?WebID=$WebID";

    $login_config = TadWebTools::get_web_config('login_config', $WebID);
    $login_config = empty($login_config) ? [] : explode(';', $login_config);
    $about_setup  = get_plugin_setup_values($WebID, 'aboutus');
    $auth_method  = get_sys_openid();
    if ($auth_method) {

        xoops_loadLanguage('county', 'tad_login');
        xoops_loadLanguage('blocks', 'tad_login');

        // require_once XOOPS_ROOT_PATH . "/modules/tad_login/language/{$xoopsConfig['language']}/county.php";

        $i = 0;

        $oidc_array  = array_keys(TadLoginTools::$all_oidc);
        $oidc_array2 = array_keys(TadLoginTools::$all_oidc2);
        // $login_method_arr = explode(';', $login_method);
        foreach ($auth_method as $method) {
            if (!empty($login_config) and !in_array($method, $login_config)) {
                // die(var_export($login_config));
                continue;
            }

            if ('line' === $method) {
                $tlogin[$i]['link'] = TadLoginTools::line_login('return');
            } elseif ('google' === $method) {
                $tlogin[$i]['link'] = TadLoginTools::google_login('return');
            } else {
                $tlogin[$i]['link'] = XOOPS_URL . "/modules/tad_login/index.php?login&op={$method}";
            }

            if ($oidc_array) {
                $tlogin[$i]['img'] = in_array($method, $oidc_array) ? XOOPS_URL . "/modules/tad_login/images/oidc/" . TadLoginTools::$all_oidc[$method]['tail'] . ".png" : XOOPS_URL . "/modules/tad_login/images/{$method}.png";
            }

            if (is_array($oidc_array) && in_array($method, $oidc_array)) {
                $tlogin[$i]['text'] = constant('_' . mb_strtoupper(TadLoginTools::$all_oidc[$method]['tail'])) . ' OIDC ' . _MB_TADLOGIN_LOGIN;
            } elseif (is_array($oidc_array2) && in_array($method, $oidc_array2)) {
                $tlogin[$i]['text'] = isset(TadLoginTools::$all_oidc[$method]['tail']) ? constant('_' . mb_strtoupper(TadLoginTools::$all_oidc[$method]['tail'])) . _MB_TADLOGIN_LOGIN : '';
            } else {
                $tlogin[$i]['text'] = constant('_' . mb_strtoupper($method)) . ' OpenID ' . _MB_TADLOGIN_LOGIN;
            }
            $i++;
        }

        $openid = '1';
        $xoopsTpl->assign('tlogin', $tlogin);
    } else {
        $openid = '0';
    }
    $xoopsTpl->assign('openid', $openid);

    if ('1' == $about_setup['mem_parents']) {
        $ys = get_seme();
        require_once XOOPS_ROOT_PATH . '/modules/tad_web/class/WebCate.php';
        $WebCate = new WebCate($WebID, 'aboutus', 'tad_web_link_mems');
        // $WebCate->set_default_value(sprintf(_MD_TCW_SEME_CATE, $ys[0]));
        $WebCate->set_default_option_text(sprintf(_MD_TCW_SELECT_SEME, $about_setup['class_title']));
        $WebCate->set_col_md(3, 12);
        $WebCate->set_custom_change_js("$.post('" . XOOPS_URL . "/modules/tad_web/plugins/aboutus/get_mems.php', { op: 'get_parents', WebID: '{$WebID}', CateID: $('#loginCateID').val()}, function(data){
            $('#select_mems').html(data);
            $('#select_mems').show();
        });");
        $WebCate->set_var('menu_id', 'loginCateID');
        $cate_menu = $WebCate->cate_menu('', 'page', false, false, false);
        $xoopsTpl->assign('login_cate_menu', $cate_menu);
        $xoopsTpl->assign('mem_parents', $about_setup['mem_parents']);
    }

    $xoopsTpl->assign('student_title', $about_setup['student_title']);
}

//取得多人網頁的內部區塊(在footer.php執行)
function get_tad_web_blocks($WebID = null)
{
    global $xoopsTpl, $Web;

    $block = [];
    if ('no' === _DISPLAY_MODE) {
        // 網站已關閉，只顯示關閉畫面，不產生區塊
    } elseif (tad_web_is_guest()) {
        // 每位訪客看到的內容都相同，共用暫存檔。最多保留 10 分鐘，截止後才公開的作品才會自動出現。
        // 區塊函式不可把目前的網址或標頭放進內容（需要時寫在樣板），否則會顯示給其他訪客
        $web_blocks_file = XOOPS_VAR_PATH . "/tad_web/{$WebID}/web_blocks_guest.json";
        if (is_file($web_blocks_file) && filemtime($web_blocks_file) > time() - 600) {
            $block = json_decode((string) file_get_contents($web_blocks_file), true);
        }
        // 內容含有完整網址，網站有兩個以上的網域時不可混用
        if (XOOPS_URL !== ($block['url'] ?? '')) {
            $block = ['url' => XOOPS_URL] + mk_tad_web_blocks($WebID);
            file_put_contents($web_blocks_file, json_encode($block, 256), LOCK_EX);
        }
    } else {
        // 已登入的人看得到的內容各不相同，依本人的權限產生，不寫入暫存檔。
        // 中間的區塊只有網站首頁會顯示，其他頁面只需要側邊區塊（網站關閉時，所有區塊都放在側邊）
        $only_side = 'home' !== _DISPLAY_MODE && '1' == ($Web['WebEnable'] ?? '');
        $block     = mk_tad_web_blocks($WebID, $only_side);
    }

    Utility::test($block, 'block', 'dd');
    $powers           = [];
    $power_cache_file = XOOPS_VAR_PATH . "/tad_web/{$WebID}/web_power.json";
    if (\file_exists($power_cache_file)) {
        $powers = \json_decode(\file_get_contents($power_cache_file), true);
    }
    $xoopsTpl->assign('powers', $powers);

    Utility::test($powers, 'powers', 'dd');

    for ($i = 1; $i <= 6; $i++) {
        $xoopsTpl->assign("center_block{$i}", $block["block{$i}"] ?? []);
    }
    $xoopsTpl->assign('side_block', $block['side'] ?? []);
}

//依目前使用者的權限產生內部區塊的內容；$only_side 為 true 時只產生側邊區塊
function mk_tad_web_blocks($WebID, $only_side = false)
{
    global $xoopsTpl, $xoopsDB, $Web, $web_all_config;

    $power     = new Power($WebID);
    $myts      = \MyTextSanitizer::getInstance();
    $block     = array_fill_keys(['block1', 'block2', 'block3', 'block4', 'block5', 'block6', 'side'], []);
    $block_tpl = get_all_blocks('tpl');
    $dir       = XOOPS_ROOT_PATH . '/modules/tad_web/plugins/';

    // 區塊會用到各外掛的列表函式：不套用目前網址的頁碼與縣市條件，產生後也還原它們改過的樣板變數，避免影響頁面本身的內容
    $url_vars = array_intersect_key($_GET, ['g2p' => '', 'county' => '']);
    $_GET     = array_diff_key($_GET, $url_vars);
    $tpl_vars = $xoopsTpl->getTemplateVars();

    // 只列出有啟用的區塊
    $web_plugin_enable_arr = $web_all_config['web_plugin_enable_arr'] ?? '';

    $andPlugin   = $web_plugin_enable_arr ? "AND `plugin` IN ('custom','system','share','" . str_replace(',', "','", $web_plugin_enable_arr) . "')" : '';
    $andPosition = $only_side ? "AND `BlockPosition`='side'" : '';

    $block_read_power = $power->get_power('read', 'BlockID');

    //取得區塊位置
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_blocks') . "` WHERE `WebID`=? AND `BlockEnable`=? {$andPlugin} {$andPosition} ORDER BY `BlockPosition`, `BlockSort`";
    $result = Utility::query($sql, 'is', [$WebID, '1']) or Utility::web_error($sql, __FILE__, __LINE__);

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //檢查權限（改到樣板去檢查）誰可以看得見區塊
        $all['who_can_read'] = $block_read_power[$BlockID] ?? '';

        if ('1' != ($Web['WebEnable'] ?? '')) {
            $all['BlockPosition'] = $BlockPosition = 'side';
        }
        $blocks_arr           = $all;
        $config               = json_decode((string) $BlockConfig, true);
        $blocks_arr['config'] = $config;

        if ('xoops' === $plugin) {
            $blocks_arr['tpl'] = '';
        } elseif ('custom' === $plugin or 'share' === $plugin) {
            $content_type = $config['content_type'] ?? '';
            if ('iframe' === $content_type) {
                $blocks_arr['BlockContent'] = "<iframe title=\"{$BlockTitle}\" src=\"{$BlockContent}\" style=\"width: 100%; height: 300px; overflow: auto; border:none;\"></iframe>";
            } elseif ('js' === $content_type) {
                $blocks_arr['BlockContent'] = $BlockContent;
            } else {
                $blocks_arr['BlockContent'] = $myts->displayTarea($BlockContent, 1, 1, 1, 1, 0);
            }
        } else {
            if (file_exists("{$dir}{$plugin}/blocks.php")) {
                require_once "{$dir}{$plugin}/blocks.php";
            }

            $blocks_arr['tpl']          = $block_tpl[$BlockName];
            $blocks_arr['BlockContent'] = call_user_func($BlockName, $WebID, $config);
            $blocks_arr['config']       = $config;
        }
        $block[$BlockPosition][$BlockSort] = $blocks_arr;
    }

    $_GET += $url_vars;
    foreach ($xoopsTpl->getTemplateVars() as $name => $value) {
        if (!array_key_exists($name, $tpl_vars)) {
            $xoopsTpl->clearAssign($name);
        } elseif ($value !== $tpl_vars[$name]) {
            $xoopsTpl->assign($name, $tpl_vars[$name]);
        }
    }

    return $block;
}
