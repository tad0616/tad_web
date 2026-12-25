<?php
use Xmf\Request;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Power;
use XoopsModules\Tad_web\Tags;
use XoopsModules\Tad_web\Tools as TadWebTools;
use XoopsModules\Tad_web\WebCate;

class tad_web_works
{
    public $WebID = 0;
    public $WebCate;
    public $setup;
    public $tags;
    public $Power;

    public function __construct($WebID)
    {
        $this->WebID   = $WebID;
        $this->WebCate = new WebCate($WebID, 'works', 'tad_web_works');
        $this->Power   = new Power($WebID);
        $this->setup   = get_plugin_setup_values($WebID, 'works');
        $this->tags    = new Tags($WebID);
    }

    //作品分享
    public function list_all($CateID = '', $limit = null, $mode = 'assign', $tag = '', $kind = '', $order = '', $pic = false)
    {
        global $xoopsDB, $xoopsTpl, $MyWebs, $isMyWeb, $plugin_menu_var;

        $power = $this->Power->check_power("read", "CateID", $CateID, 'works');
        if (!$power) {
            redirect_header("works.php?WebID={$this->WebID}", 3, _MD_TCW_NOW_READ_POWER);
        }

        $andWebID = (empty($this->WebID)) ? '' : "and a.WebID='{$this->WebID}'" . tad_web_readable_sql($this->WebID, 'WorksID', 'a');

        $andCateID = '';
        if ('assign' === $mode) {
            //取得tad_web_cate所有資料陣列
            if (!empty($plugin_menu_var)) {
                $this->WebCate->set_button_value($plugin_menu_var['works']['short'] . _MD_TCW_CATE_TOOLS);
                $this->WebCate->set_default_option_text(sprintf(_MD_TCW_SELECT_PLUGIN_CATE, $plugin_menu_var['works']['short']));
                $this->WebCate->set_col_md(0, 6);
                $cate_menu = $this->WebCate->cate_menu($CateID, 'page', false, true, false, false);
                $xoopsTpl->assign('cate_menu', $cate_menu);
            }
            if (!empty($CateID) and is_numeric($CateID)) {
                //取得單一分類資料
                $cate = $this->WebCate->get_tad_web_cate($CateID);
                if ($CateID and '1' != ($cate['CateEnable'] ?? '')) {
                    return;
                }
                $xoopsTpl->assign('cate', $cate);
                $andCateID = "and a.`CateID`='$CateID'";
                $xoopsTpl->assign('WorksDefCateID', $CateID);
            }
        }

        $now  = date('Y-m-d H:i:s');
        $time = time();
        //列出學生可上傳的
        if ('list_mem_need_upload' === $kind) {
            $andWorksKind = "and a.WorksKind !='' and a.WorksDate >= '{$now}'";
        } elseif ('list_mem_upload' === $kind) {
            $andWorksKind = "and a.WorksKind !='' and a.WorksDate < '{$now}'";
        } else {
            $andWorksKind = $isMyWeb ? '' : "and ((a.WorksKind ='mem_after_end' and a.WorksDate < '$now') or a.WorksKind!='mem_after_end')";
        }

        if ('' == $order) {
            $order = 'order by a.WorksDate desc';
        }

        if (_IS_EZCLASS and !empty($_GET['county'])) {
            //https://class.tn.edu.tw/modules/tad_web/index.php?county=臺南市&city=永康區&SchoolName=XX國小

            $county        = $xoopsDB->escape(Request::getString('county'));
            $city          = $xoopsDB->escape(Request::getString('city'));
            $SchoolName    = $xoopsDB->escape(Request::getString('SchoolName'));
            $andCounty     = !empty($county) ? "and c.county='{$county}'" : '';
            $andCity       = !empty($city) ? "and c.city='{$city}'" : '';
            $andSchoolName = !empty($SchoolName) ? "and c.SchoolName='{$SchoolName}'" : '';

            $sql = 'select a.* from ' . $xoopsDB->prefix('tad_web_works') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            left join ' . $xoopsDB->prefix('apply') . ' as c on b.WebOwnerUid=c.uid
            left join ' . $xoopsDB->prefix('tad_web_cate') . " as d on a.CateID=d.CateID
            where b.`WebEnable`='1' and (d.CateEnable='1' or a.CateID='0') $andCounty $andCity $andSchoolName $order";
        } elseif (!empty($tag)) {
            $escapedTag = $xoopsDB->escape($tag);
            $sql = 'select distinct a.* from ' . $xoopsDB->prefix('tad_web_works') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            join ' . $xoopsDB->prefix('tad_web_tags') . " as c on c.col_name='WorksID' and c.col_sn=a.WorksID
            left join " . $xoopsDB->prefix('tad_web_cate') . " as d on a.CateID=d.CateID
            where b.`WebEnable`='1' and (d.CateEnable='1' or a.CateID='0') and c.`tag_name`='{$escapedTag}' $andWebID $andCateID
            order by a.WorksID desc";
        } else {
            if (empty($this->WebID)) {
                return;
            }

            $sql = 'select a.* from ' . $xoopsDB->prefix('tad_web_works') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            left join ' . $xoopsDB->prefix('tad_web_cate') . " as c on a.CateID=c.CateID
            where b.`WebEnable`='1' and (c.CateEnable='1' or a.CateID='0') $andWebID $andCateID $andWorksKind $order";
        }

        // die($sql);
        $to_limit = empty($limit) ? 20 : $limit;

        //getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
        $PageBar = Utility::getPageBar($sql, $to_limit, 10);
        $bar     = $PageBar['bar'];
        $sql     = $PageBar['sql'];
        $total   = $PageBar['total'];

        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $main_data = [];

        $i = 0;
        $WorksID = '';

        $Webs = getAllWebInfo();

        $cate = $this->WebCate->get_tad_web_cate_arr(null, null, 'works');

        $WorksID = '';
        while (false !== ($all = $xoopsDB->fetchArray($result))) {
            //以下會產生這些變數： $WorksID , $WorkName , $WorksDesc , $WorksDate , $WorksPlace , $uid , $WebID , $WorksCount
            foreach ($all as $k => $v) {
                $$k = $v;
            }

            //以資料所屬的網站檢查權限（標籤頁、RSS 等沒有指定網站時會列出各網站的資料）
            if (!tad_web_can_read($WebID, 'WorksID', $WorksID, $CateID, 'works')) {
                continue;
            }

            $main_data[$i]            = $all;
            $main_data[$i]['id']      = $WorksID;
            $main_data[$i]['id_name'] = 'WorksID';
            $main_data[$i]['title']   = $WorkName;
            // $main_data[$i]['isAssistant'] = is_assistant($this->WebID, 'works', $CateID, 'WorksID', $WorksID);
            $main_data[$i]['isCanEdit'] = isCanEdit($this->WebID, 'works', $CateID, 'WorksID', $WorksID);
            if (_IS_EZCLASS) {
                $main_data[$i]['WorksCount'] = redis_do($this->WebID, 'get', 'works', "WorksCount:$WorksID");
            }

            $this->WebCate->set_WebID($WebID);

            if (false !== $pic) {
                if (empty($pic)) {
                    $pic = 12;
                }

                $main_data[$i]['pics'] = TadWebTools::files($WebID, 'works')->item('WorksID', $WorksID)->render(limit: (int) $pic, description: true, fit: 'cover', itemStyle: 'margin:6px;');
            } else {
                $main_data[$i]['pics'] = '';
            }

            $main_data[$i]['cate']     = isset($cate[$CateID]) ? $cate[$CateID] : '';
            $main_data[$i]['WebTitle'] = "<a href='index.php?WebID={$WebID}'>" . htmlspecialchars((string) $Webs[$WebID], ENT_QUOTES, 'UTF-8') . '</a>';
            // $main_data[$i]['isMyWeb']  = in_array($WebID, $MyWebs) ? 1 : 0;
            $main_data[$i]['isMyWeb']   = $isMyWeb;
            $main_data[$i]['WorksDate'] = $WorksDate;
            if (strtotime((string) $WorksDate) > $time and 'mem_after_end' === $WorksKind) {
                $main_data[$i]['hide'] = sprintf(_MD_TCW_WORKS_DISPLAY_DATE, $WorksDate);
            } else {
                $main_data[$i]['hide'] = false;
            }
            $i++;
        }

        $SweetAlert = tad_web_sweet_alert();
        $SweetAlert->render('delete_works_func', "works.php?op=delete&WebID={$this->WebID}&" . tad_web_token_query() . "&WorksID=", 'WorksID');

        if ('return' === $mode) {
            $data['main_data'] = $main_data;
            $data['total']     = $total;
            $data['isCanEdit'] = isCanEdit($this->WebID, 'works', $CateID, 'WorksID', $WorksID);
            return $data;
        } else {
            $xoopsTpl->assign('works_data', $main_data);
            $xoopsTpl->assign('bar', $bar);
            $xoopsTpl->assign('works', get_db_plugin($this->WebID, 'works'));
            $xoopsTpl->assign('isCanEdit', isCanEdit($this->WebID, 'works', $CateID, 'WorksID', $WorksID));
            return $total;
        }
    }

    //以流水號秀出某筆tad_web_works資料內容
    public function show_one($WorksID = '')
    {
        global $xoopsDB, $xoopsTpl, $isMyWeb;

        if (empty($WorksID)) {
            redirect_header("{$_SERVER['PHP_SELF']}?WebID={$this->WebID}", 3, _MD_TCW_DATA_NOT_EXIST);
        }

        $WorksID = (int) $WorksID;

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WorksID`=?';
        $result = Utility::query($sql, 'i', [$WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $all = $xoopsDB->fetchArray($result);

        tad_web_chk_owner($all, 'WorksID', $WorksID, $this->WebID);

        //以下會產生這些變數： $WorksID , $WorkName , $WorkDesc , $WorksDate , $uid , $WebID , $WorksCount
        foreach ($all as $k => $v) {
            $$k = $v;
            $xoopsTpl->assign($k, $v);
        }

        $power = $this->Power->check_power("read", "CateID", $CateID, 'works');
        if (!$power) {
            redirect_header("works.php?WebID={$this->WebID}", 3, _MD_TCW_NOW_READ_POWER);
        }
        if (_IS_EZCLASS) {
            $WorksCount = $data['WorksCount'] = $this->add_counter($WorksID);
        } else {
            $this->add_counter($WorksID);
        }

        $deadline             = strtotime((string) $WorksDate);
        $time                 = time();
        $show_score_form      = ($isMyWeb and '' != $WorksKind) ? true : false;
        $is_mem_upload        = (isset($_SESSION['LoginWebID']) and $_SESSION['LoginWebID'] == $WebID and !empty($_SESSION['LoginWebID']) and !empty($_SESSION['LoginMemID']) and '' != $WorksKind) ? true : false;
        $show_mem_upload_form = ($is_mem_upload and $deadline >= $time) ? true : false;

        if (!tad_web_works_is_open($WebID, $WorksKind, $WorksDate)) {
            redirect_header("{$_SERVER['PHP_SELF']}?WebID=$WebID", 3, sprintf(_MD_TCW_WORKS_DISPLAY_DATE, $WorksDate));
        }

        $xoopsTpl->assign('pics', TadWebTools::files($this->WebID, 'works')->item('WorksID', $WorksID)->render(description: true, fit: 'cover', itemStyle: 'margin:6px;', only: tad_web_works_files($all)));

        $uid_name = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 0);
        }

        $assistant   = is_assistant($this->WebID, 'works', $CateID, 'WorksID', $WorksID);
        $isAssistant = !empty($assistant) ? true : false;
        $uid_name    = $isAssistant ? "{$uid_name} <a href='#' title='由" . htmlspecialchars((string) $assistant['MemName'], ENT_QUOTES, 'UTF-8') . "代理發布'><i class='fa fa-male'></i></a>" : $uid_name;
        $xoopsTpl->assign('isAssistant', $isAssistant);
        $xoopsTpl->assign('isCanEdit', isCanEdit($this->WebID, 'works', $CateID, 'WorksID', $WorksID));

        if (strtotime((string) $WorksDate) > $time and 'mem_after_end' === $WorksKind) {
            $hide = sprintf(_MD_TCW_WORKS_DISPLAY_DATE, $WorksDate);
        } else {
            $hide = false;
        }
        $xoopsTpl->assign('hide', $hide);
        $WorksDate = str_replace(' 00:00:00', '', (string) $WorksDate);

        $xoopsTpl->assign('WorksDate', $WorksDate);
        $xoopsTpl->assign('WorkDesc', nl2br(htmlspecialchars((string) $WorkDesc, ENT_QUOTES, 'UTF-8')));
        $xoopsTpl->assign('uid_name', $uid_name);
        $xoopsTpl->assign('WorksInfo', sprintf(_MD_TCW_INFO, $uid_name, $WorksDate, $WorksCount));

        $xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) ($WorkName), ENT_QUOTES, 'UTF-8'));
        $xoopsTpl->assign('fb_description', htmlspecialchars((string) (xoops_substr(strip_tags($WorkDesc), 0, 300)), ENT_QUOTES, 'UTF-8', false));

        //取得單一分類資料
        $cate = $this->WebCate->get_tad_web_cate($CateID);
        if ($CateID and '1' != ($cate['CateEnable'] ?? '')) {
            return;
        }
        $xoopsTpl->assign('cate', $cate);

        $SweetAlert = tad_web_sweet_alert();
        $SweetAlert->render('delete_works_func', "works.php?op=delete&WebID={$this->WebID}&" . tad_web_token_query() . "&WorksID=", 'WorksID');

        $xoopsTpl->assign('show_mem_upload_form', $show_mem_upload_form);
        if ($show_mem_upload_form) {
            $item = TadWebTools::files($this->WebID)->item('WorksID', $WorksID);
            $xoopsTpl->assign('upform', $item->form(edit: 'none'));
            $mem_upload_content = $this->get_mem_upload_content($WorksID, $_SESSION['LoginMemID']);
            // 所有人的作品放在一起，只列出自己上傳的檔案供修改與刪除
            $mem_upload_content['list_del_file'] = $item->editList(names: false, hint: false, only: $this->files_sn_arr($mem_upload_content['all_files_sn'] ?? ''));
            $xoopsTpl->assign('mem_upload_content', $mem_upload_content);
        }
        $xoopsTpl->assign('show_score_form', $show_score_form);

        $xoopsTpl->assign('tags', $this->tags->list_tags('WorksID', $WorksID, 'works'));
    }

    //tad_web_works編輯表單
    public function edit_form($WorksID = '')
    {
        global $xoTheme, $xoopsUser, $xoopsTpl, $plugin_menu_var;
        $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');
        if (isset($_SESSION['isAssistant']['works'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['works']);
        } else {
            chk_self_web($this->WebID);
        }

        get_quota($this->WebID);

        //抓取預設值
        if (!empty($WorksID)) {
            //表單列出的附件可以直接刪除，要先確認有編輯這筆資料的權限
            chk_edit_data('tad_web_works', 'WorksID', $WorksID, $this->WebID, 'works');
            $DBV = $this->get_one_data($WorksID);
        } else {
            $DBV = [];
        }

        //預設值設定

        //設定「WorksID」欄位預設值
        $WorksID = (!isset($DBV['WorksID'])) ? $WorksID : $DBV['WorksID'];
        $xoopsTpl->assign('WorksID', $WorksID);

        //設定「WorkName」欄位預設值
        $WorkName = (!isset($DBV['WorkName'])) ? '' : $DBV['WorkName'];
        $xoopsTpl->assign('WorkName', $WorkName);

        //設定「WorkDesc」欄位預設值
        $WorkDesc = (!isset($DBV['WorkDesc'])) ? '' : $DBV['WorkDesc'];
        $xoopsTpl->assign('WorkDesc', $WorkDesc);

        //設定「WorksDate」欄位預設值
        $WorksDate = (!isset($DBV['WorksDate'])) ? date('Y-m-d H:i:00') : $DBV['WorksDate'];
        $xoopsTpl->assign('WorksDate', $WorksDate);

        //設定「uid」欄位預設值
        $user_uid = ($xoopsUser) ? $xoopsUser->uid() : '';
        $uid      = (!isset($DBV['uid'])) ? $user_uid : $DBV['uid'];

        //設定「WebID」欄位預設值
        $WebID = (!isset($DBV['WebID'])) ? $this->WebID : $DBV['WebID'];
        $xoopsTpl->assign('WebID', $WebID);

        //設定「WorksCount」欄位預設值
        $WorksCount = (!isset($DBV['WorksCount'])) ? '' : $DBV['WorksCount'];
        $xoopsTpl->assign('WorksCount', $WorksCount);

        //設定「WorksKind」欄位預設值
        $WorksKind = (!isset($DBV['WorksKind'])) ? '' : $DBV['WorksKind'];
        $xoopsTpl->assign('WorksKind', $WorksKind);

        //設定「WorksEnable」欄位預設值
        $WorksEnable = (!isset($DBV['WorksEnable'])) ? '1' : $DBV['WorksEnable'];
        $xoopsTpl->assign('WorksEnable', $WorksEnable);

        //設定「CateID」欄位預設值
        $DefCateID = isset($_SESSION['isAssistant']['works']) ? $_SESSION['isAssistant']['works'] : '';
        $CateID    = (!isset($DBV['CateID'])) ? $DefCateID : $DBV['CateID'];
        $this->WebCate->set_button_value($plugin_menu_var['works']['short'] . _MD_TCW_CATE_TOOLS);
        $this->WebCate->set_default_option_text(sprintf(_MD_TCW_SELECT_PLUGIN_CATE, $plugin_menu_var['works']['short']));
        $cate_menu = isset($_SESSION['isAssistant']['works']) ? $this->WebCate->hidden_cate_menu($CateID) : $this->WebCate->cate_menu($CateID);
        $xoopsTpl->assign('cate_menu_form', $cate_menu);

        $op = (empty($WorksID)) ? 'insert' : 'update';

        $FormValidator = new FormValidator('#myForm', true);
        $FormValidator->render();

        $xoopsTpl->assign('next_op', $op);

        // 作品與相關附檔放在一起，既有檔案只列在一定會顯示的「相關附檔」
        $item = TadWebTools::files($this->WebID)->item('WorksID', $WorksID);
        $xoopsTpl->assign('upform', $item->form(edit: 'none'));
        // 截止前，發布作品的小幫手看不到其他學生交的檔案
        $only = tad_web_works_files($DBV);
        $xoopsTpl->assign('attachments', null === $only ? $item->form('attachments') : $item->form('attachments', edit: 'none') . $item->editList(field: 'attachments', only: $only));

        $tags_form = $this->tags->tags_menu('WorksID', $WorksID);
        $xoopsTpl->assign('tags_form', $tags_form);
    }

    //新增資料到tad_web_works中
    public function insert()
    {
        global $xoopsDB, $xoopsUser, $WebOwnerUid;
        if (isset($_SESSION['isAssistant']['works'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['works']);
        } else {
            chk_self_web($this->WebID);
        }

        if (isset($_SESSION['isAssistant']['works'])) {
            $uid = $WebOwnerUid;
        } else {
            $uid = ($xoopsUser) ? $xoopsUser->uid() : '';
        }

        $WorkName    = (string) ($_POST['WorkName'] ?? '');
        $WorkDesc    = (string) ($_POST['WorkDesc'] ?? '');
        $WorksKind   = (string) ($_POST['WorksKind'] ?? '');
        $WorksDate   = tad_web_date_or_null($_POST['WorksDate'] ?? '', true);
        $newCateName = (string) ($_POST['newCateName'] ?? '');
        $tag_name    = (string) ($_POST['tag_name'] ?? '');
        $CateID      = $this->WebCate->valid_cate_id((int) ($_POST['CateID'] ?? 0), 'works');
        $WebID       = (int) $this->WebID;
        $WorksEnable = (int) ($_POST['WorksEnable'] ?? 0);
        if ($newCateName != '') {
            $CateID = $this->WebCate->save_tad_web_cate($CateID, $newCateName);
        }

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_works') . '`
        (`CateID`, `WorkName`, `WorkDesc`, `WorksDate`, `uid`, `WebID`, `WorksCount`, `WorksKind`, `WorksEnable`)
        VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?)';
        Utility::query($sql, 'isssiiss', [$CateID, $WorkName, $WorkDesc, $WorksDate, $uid, $WebID, $WorksKind, $WorksEnable]) or Utility::web_error($sql, __FILE__, __LINE__);

        //取得最後新增資料的流水編號
        $WorksID = $xoopsDB->getInsertId();
        save_assistant_post($WebID, 'works', $CateID, 'WorksID', $WorksID);

        $this->save_works_files($WorksID);

        check_quota($this->WebID);
        //儲存標籤
        $this->tags->save_tags('WorksID', $WorksID, $tag_name, $_POST['tags'] ?? []);
        return $WorksID;
    }

    //更新tad_web_works某一筆資料
    public function update($WorksID = '')
    {
        global $xoopsDB;
        if (isset($_SESSION['isAssistant']['works'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['works']);
        } else {
            chk_self_web($this->WebID);
        }
        chk_edit_data('tad_web_works', 'WorksID', $WorksID, $this->WebID, 'works');

        $WorkName    = (string) ($_POST['WorkName'] ?? '');
        $WorkDesc    = (string) ($_POST['WorkDesc'] ?? '');
        $WorksKind   = (string) ($_POST['WorksKind'] ?? '');
        $WorksDate   = tad_web_date_or_null($_POST['WorksDate'] ?? '', true);
        $newCateName = (string) ($_POST['newCateName'] ?? '');
        $tag_name    = (string) ($_POST['tag_name'] ?? '');
        $CateID      = $this->WebCate->valid_cate_id((int) ($_POST['CateID'] ?? 0), 'works');
        $WorksEnable = (int) ($_POST['WorksEnable'] ?? 0);
        if ($newCateName != '') {
            $CateID = $this->WebCate->save_tad_web_cate($CateID, $newCateName);
        }

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_works') . '` SET `CateID` = ?, `WorkName` = ?, `WorkDesc` = ?, `WorksDate` = ?, `WorksKind` = ?, `WorksEnable` = ? WHERE `WorksID` = ? AND `WebID` = ?';
        Utility::query($sql, 'isssssii', [$CateID, $WorkName, $WorkDesc, $WorksDate, $WorksKind, $WorksEnable, $WorksID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $this->save_works_files($WorksID);

        check_quota($this->WebID);
        //儲存標籤
        $this->tags->save_tags('WorksID', $WorksID, $tag_name, $_POST['tags'] ?? []);
        return $WorksID;
    }

    //儲存表單的兩個上傳欄位（作品、相關附檔）
    private function save_works_files($WorksID)
    {
        $item   = TadWebTools::files($this->WebID)->item('WorksID', $WorksID);
        $errors = [];
        foreach (['upfile' => 1280, 'attachments' => 1920] as $field => $width) {
            TadWebTools::$file_error = '';
            TadWebTools::save_files($item, $field, maxWidth: $width);
            $errors[] = TadWebTools::$file_error;
        }
        TadWebTools::$file_error = implode('<br>', array_filter($errors));
    }

    //將資料表中以逗號分隔的檔案編號轉成陣列
    private function files_sn_arr($all_files_sn)
    {
        return array_filter(array_map('intval', explode(',', (string) $all_files_sn)));
    }

    //交作業
    public function mem_upload($WorksID = '')
    {
        global $xoopsDB;

        // 僅限登入此網站的學生，且作品須屬於此網站
        if (empty($_SESSION['LoginMemID']) || !isset($_SESSION['LoginWebID']) || (int) $_SESSION['LoginWebID'] !== (int) $this->WebID) {
            redirect_header("index.php?WebID={$this->WebID}", 3, _MD_TCW_NOT_OWNER);
        }
        $sql    = 'SELECT `WorksKind`, `WorksDate` FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WorksID`=? AND `WebID`=?';
        $result = Utility::query($sql, 'ii', [(int) $WorksID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $work   = $xoopsDB->fetchArray($result);
        if (!$work) {
            redirect_header("index.php?WebID={$this->WebID}", 3, _MD_TCW_NOT_OWNER);
        }
        // 只接受開放學生上傳、且還沒截止的作品
        if ('' === (string) $work['WorksKind'] || strtotime((string) $work['WorksDate']) < time()) {
            redirect_header("works.php?WebID={$this->WebID}&WorksID=" . (int) $WorksID, 5, _MD_TCW_WORKS_UPLOAD_CLOSED);
        }

        $WorkDesc = (string) ($_POST['WorkDesc'] ?? '');

        //讀出原有分數、評語及先前上傳的檔案
        $sql    = 'SELECT `WorkScore`, `WorkJudgment`, `all_files_sn` FROM `' . $xoopsDB->prefix('tad_web_works_content') . '` WHERE `WorksID` =? AND `MemID` =? AND `WebID` =?';
        $result = Utility::query($sql, 'iii', [$WorksID, $_SESSION['LoginMemID'] ?? null, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $old    = $xoopsDB->fetchRow($result);
        list($WorkScore, $WorkJudgment, $all_files_sn) = $old ?: [0, '', ''];

        //所有人的作品放在一起，所以不用 saveForm()，只處理自己先前上傳的檔案與這次的新檔案
        $item = TadWebTools::files($this->WebID)->item('WorksID', $WorksID);
        $mine = $item->files(only: $this->files_sn_arr($all_files_sn));
        foreach (array_intersect_key(Request::getArray('upfile_save_description'), $mine) as $files_sn => $desc) {
            is_string($desc) && $item->files->update($files_sn, ['description' => $desc]);
        }
        $errors = [];
        foreach (TadFiles::uploadedFiles('upfile') as $file) {
            //檔案編號存在 255 個字元的欄位，快放不下時不再接受新檔案
            if (strlen(implode(',', array_keys($mine))) > 240) {
                $errors[] = sprintf(_MD_TCW_WORKS_FILES_LIMIT, count($mine));
                break;
            }
            try {
                $record = $item->store($file, maxWidth: 800, description: "{$_SESSION['LoginMemName']}-{$WorkDesc}");
                $mine[$record->id] = $record;
            } catch (TadFilesException $e) {
                $errors[] = TadFiles::escape($e->getMessage());
            }
        }
        TadWebTools::$file_error = implode('<br>', $errors);

        //什麼都沒有交時不留下繳交紀錄
        if (!$old && !$mine && '' === trim($WorkDesc)) {
            return $WorksID;
        }

        $all_files_arr = implode(',', array_keys($mine));
        $UploadDate    = date('Y-m-d H:i:s');

        $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_web_works_content') . '` (`WorksID`, `MemID`, `MemName`, `WebID`, `WorkDesc`, `UploadDate`, `WorkScore`, `WorkJudgment`, `all_files_sn`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'iisisssss', [$WorksID, $_SESSION['LoginMemID'] ?? null, $_SESSION['LoginMemName'] ?? null, $this->WebID, $WorkDesc, $UploadDate, (int) $WorkScore, (String) $WorkJudgment, $all_files_arr]) or Utility::web_error($sql, __FILE__, __LINE__);

        check_quota($this->WebID);
        return $WorksID;
    }

    //刪除tad_web_works某筆資料資料
    public function delete($WorksID = '')
    {
        global $xoopsDB;
        if (isset($_SESSION['isAssistant']['works'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['works']);
        } else {
            chk_self_web($this->WebID);
        }
        chk_edit_data('tad_web_works', 'WorksID', $WorksID, $this->WebID, 'works');

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WorksID`=? AND `WebID`=?';
        Utility::query($sql, 'ii', [$WorksID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_works_content') . '` WHERE `WorksID`=? AND `WebID`=?';
        Utility::query($sql, 'ii', [$WorksID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        TadWebTools::files($this->WebID)->item('WorksID', $WorksID)->deleteAll(true);
        delete_assistant_post($this->WebID, 'works', 'WorksID', $WorksID);
        check_quota($this->WebID);
        //刪除標籤
        $this->tags->delete_tags('WorksID', $WorksID);
    }

    //刪除所有資料
    public function delete_all()
    {
        global $xoopsDB;
        $allCateID = [];
        $sql       = 'SELECT `WorksID`,`CateID` FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WebID` =?';
        $result    = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($WorksID, $CateID) = $xoopsDB->fetchRow($result)) {
            $this->delete($WorksID);
            $allCateID[$CateID] = $CateID;
        }
        foreach ($allCateID as $CateID) {
            $this->WebCate->delete_tad_web_cate($CateID);
        }
        check_quota($this->WebID);
    }

    //取得資料總數
    public function get_total()
    {
        global $xoopsDB;
        $sql         = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WebID`=?';
        $result      = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($count) = $xoopsDB->fetchRow($result);
        return $count;
    }

    //新增tad_web_works計數器
    public function add_counter($WorksID = '')
    {
        global $xoopsDB;

        if (_IS_EZCLASS) {
            $WorksCount = redis_do($this->WebID, 'get', 'works', "WorksCount:$WorksID");
            if (empty($WorksCount)) {
                $sql    = 'SELECT `WorksCount` FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WorksID` =?';
                $result = Utility::query($sql, 'i', [$WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);

                list($WorksCount) = $xoopsDB->fetchRow($result);
                redis_do($this->WebID, 'set', 'works', "WorksCount:$WorksID", $WorksCount);
            }
            return redis_do($this->WebID, 'incr', 'works', "WorksCount:$WorksID");
        } else {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_works') . '` SET `WorksCount`=`WorksCount`+1 WHERE `WorksID` =?';
            Utility::query($sql, 'i', [$WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    //以流水號取得某筆tad_web_works資料
    public function get_one_data($WorksID = '')
    {
        global $xoopsDB;
        if (empty($WorksID)) {
            return;
        }

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WorksID`=?';
        $result = Utility::query($sql, 'i', [$WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $data = $xoopsDB->fetchArray($result);

        if (_IS_EZCLASS) {
            $data['WorksCount'] = redis_do($this->WebID, 'get', 'works', "WorksCount:$WorksID");
        }
        return $data;
    }

    //取得某人上傳資料
    public function get_mem_upload_content($WorksID = '', $MemID = '')
    {
        global $xoopsDB;
        if (empty($WorksID)) {
            return;
        }

        $andMemID = empty($MemID) ? '' : "AND `MemID`='$MemID'";

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_works_content') . '` WHERE `WebID`=? AND `WorksID`=? ' . $andMemID;
        $result = Utility::query($sql, 'ii', [$this->WebID, $WorksID]) or Utility::web_error($sql, __FILE__, __LINE__);

        if (empty($MemID)) {
            $i    = 0;
            $data = [];
            $item = TadWebTools::files($this->WebID, 'works')->item('WorksID', $WorksID);
            while (false !== ($all = $xoopsDB->fetchArray($result))) {
                $all['list_del_file'] = $item->render(description: true, fit: 'cover', itemStyle: 'margin:6px;', only: $this->files_sn_arr($all['all_files_sn']));
                $data[$i]             = $all;
                $i++;
            }
        } else {
            $data = $xoopsDB->fetchArray($result);
            if (!is_array($data)) {
                return [];
            }
        }

        return $data;
    }

    public function score_form($WorksID = '')
    {
        global $xoopsDB, $xoopsTpl, $isMyWeb;
        chk_self_web($this->WebID);
        chk_edit_data('tad_web_works', 'WorksID', $WorksID, $this->WebID, 'works');
        $work = $this->get_one_data($WorksID);
        foreach ($work as $k => $v) {
            $$k = $v;
            $xoopsTpl->assign($k, $v);
        }
        $deadline        = strtotime((string) $WorksDate);
        $time            = time();
        $show_score_form = ($isMyWeb and '' != $WorksKind) ? true : false;
        $uid_name        = \XoopsUser::getUnameFromId($uid, 1);

        if (strtotime((string) $WorksDate) > $time and 'mem_after_end' === $WorksKind) {
            $hide = sprintf(_MD_TCW_WORKS_DISPLAY_DATE, $WorksDate);
        } else {
            $hide = false;
        }
        $xoopsTpl->assign('hide', $hide);
        $WorksDate = str_replace(' 00:00:00', '', (string) $WorksDate);

        $xoopsTpl->assign('WorksDate', $WorksDate);
        $xoopsTpl->assign('WorkDesc', nl2br(htmlspecialchars((string) $WorkDesc, ENT_QUOTES, 'UTF-8')));
        $xoopsTpl->assign('uid_name', $uid_name);

        $xoopsTpl->assign('WorksInfo', sprintf(_MD_TCW_INFO, $uid_name, $WorksDate, $WorksCount));
        $xoopsTpl->assign('show_score_form', $show_score_form);
        // $xoopsTpl->assign('work', $work);
        if ($show_score_form) {
            $all_upload_content = $this->get_mem_upload_content($WorksID);
            $xoopsTpl->assign('all_upload_content', $all_upload_content);
        }
    }

    public function save_score($WorksID = '', $WorkScoreArr = [], $WorkJudgmentArr = [])
    {
        global $xoopsDB;
        chk_self_web($this->WebID);
        chk_edit_data('tad_web_works', 'WorksID', $WorksID, $this->WebID, 'works');

        foreach ($WorkScoreArr as $MemID => $WorkScore) {
            $WorkJudgment = $WorkJudgmentArr[$MemID];
            $sql          = 'UPDATE `' . $xoopsDB->prefix('tad_web_works_content') . '` SET `WorkScore` = ?, `WorkJudgment` = ? WHERE `WorksID` = ? AND `MemID` = ? AND `WebID` = ?';
            Utility::query($sql, 'ssiii', [$WorkScore, $WorkJudgment, $WorksID, $MemID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    //匯出資料
    public function export_data($start_date, $end_date, $CateID = '')
    {
        global $xoopsDB;
        $andCateID = empty($CateID) ? '' : "AND `CateID`='$CateID'";
        $andStart  = empty($start_date) ? '' : "AND `WorksDate` >= '{$start_date}'";
        $andEnd    = empty($end_date) ? '' : "AND `WorksDate` <= '{$end_date}'";

        $sql    = 'SELECT `WorksID`, `WorkName`, `WorksDate`, `CateID` FROM `' . $xoopsDB->prefix('tad_web_works') . '` WHERE `WebID`=? ' . $andStart . ' ' . $andEnd . ' ' . $andCateID . ' ORDER BY `WorksDate`';
        $result = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $i         = 0;
        $main_data = [];
        while (list($ID, $title, $date, $CateID) = $xoopsDB->fetchRow($result)) {
            $main_data[$i]['ID']     = $ID;
            $main_data[$i]['CateID'] = $CateID;
            $main_data[$i]['title']  = $title;
            $main_data[$i]['date']   = $date;

            $i++;
        }

        return $main_data;
    }
}
