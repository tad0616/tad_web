<?php
namespace XoopsModules\Tad_web;

use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Power;

/*
$WebCate = new WebCate($WebID, "news","tad_web_news");
//設定「CateID」欄位預設值
$CateID    = (!isset($DBV['CateID'])) ? "" : $DBV['CateID'];
//表單
$cate_menu = $WebCate->cate_menu($CateID);
$xoopsTpl->assign('cate_menu', $cate_menu);
//儲存
$CateID = $WebCate->save_tad_web_cate($CateID, $newCateName);
//取得單一分類資料
$cate = $WebCate->get_tad_web_cate($CateID);
$xoopsTpl->assign('cate', $cate);
<ol class="breadcrumb">
<li><a href="news.php?WebID=<{$WebID|default:''}>"><{$smarty.const._MD_TCW_NEWS}></a> <span class="divider">/</span></li>
<{if isset($cate.CateID)}><li><a href="news.php?WebID=<{$WebID|default:''}>&CateID=<{$cate.CateID}>"><{$cate.CateName}></a> <span class="divider">/</span></li><{/if}>
<li><{$NewsInfo|default:''}></li>
</ol>
//取得tad_web_cate所有資料陣列
$WebCate = new WebCate($WebID, "news","tad_web_news");
$WebCate->set_WebID($WebID);
$cate = $WebCate->get_tad_web_cate_arr();
<{if isset($news.cate.CateID)}>
<span class="badge badge-success bg-success"><a href="news.php?WebID=<{$news.WebID}>&CateID=<{$news.cate.CateID}>" style="color: #FFFFFF;"><{$news.cate.CateName}></a></span>
<{/if}>
 */
class WebCate
{
    public $WebID = 0;
    public $ColName;
    public $ColSN               = 0;
    public $table               = 0;
    public $demo_txt            = '';
    public $default_value       = '';
    public $default_option_text = '';
    public $button_value        = '';
    public $label               = '';
    public $label_col_md        = '2';
    public $menu_col_md         = '4';
    public $custom_change_js;
    public $menu_name = 'CateID';
    public $menu_id   = 'CateID';
    public $Power;

    public function __construct($WebID = '0', $ColName = '', $table = '')
    {
        $this->Power = new Power($WebID);
        if (!empty($WebID)) {
            $this->set_WebID($WebID);
        }
        if (!empty($ColName)) {
            $this->set_ColName($ColName);
        }
        if (!empty($table)) {
            $this->set_table($table);
        }
    }
    public function set_WebID($WebID = '')
    {
        $WebID       = (int) $WebID;
        $this->WebID = $WebID;
    }
    public function set_ColName($ColName = '')
    {
        $this->ColName = $ColName;
    }
    public function set_table($table = '')
    {
        $this->table = $table;
    }
    public function set_demo_txt($demo_txt = '')
    {
        $this->demo_txt = $demo_txt;
    }
    public function set_default_value($default_value = '')
    {
        $this->default_value = $default_value;
    }
    public function set_default_option_text($default_option_text = '')
    {
        $this->default_option_text = $default_option_text;
    }
    public function set_label($label = '')
    {
        $this->label = $label;
    }
    public function set_button_value($button_value = '')
    {
        $this->button_value = $button_value;
    }
    public function set_col_md($label_md, $menu_md)
    {
        $this->label_col_md = $label_md;
        $this->menu_col_md  = $menu_md;
    }
    public function set_custom_change_js($change_js)
    {
        $this->custom_change_js = $change_js;
    }
    public function set_var($var = '', $val = '')
    {
        if ($var !== '' && property_exists($this, $var)) {
            $this->$var = $val;
        }
    }
    //隱藏表單
    public function hidden_cate_menu($CateID = '', $show_label = true)
    {
        $cate                = $this->get_tad_web_cate($CateID);
        $default_option_text = empty($this->default_option_text) ? _MD_TCW_SELECT_CATE : $this->default_option_text;
        $show_label_txt      = empty($this->label) ? $default_option_text : $this->label;
        $label               = $show_label ? "<label class=\"col-sm-{$this->label_col_md} col-form-label text-sm-right text-sm-end control-label\">
            {$show_label_txt}
            </label>" : '';
        $menu_col_md = 12 - $this->label_col_md;
        $menu        = "
        <div class=\"row\" style=\"margin-bottom: 10px;\">
            $label
            <div id='cate_menu' class=\"col-sm-{$menu_col_md}\">
                <p class='form-control-static text-info'>" . htmlspecialchars((string) ($cate['CateName'] ?? ''), ENT_QUOTES, 'UTF-8') . "</p>
                <input type='hidden' name='CateID' value='{$CateID}'>
            </div>
        </div>
        ";
        return $menu;
    }

    //分類選單 $mode = "form" ,"menu","page"
    public function cate_menu($defCateID = '', $mode = 'form', $newCate = true, $change_page = false, $show_label = true, $show_tools = false, $show_select = true, $required = false, $default_opt = true)
    {
        global $xoopsDB;
        // if (empty($this->WebID)) {
        //     return;
        // }
        $option = '';
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID` =? AND `ColName`=? AND `CateEnable`=? ORDER BY `CateSort`';
        $result = Utility::query($sql, 'iss', [$this->WebID, 'aboutus', '1']) or Utility::web_error($sql, __FILE__, __LINE__);

        while (false !== ($data = $xoopsDB->fetchArray($result))) {
            foreach ($data as $k => $v) {
                $$k = $v;
            }
            $selected = ($defCateID == $CateID or $defCateID == '') ? 'selected' : '';
            $option .= "<option value='" . (int) $CateID . "' $selected>" . htmlspecialchars((string) $CateName, ENT_QUOTES, 'UTF-8') . '</option>';
        }

        // 避免「關於我們」的下拉選單重複
        if ($this->ColName != 'aboutus') {
            $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID` =? AND `ColName`=? AND `CateEnable`=\'1\' ORDER BY `CateSort`';
            $result = Utility::query($sql, 'is', [$this->WebID, $this->ColName]) or Utility::web_error($sql, __FILE__, __LINE__);

            while (false !== ($data = $xoopsDB->fetchArray($result))) {
                foreach ($data as $k => $v) {
                    $$k = $v;
                }
                $selected = ($defCateID == $CateID) ? 'selected' : '';
                $option .= "<option value='" . (int) $CateID . "' $selected>" . htmlspecialchars((string) $CateName, ENT_QUOTES, 'UTF-8') . '</option>';
            }
        }

        $button_value        = empty($this->button_value) ? _MD_TCW_CATE_TOOLS : $this->button_value;
        $tools               = $show_tools ? "<div class=\"col-sm-2\"><a href='cate.php?WebID={$this->WebID}&ColName={$this->ColName}&table={$this->table}' class='btn btn-warning' >$button_value</a></div>" : '';
        $default_option_text = empty($this->default_option_text) ? _MD_TCW_SELECT_CATE : $this->default_option_text;
        $validate            = $required ? 'validate[required]' : '';

        $def_opt = $default_opt ? "<option value=''>$default_option_text</option>" : '';

        $menu = "<select name='{$this->menu_name}' id='{$this->menu_id}' title='Select cate' class='{$validate} form-control form-select' >
        {$def_opt}
        {$option}
        </select>";

        if ('menu' === $mode) {
            return $menu;
        }

        if ($option and $show_select) {
            $cate_menu = "
            <div id='cate_menu' class=\"col-sm-{$this->menu_col_md}\">
                $menu
            </div>
            ";
        } elseif ($show_select) {
            $cate_menu = '';
        } else {
            return;
        }
        $demo_txt = '';
        if (!empty($this->demo_txt)) {
            $demo_txt = ", {$this->demo_txt}";
        }
        $new_cate = empty($this->label) ? _MD_TCW_NEW_CATE : sprintf(_MD_TCW_NEW_SOMETHING, $this->label);
        if ($newCate) {
            if (empty($option)) {
                $hide   = '';
                $botton = '';
            } else {
                $hide   = "style='display:none;'";
                $botton = "
                <div class=\"col-sm-3\" id=\"newCate\">
                    <button type='button' class='btn btn-info' id=\"add_cate\">{$new_cate}</button>
                </div>
                <div class=\"col-sm-3\" id=\"showMenu\" style='display:none;'>
                    <button type='button' class='btn btn-success' id=\"show_menu\">" . _MD_TCW_TO_MENU . '</button>
                </div>';
            }
            $new_input = "
            <div class=\"col-sm-5\" id=\"newCateName\" $hide>
                <input type='text' name='newCateName' placeholder='{$new_cate} {$demo_txt}' class='validate[required] form-control' value='{$this->default_value}'>
            </div>
            $botton";
        } else {
            $new_input = '';
        }
        $label_title    = ($show_select) ? $default_option_text : _MD_TCW_NEW_CATE;
        $show_label_txt = empty($this->label) ? $label_title : $this->label;
        $label          = $show_label ? "<label class=\"col-sm-{$this->label_col_md} col-form-label text-sm-right text-sm-end control-label\">
          {$show_label_txt}
          </label>" : '';
        $row = ('form' === $mode) ? 'form-group row mb-3' : 'row';

        $op = Request::getString('op');

        $change_page_js  = $change_page ? "location.href='{$_SERVER['PHP_SELF']}?WebID={$this->WebID}&op={$op}&CateID=' + $('#CateID').val();" : '';
        $newCate_js      = ('form' === $mode) ? "if(\$('#CateID').val()==''){\$('#newCate').show(); }else{ \$('#newCate').hide();}" : '';
        $hide_newCate_js = empty($defCateID) ? '' : "\$('#newCate').hide();";
        $menu            = "
        <script>
        $(function() {
            {$hide_newCate_js}
            $('#{$this->menu_id}').on('change', function(){
                {$change_page_js}
                {$newCate_js}
                {$this->custom_change_js}
            });
            $('#add_cate').click(function(){
                $('#cate_menu').hide();
                $('#newCate').hide();
                $('#newCateName').show();
                $('#showMenu').show();
            });
            $('#show_menu').click(function(){
                $('#cate_menu').show();
                $('#newCate').show();
                $('#newCateName').hide();
                $('#showMenu').hide();
            });
        });
        </script>
        <div class=\"{$row}\" style=\"margin-bottom: 10px;\">
            $label
            $cate_menu
            $new_input
            $tools
        </div>
        ";
        return $menu;
    }

    //新增資料到tad_web_cate中
    public function save_tad_web_cate($CateID = '', $newCateName = '')
    {
        global $xoopsDB;
        if (!empty($newCateName)) {
            $CateSort = $this->tad_web_cate_max_sort();
            $sql      = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_cate') . '` ( `WebID`, `CateName`, `ColName`, `ColSN`, `CateSort`, `CateEnable`, `CateCounter` ) VALUES ( ?, ?, ?, ?, ?, ?, 0 )';
            Utility::query($sql, 'issiis', [$this->WebID, $newCateName, $this->ColName, $this->ColSN, $CateSort, '1']) or Utility::web_error($sql, __FILE__, __LINE__);
            //取得最後新增資料的流水編號
            $CateID = $xoopsDB->getInsertId();
        }
        return $CateID;
    }
    //自動取得tad_web_cate的最新排序
    public function tad_web_cate_max_sort()
    {
        global $xoopsDB;
        $sql    = 'SELECT MAX(`CateSort`) FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID`=? AND `ColName`=? AND `ColSN`=?';
        $result = Utility::query($sql, 'isi', [$this->WebID, $this->ColName, $this->ColSN]) or Utility::web_error($sql, __FILE__, __LINE__);

        list($sort) = $xoopsDB->fetchRow($result);
        return ++$sort;
    }

    //自動取得 tad_web_cate 的最新排序編號
    public function tad_web_cate_max_id()
    {
        global $xoopsDB;
        $sql        = 'SELECT MAX(`CateSort`) FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID`=? AND `ColName`=? AND `ColSN`=?';
        $result     = Utility::query($sql, 'isi', [$this->WebID, $this->ColName, $this->ColSN]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($sort) = $xoopsDB->fetchRow($result);

        $sql          = 'SELECT `CateID` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID`=? AND `ColName`=? AND `ColSN`=? AND `CateSort`=?';
        $result       = Utility::query($sql, 'isii', [$this->WebID, $this->ColName, $this->ColSN, $sort]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($CateID) = $xoopsDB->fetchRow($result);

        return $CateID;
    }

    //檢查分類是否屬於目前網站（未指定網站時僅限模組管理員）
    public function is_my_cate($CateID = '')
    {
        global $xoopsDB;
        $CateID = (int) $CateID;
        if (empty($CateID)) {
            return false;
        }
        if (empty($this->WebID)) {
            return !empty($_SESSION['tad_web_adm']);
        }
        $sql    = 'SELECT `CateID` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `CateID` = ? AND `WebID` = ?';
        $result = Utility::query($sql, 'ii', [$CateID, (int) $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        return (bool) $xoopsDB->fetchRow($result);
    }

    //檢查表單送來的分類：須屬於目前網站；小幫手一律使用自己負責的分類
    public function valid_cate_id($CateID = 0, $plugin = '')
    {
        $CateID = (int) $CateID;
        if ('discuss' !== $plugin && !\is_my_web_id($this->WebID) && isset($_SESSION['isAssistant'][$plugin])) {
            return (int) $_SESSION['isAssistant'][$plugin];
        }
        if (empty($CateID) || $this->is_my_cate($CateID)) {
            return $CateID;
        }
        redirect_header("index.php?WebID={$this->WebID}", 3, _MD_TCW_NOT_OWNER);
    }

    //更新tad_web_cate某一筆資料
    public function update_tad_web_cate($CateID = '', $newCateName = '', $CateEnable = null)
    {
        global $xoopsDB;
        if (!$this->is_my_cate($CateID)) {
            return $CateID;
        }
        $update = [];
        if ($newCateName != '') {

            $CateName = $xoopsDB->escape($newCateName);
            $update[] = "`CateName` = '{$CateName}'";
        }

        if (!is_null($CateEnable)) {
            $CateEnable = (int) $CateEnable;
            $update[]   = "`CateEnable` = '{$CateEnable}'";
        }

        $set_update = implode(', ', $update);

        if ($set_update) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_cate') . '` SET ' . $set_update . ' WHERE `CateID`=?';
            Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
        return $CateID;
    }
    //取得tad_web_cate資料陣列
    public function get_tad_web_cate($CateID = '')
    {
        global $xoopsDB;
        if (empty($CateID)) {
            return;
        }
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `CateID` = ?';
        $result = Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $data   = $xoopsDB->fetchArray($result);
        return $data;
    }

    //取得tad_web_cate所有資料陣列
    public function get_tad_web_cate_arr($counter = true, $onlyEnable = true, $plugin = '')
    {
        global $xoopsDB;
        require_once XOOPS_ROOT_PATH . '/modules/tad_web/function.php';
        $counter = $counter ? $this->tad_web_cate_data_counter() : '';
        Utility::test($counter, 'counter', 'dd');
        $arr = [];

        $andCateEnable = $onlyEnable ? "AND `CateEnable`='1'" : '';
        $cates_power   = $this->Power->get_power('read', 'CateID');

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `WebID` =? AND `ColName`=? ' . $andCateEnable . ' ORDER BY `CateSort`';
        $result = Utility::query($sql, 'is', [$this->WebID, 'aboutus']) or Utility::web_error($sql, __FILE__, __LINE__);

        while (false !== ($data = $xoopsDB->fetchArray($result))) {
            $CateID          = $data['CateID'];
            $data['counter'] = isset($counter[$CateID]) ? $counter[$CateID] : 0;
            $arr[$CateID]    = $data;
            // $arr[$CateID]['power'] = $this->Power->get_power('read', 'CateID', $CateID, $plugin);
            $arr[$CateID]['power'] = isset($cates_power[$CateID]) ? $cates_power[$CateID] : '';
        }

        // 避免「關於我們」的下拉選單重複
        if ($this->ColName != 'aboutus') {
            $where  = ['1=1'];
            $types  = '';
            $params = [];
            if (!empty($this->WebID)) {
                $where[]  = '`WebID` = ?';
                $types   .= 'i';
                $params[] = (int) $this->WebID;
            }
            if (!empty($this->ColName)) {
                $where[]  = '`ColName` = ?';
                $types   .= 's';
                $params[] = $this->ColName;
            }
            if ($onlyEnable) {
                $where[] = "`CateEnable`='1'";
            }

            $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE ' . implode(' AND ', $where) . ' ORDER BY `CateSort`';
            $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

            while (false !== ($data = $xoopsDB->fetchArray($result))) {
                $CateID          = $data['CateID'];
                $data['counter'] = isset($counter[$CateID]) ? $counter[$CateID] : 0;
                $arr[$CateID]    = $data;
                // $arr[$CateID]['assistant'] = get_assistant($this->WebID, $CateID, $this->ColName);
                // $arr[$CateID]['power'] = $this->Power->get_power('read', 'CateID', $CateID);

                $arr[$CateID]['power'] = isset($cates_power[$CateID]) ? $cates_power[$CateID] : '';
            }
        }
        // Utility::dd($arr);
        return $arr;
    }
    public static function is_valid_table($table)
    {
        static $allowed = [
            'tad_web',
            'tad_web_aboutus',
            'tad_web_account',
            'tad_web_action',
            'tad_web_calendar',
            'tad_web_discuss',
            'tad_web_files',
            'tad_web_homework',
            'tad_web_link',
            'tad_web_link_mems',
            'tad_web_mems',
            'tad_web_news',
            'tad_web_page',
            'tad_web_schedule',
            'tad_web_video',
            'tad_web_works',
        ];
        return is_string($table) && in_array($table, $allowed, true);
    }

    private function resolve_table()
    {
        $table = empty($this->table) ? "tad_web_{$this->ColName}" : $this->table;
        if (!self::is_valid_table($table)) {
            return '';
        }
        return $table;
    }

    //搬移tad_web_cate某筆資料資料
    public function move_tad_web_cate($CateID = '', $move2CateID = 0)
    {
        global $xoopsDB;
        if (empty($CateID) || !$this->is_my_cate($CateID)) {
            return;
        }
        // 目標分類也必須屬於同一個網站
        if (!empty($move2CateID) && !$this->is_my_cate($move2CateID)) {
            return;
        }
        $table = $this->resolve_table();
        if ($table === '') {
            return;
        }
        $sql = 'UPDATE `' . $xoopsDB->prefix($table) . '` SET `CateID` = ? WHERE `CateID` = ?';
        Utility::query($sql, 'ii', [$move2CateID, $CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    //刪除tad_web_cate某筆資料資料
    public function delete_tad_web_cate($CateID = '', $move2CateID = 0)
    {
        global $xoopsDB;
        if (empty($CateID) || !$this->is_my_cate($CateID)) {
            return;
        }
        if (!empty($move2CateID)) {
            $this->move_tad_web_cate($CateID, $move2CateID);
        } else {
            $this->delete_tad_web_cate_data($CateID);
        }
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_assistant_post') . '` WHERE `CateID` = ?';
        Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_cate_assistant') . '` WHERE `CateID` = ?';
        Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `CateID` = ?';
        Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);

    }

    //刪除tad_web_cate某筆資料資料
    public function delete_tad_web_cate_data($CateID = '')
    {
        global $xoopsDB;
        if (empty($CateID) || !$this->is_my_cate($CateID)) {
            return;
        }
        // 各外掛資料表的主鍵；只刪除屬於此分類的資料，不可呼叫 delete_all() 清空整個外掛
        // aboutus 的班級由 delete_class() 自行處理學生連結，此處不刪學生資料
        $pk_cols = [
            'account'  => 'AccountID',
            'action'   => 'ActionID',
            'calendar' => 'CalendarID',
            'discuss'  => 'DiscussID',
            'files'    => 'fsn',
            'homework' => 'HomeworkID',
            'link'     => 'LinkID',
            'news'     => 'NewsID',
            'page'     => 'PageID',
            'schedule' => 'ScheduleID',
            'video'    => 'VideoID',
            'works'    => 'WorksID',
        ];

        $sql    = 'SELECT `WebID`, `ColName` FROM `' . $xoopsDB->prefix('tad_web_cate') . '` WHERE `CateID` = ?';
        $result = Utility::query($sql, 'i', [$CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $cate   = $xoopsDB->fetchRow($result);
        if (!$cate) {
            return;
        }
        list($WebID, $ColName) = $cate;
        if (!isset($pk_cols[$ColName])) {
            return;
        }
        $pk          = $pk_cols[$ColName];
        $plugin_name = "tad_web_{$ColName}";
        if (!class_exists($plugin_name)) {
            require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/{$ColName}/class.php";
        }
        $plugin = new $plugin_name($WebID);

        // 討論區只取主題，回覆由 delete() 一併刪除
        $and_re = ('discuss' === $ColName) ? ' AND `ReDiscussID` = 0' : '';
        $sql    = "SELECT `{$pk}` FROM `" . $xoopsDB->prefix("tad_web_{$ColName}") . "` WHERE `CateID` = ? AND `WebID` = ?{$and_re}";
        $result = Utility::query($sql, 'ii', [(int) $CateID, (int) $WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $ids    = [];
        while (list($id) = $xoopsDB->fetchRow($result)) {
            $ids[] = $id;
        }
        foreach ($ids as $id) {
            $plugin->delete($id);
        }
    }

    //取得各分類下的檔案數
    public function tad_web_cate_data_counter()
    {
        global $xoopsDB;
        $table = $this->resolve_table();
        if ($table === '') {
            return [];
        }
        $counter = [];
        $sql     = 'SELECT COUNT(*), `CateID` FROM `' . $xoopsDB->prefix($table) . '` WHERE `WebID` = ? GROUP BY `CateID`';
        Utility::test($sql, 'counter_sql', 'die');
        $result = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($count, $CateID) = $xoopsDB->fetchRow($result)) {
            $counter[$CateID] = $count;
        }
        return $counter;
    }
    //改變分類啟用狀態
    public function enable_tad_web_cate($CateID = '', $enable = '1')
    {
        global $xoopsDB;
        if (empty($CateID) || !$this->is_my_cate($CateID)) {
            return;
        }
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_cate') . '` SET `CateEnable`=? WHERE `CateID` = ?';
        Utility::query($sql, 'si', [$enable, $CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}
