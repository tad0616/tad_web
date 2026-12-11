<?php
use XoopsModules\Tad_web\Tools as TadWebTools;

defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Class to allow <{if $homepage|default:false}>Your code here<{/if}> in templates
 * @author trabis
 */
class Tad_WebCorePreload extends XoopsPreloadItem
{
    public static function eventCoreHeaderStart($args)
    {
        $WebID = \Xmf\Request::getInt('WebID', 0);

        // 只要是 tad_web 底下的頁面且帶有 WebID（GET 或 POST、參數位置不限）就切換佈景
        $script = (string) ($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');
        if ($WebID > 0 && false !== strpos($script, '/modules/tad_web/')) {
            $defalut_theme = (string) TadWebTools::get_web_config('defalut_theme', $WebID, 'db');
            // 未設定或佈景已不存在時改用預設子網站佈景
            if ('' === $defalut_theme || (!is_file(XOOPS_THEME_PATH . "/{$defalut_theme}/theme.tpl") && !is_file(XOOPS_THEME_PATH . "/{$defalut_theme}/theme.html"))) {
                $defalut_theme = 'for_tad_web_theme';
            }
            if (!is_array($GLOBALS['xoopsConfig']['theme_set_allowed'] ?? null)) {
                $GLOBALS['xoopsConfig']['theme_set_allowed'] = (array) ($GLOBALS['xoopsConfig']['theme_set_allowed'] ?? []);
            }
            if (!in_array($defalut_theme, $GLOBALS['xoopsConfig']['theme_set_allowed'], true)) {
                $GLOBALS['xoopsConfig']['theme_set_allowed'][] = $defalut_theme;
            }
            // 其他模組（如 tad_embed、community、actreg、tn_law）的 preload 會在非自己頁面
            // 把 $_POST／$_GET['xoops_theme_select'] 設回 $xoopsConfig['theme_set']，且核心優先讀 POST，
            // 因此同時改寫 theme_set 與 GET／POST／REQUEST，不論各模組 preload 執行先後都會套用子網站佈景
            $GLOBALS['xoopsConfig']['theme_set'] = $defalut_theme;
            $_GET['xoops_theme_select'] = $_POST['xoops_theme_select'] = $_REQUEST['xoops_theme_select'] = $defalut_theme;
        } else {
            $_GET['xoops_theme_select'] = $_REQUEST['xoops_theme_select'] = $GLOBALS['xoopsConfig']['theme_set'];
        }

        // Utility::dd($_REQUEST['xoops_theme_select']);
    }

    // to add PSR-4 autoloader

    /**
     * @param $args
     */
    public static function eventCoreIncludeCommonEnd($args)
    {
        require __DIR__ . '/autoloader.php';
    }
}
