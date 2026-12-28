<?php
/**
 * tad_web 防跨站請求偽造（CSRF）共用函式
 *
 * - 同一個 session 重用一組 XOOPS token，避免每次載入頁面都新增一筆而塞爆 session
 * - 驗證時不清除 token（check(false)），同一頁可多次送出 AJAX、開多個分頁也不會互相影響
 * - 只透過 XoopsSecurity 的公開 API（createToken、check）操作，XOOPS 2.5.x／2.7.x 皆可用
 * - 使用專屬名稱 TAD_WEB_TOKEN，與 XOOPS 其他表單的 XOOPS_TOKEN 分開，避免本模組長效 token 被其他表單接受
 */
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!function_exists('tad_web_token')) {
    define('TAD_WEB_TOKEN_NAME', 'TAD_WEB_TOKEN');

    // token 有效秒數：依 XOOPS 的 session 逾時設定換算，再加倍，確保長時間編輯仍可送出
    function tad_web_token_timeout()
    {
        global $xoopsConfig;
        $minutes = (isset($xoopsConfig['session_expire']) && (int) $xoopsConfig['session_expire'] > 0) ? (int) $xoopsConfig['session_expire'] : 0;
        $seconds = max(3600, $minutes * 60, (int) @ini_get('session.gc_maxlifetime'));

        return $seconds * 2;
    }

    // 取得目前 session 共用的 token；剩餘時間不到一半時才重建
    function tad_web_token()
    {
        if (!isset($GLOBALS['xoopsSecurity']) || !is_object($GLOBALS['xoopsSecurity'])) {
            return '';
        }
        $timeout = tad_web_token_timeout();
        $now     = time();
        $cache   = isset($_SESSION['tad_web_token_cache']) && is_array($_SESSION['tad_web_token_cache']) ? $_SESSION['tad_web_token_cache'] : [];
        if (empty($cache['token']) || empty($cache['expire']) || ($cache['expire'] - $now) < ($timeout / 2)) {
            $token = (string) $GLOBALS['xoopsSecurity']->createToken($timeout, TAD_WEB_TOKEN_NAME);
            // 自記的到期時間略早於實際到期，避免邊界時送出已失效的 token
            $_SESSION['tad_web_token_cache'] = ['token' => $token, 'expire' => $now + $timeout - 60];

            return $token;
        }

        return (string) $cache['token'];
    }

    // 網址查詢參數形式：TAD_WEB_TOKEN_REQUEST=xxxx
    function tad_web_token_query()
    {
        return TAD_WEB_TOKEN_NAME . '_REQUEST=' . rawurlencode(tad_web_token());
    }

    // 表單隱藏欄位
    function tad_web_token_html()
    {
        return '<input type="hidden" name="' . TAD_WEB_TOKEN_NAME . '_REQUEST" value="' . htmlspecialchars(tad_web_token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    // 驗證 token（不清除，允許同頁多次送出）
    function tad_web_token_valid()
    {
        if (!isset($GLOBALS['xoopsSecurity']) || !is_object($GLOBALS['xoopsSecurity'])) {
            return false;
        }

        return (bool) $GLOBALS['xoopsSecurity']->check(false, false, TAD_WEB_TOKEN_NAME);
    }

    // 一般頁面：$op 屬於寫入動作時驗證 token，失敗導回
    function tad_web_chk_token_ops($op, array $write_ops, $back = '')
    {
        if (!in_array((string) $op, $write_ops, true)) {
            return true;
        }
        if (tad_web_token_valid()) {
            return true;
        }
        if ('' === $back) {
            $back = isset($GLOBALS['WebID']) && !empty($GLOBALS['WebID']) ? XOOPS_URL . '/modules/tad_web/index.php?WebID=' . (int) $GLOBALS['WebID'] : XOOPS_URL . '/modules/tad_web/index.php';
        }
        $msg = defined('_MD_TCW_TOKEN_ERROR') ? _MD_TCW_TOKEN_ERROR : 'Token Error';
        redirect_header($back, 3, $msg);
        exit;
    }

    // AJAX 端點：驗證失敗回 403 並結束
    function tad_web_chk_ajax_token()
    {
        if (tad_web_token_valid()) {
            return true;
        }
        http_response_code(403);
        echo defined('_MD_TCW_TOKEN_ERROR') ? _MD_TCW_TOKEN_ERROR : 'Token Error';
        exit;
    }

    // 刪除確認視窗：tadtools 版本支援時改以 POST 送出（舊版沒有 method 屬性則維持 GET，仍會帶 token）
    function tad_web_sweet_alert()
    {
        $SweetAlert = new \XoopsModules\Tadtools\SweetAlert();
        if (property_exists($SweetAlert, 'method')) {
            $SweetAlert->method = 'post';
        }

        return $SweetAlert;
    }

    // 載入前端 token 與自動補欄位的腳本（同源 POST 表單與 jQuery AJAX）
    function tad_web_add_token_js()
    {
        global $xoTheme;
        static $added = false;
        if ($added) {
            return;
        }
        $added = true;
        $inline = 'window.tadWebToken=' . json_encode(tad_web_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
        // 以檔案修改時間當版本參數，避免瀏覽器沿用快取中的舊版腳本
        $js_file = dirname(__DIR__) . '/js/tad_web_token.js';
        $js_url  = XOOPS_URL . '/modules/tad_web/js/tad_web_token.js?v=' . (is_file($js_file) ? filemtime($js_file) : 0);
        if (is_object($xoTheme)) {
            $xoTheme->addScript('', [], $inline);
            $xoTheme->addScript($js_url);
        } else {
            echo "<script>{$inline}</script><script src=\"" . htmlspecialchars($js_url, ENT_QUOTES, 'UTF-8') . '"></script>';
        }
    }
}
