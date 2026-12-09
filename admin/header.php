<?php
/**
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright    XOOPS Project (https://xoops.org)
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package
 * @since        2.5.0
 * @author
 * @version      $Id $
 **/

require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once XOOPS_ROOT_PATH . '/modules/tad_web/preloads/autoloader.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';

xoops_loadLanguage('main', $xoopsModule->getVar('dirname'));

if (!isset($xoopsTpl) || !is_object($xoopsTpl)) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
    $xoopsTpl = new \XoopsTpl();
}

xoops_cp_header();

// 防 CSRF：提供樣板使用的 token，並載入自動補 token 的腳本
require_once dirname(__DIR__) . '/include/token.php';
$xoopsTpl->assign('tad_web_token_query', tad_web_token_query());
tad_web_add_token_js();

// Define Stylesheet and JScript
$xoTheme->addStylesheet('modules/tadtools/css/iconize.css');
$bootstrap = $_SESSION['bootstrap'] ?? '5';
$xoTheme->addStylesheet(XOOPS_URL . "/modules/tadtools/css/xoops_adm{$bootstrap}.css");
$mod_dirname = $xoopsModule->getVar('dirname');
$mod_css_v   = file_exists(XOOPS_ROOT_PATH . "/modules/{$mod_dirname}/css/module.css") ? filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dirname}/css/module.css") : time();
$adm_css_v   = file_exists(XOOPS_ROOT_PATH . "/modules/{$mod_dirname}/css/admin.css") ? filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dirname}/css/admin.css") : time();
$xoTheme->addStylesheet("modules/{$mod_dirname}/css/module.css?v={$mod_css_v}");
$xoTheme->addStylesheet("modules/{$mod_dirname}/css/admin.css?v={$adm_css_v}");
