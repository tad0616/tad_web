<?php

use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Update;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_web\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_update_tad_web($module, $old_version)
{
    global $xoopsDB, $xoopsUser;
    require_once XOOPS_ROOT_PATH . '/modules/tad_web/function.php';
    defined('_EZCLASS') || define('_EZCLASS', 'https://class.tn.edu.tw');
    defined('_IS_EZCLASS') || define('_IS_EZCLASS', XOOPS_URL == _EZCLASS);

    // 資料表仍有零日期預設值時，strict 模式下任何 ALTER 都會失敗，更新期間先放寬本連線的 sql_mode
    $old_sql_mode = Update::relax_sql_mode();
    $update_start = microtime(true);

    Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web");
    Utility::mk_dir(XOOPS_VAR_PATH . "/tad_web/my_webs_data");
    if (!_IS_EZCLASS) {
        // 清除「我的網站」快取（舊版管理員檢視他站時會寫入錯誤的清單）
        foreach ((array) glob(XOOPS_VAR_PATH . '/tad_web/my_webs_data/*.json') as $my_webs_data_file) {
            is_file($my_webs_data_file) && unlink($my_webs_data_file);
        }
        // 清除各網站區塊內容快取（舊版快取可能含未跳脫的內容標題，以及限定觀看的內容）
        foreach ((array) glob(XOOPS_VAR_PATH . '/tad_web/*/web_blocks*.json') as $web_blocks_file) {
            is_file($web_blocks_file) && unlink($web_blocks_file);
        }
    }
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_web');
    //重新產生外掛設定
    get_dir_plugins('force');
    //重新產生區塊設定
    get_dir_blocks('force');

    if (!_IS_EZCLASS) {
        // 移除menu選單
        Update::drop_menu_plugin();
        //修改討論區相關欄位
        Update::chk_tad_web_discuss();

        //整理 tad_web_files_center
        Update::chk_tad_web_files_center();

        //刪除錯誤的重複欄位及樣板檔
        Update::chk_tad_web_block();

        //修改分類名稱欄位名稱
        Update::chk_tad_web_cate();

        //建立相關資料表
        Update::chk_tad_web_tables();

        //建立與更新區塊資料表
        Update::chk_tad_web_blocks();

        //更新 tad_web 資料表
        Update::chk_tad_web();

        //更新 tad_web_power 資料表
        Update::chk_tad_web_power();

        //更新小幫手相關資料表
        Update::chk_tad_web_assistant();
    }

    Update::chk_sql_update();

    if (!_IS_EZCLASS) {
        Update::modify_share_block();
        Update::go_update_var();
        Update::add_log('update');
    }

    Update::chk_plugin_update();
    Update::fiexd_block();
    Update::del_dir_plugins_json();
    if (!_IS_EZCLASS) {
        Update::fix_sql_tables();
        // 轉為 utf8mb4、日期欄位改為可為 NULL（須在 fix_sql_tables() 之後、add_query_indexes() 之前）
        // 共用整體時間預算（20 秒），避免超過 nginx 預設 60 秒逾時
        $budget = max(5, 20 - (microtime(true) - $update_start));
        $remain = Update::convert_tables($budget);
        if ($remain > 0) {
            if (is_object($module) && method_exists($module, 'setErrors')) {
                $remain_msg = defined('_MI_TCW_CONVERT_TABLES_REMAIN') ? _MI_TCW_CONVERT_TABLES_REMAIN : '%d table(s) not converted yet, please update the module again.';
                $module->setErrors(sprintf($remain_msg, $remain));
            }
        } else {
            Update::add_query_indexes();
            Update::add_parent_reset_cols();
            $hash_budget = 20 - (microtime(true) - $update_start);
            if ($hash_budget > 1) {
                Update::hash_parent_passwords(min(10, $hash_budget));
            }
        }
    }
    Update::restore_sql_mode($old_sql_mode);

    return true;
}
