<?php
use Xmf\Request;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\JqueryPrintPreview;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\ContentFilter;
use XoopsModules\Tad_web\Power;
use XoopsModules\Tad_web\Tags;
use XoopsModules\Tad_web\Tools as TadWebTools;
use XoopsModules\Tad_web\WebCate;

class tad_web_page
{
    public $WebID = 0;
    public $WebCate;
    public $setup;
    public $tags;
    public $Power;

    public function __construct($WebID)
    {
        $this->WebID = $WebID;
        //die('$WebID=' . $WebID);
        $this->WebCate = new WebCate($WebID, 'page', 'tad_web_page');
        $this->Power   = new Power($WebID);
        $this->tags    = new Tags($WebID);
        $this->setup   = get_plugin_setup_values($WebID, 'page');
    }

    //所有文章
    public function list_all($CateID = '', $limit = null, $mode = 'assign', $tag = '', $show_count = '')
    {
        global $xoopsDB, $xoopsTpl, $MyWebs, $isMyWeb;

        $power = $this->Power->check_power("read", "CateID", $CateID, 'page');
        if (!$power) {
            // 「文章列表」區塊指定的分類不開放時不顯示內容；若轉址，區塊所在的頁面會打不開
            if ('return' === $mode) {
                return;
            }
            redirect_header("page.php?WebID={$this->WebID}", 3, _MD_TCW_NOW_READ_POWER);
        }

        $andWebID = (empty($this->WebID)) ? '' : "and a.WebID='{$this->WebID}'" . tad_web_readable_sql($this->WebID, 'PageID', 'a');

        //取得tad_web_cate所有資料陣列
        $cate_arr = $this->WebCate->get_tad_web_cate_arr(null, null, 'page');

        $xoopsTpl->assign('cate_arr', $cate_arr);
        $andCateID = '';
        if (!empty($CateID) and is_numeric($CateID)) {
            //取得單一分類資料
            $cate = $this->WebCate->get_tad_web_cate($CateID);
            if ($CateID and '1' != ($cate['CateEnable'] ?? '')) {
                return;
            }
            $xoopsTpl->assign('cate', $cate);
            $andCateID = "and a.`CateID`='$CateID'";
            $xoopsTpl->assign('PageDefCateID', $CateID);
            $this->setup['list_pages_title'] = 1;
        }

        if (_IS_EZCLASS and !empty($_GET['county'])) {
            //https://class.tn.edu.tw/modules/tad_web/index.php?county=臺南市&city=永康區&SchoolName=XX國小

            $county        = $xoopsDB->escape(Request::getString('county'));
            $city          = $xoopsDB->escape(Request::getString('city'));
            $SchoolName    = $xoopsDB->escape(Request::getString('SchoolName'));
            $andCounty     = !empty($county) ? "and c.county='{$county}'" : '';
            $andCity       = !empty($city) ? "and c.city='{$city}'" : '';
            $andSchoolName = !empty($SchoolName) ? "and c.SchoolName='{$SchoolName}'" : '';

            $sql = 'select a.* from ' . $xoopsDB->prefix('tad_web_page') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            left join ' . $xoopsDB->prefix('apply') . ' as c on b.WebOwnerUid=c.uid
            left join ' . $xoopsDB->prefix('tad_web_cate') . " as d on a.CateID=d.CateID
            where b.`WebEnable`='1' and (d.CateEnable='1' or a.CateID='0') $andCounty $andCity $andSchoolName
            order by a.PageSort";
        } elseif (!empty($tag)) {
            $escapedTag = $xoopsDB->escape($tag);
            $sql = 'select distinct a.* from ' . $xoopsDB->prefix('tad_web_page') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            join ' . $xoopsDB->prefix('tad_web_tags') . " as c on c.col_name='PageID' and c.col_sn=a.PageID
            left join " . $xoopsDB->prefix('tad_web_cate') . " as d on a.CateID=d.CateID
            where b.`WebEnable`='1' and (d.CateEnable='1' or a.CateID='0') and c.`tag_name`='{$escapedTag}' $andWebID $andCateID
            order by a.PageID desc";
        } else {
            if (empty($this->WebID)) {
                return;
            }

            $sql = 'select a.* from ' . $xoopsDB->prefix('tad_web_page') . ' as a
            left join ' . $xoopsDB->prefix('tad_web') . ' as b on a.WebID=b.WebID
            left join ' . $xoopsDB->prefix('tad_web_cate') . " as c on a.CateID=c.CateID
            where b.`WebEnable`='1' and (c.CateEnable='1' or a.CateID='0') $andWebID $andCateID
            order by a.PageSort";
        }
        $to_limit = empty($limit) ? '200' : $limit;

        //getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
        $PageBar = Utility::getPageBar($sql, $to_limit, 10);
        $bar     = $PageBar['bar'];
        $sql     = $PageBar['sql'];
        $total   = $PageBar['total'];

        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $total  = $xoopsDB->getRowsNum($result);

        $main_data = $cate_data = $cate_size = [];

        $i = 0;
        $PageID = '';

        $Webs = getAllWebInfo();

        while (false !== ($all = $xoopsDB->fetchArray($result))) {
            //以下會產生這些變數： $PageID , $PageTitle , $PageContent , $PageDate , $PageSort , $uid , $WebID , $PageCount, $PageCSS
            foreach ($all as $k => $v) {
                $$k = $v;
            }

            //以資料所屬的網站檢查權限（標籤頁、RSS 等沒有指定網站時會列出各網站的資料）
            if (!tad_web_can_read($WebID, 'PageID', $PageID, $CateID, 'page')) {
                continue;
            }

            if (!empty($CateID) and !empty($cate_arr)) {
                if (!isset($cate_arr[$CateID]) || '1' != $cate_arr[$CateID]['CateEnable']) {
                    continue;
                }
            }

            $main_data[$i]            = $all;
            $main_data[$i]['id']      = $PageID;
            $main_data[$i]['id_name'] = 'PageID';
            $main_data[$i]['title']   = $PageTitle;
            // $main_data[$i]['isAssistant'] = is_assistant($this->WebID, 'page', $CateID, 'PageID', $PageID);
            $main_data[$i]['isCanEdit'] = isCanEdit($this->WebID, 'page', $CateID, 'PageID', $PageID);
            if (_IS_EZCLASS) {
                $main_data[$i]['PageCount'] = redis_do($this->WebID, 'get', 'page', "PageCount:$PageID");
            }

            $main_data[$i]['show_count'] = $show_count;
            $this->WebCate->set_WebID($WebID);

            $main_data[$i]['cate']     = isset($cate_arr[$CateID]) ? $cate_arr[$CateID] : '';
            $main_data[$i]['WebTitle'] = "<a href='index.php?WebID={$WebID}'>" . htmlspecialchars((string) $Webs[$WebID], ENT_QUOTES, 'UTF-8') . '</a>';
            // $main_data[$i]['isMyWeb']  = in_array($WebID, $MyWebs) ? 1 : 0;
            $main_data[$i]['isMyWeb'] = $isMyWeb;

            $cate_data[$CateID][] = $all;
            $cate_size[$CateID]   = $this->get_total($CateID);
            $i++;
        }
        // if (1 == $debug) {
        //     die(var_dump($cate_size));
        // }

        $SweetAlert = tad_web_sweet_alert();
        $SweetAlert->render('delete_page_func', "page.php?op=delete&WebID={$this->WebID}&" . tad_web_token_query() . "&PageID=", 'PageID');

        if ('return' === $mode) {
            $data['cate_arr']         = $cate_arr;
            $data['cate_data']        = $cate_data;
            $data['main_data']        = $main_data;
            $data['cate_size']        = $cate_size;
            $data['total']            = $total;
            $data['list_pages_title'] = $this->setup['list_pages_title'];
            $data['isCanEdit']        = isCanEdit($this->WebID, 'page', $CateID, 'PageID', $PageID);

            return $data;
        }
        $xoopsTpl->assign('cate_data', $cate_data);
        $xoopsTpl->assign('page_data', $main_data);
        $xoopsTpl->assign('cate_size', $cate_size);
        $xoopsTpl->assign('page', get_db_plugin($this->WebID, 'page'));
        $xoopsTpl->assign('list_pages_title', $this->setup['list_pages_title']);
        $xoopsTpl->assign('isCanEdit', isCanEdit($this->WebID, 'page', $CateID, 'PageID', $PageID));

        return $total;
    }

    //以流水號秀出某筆tad_web_page資料內容
    public function show_one($PageID = '', $mode = 'assign')
    {
        global $xoopsDB, $xoopsTpl, $isMyWeb;
        if (empty($PageID)) {
            return;
        }

        $PageID = (int) $PageID;

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `PageID` = ?';
        $result = Utility::query($sql, 'i', [$PageID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $all    = $xoopsDB->fetchArray($result);

        if ('return' === $mode) {
            return $all;
        }
        tad_web_chk_owner($all, 'PageID', $PageID, $this->WebID);

        //以下會產生這些變數： $PageID , $PageTitle , $PageContent , $PageDate , $PageSort , $uid , $WebID , $PageCount, $PageCSS
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $power = $this->Power->check_power("read", "CateID", $CateID, 'page');
        if (!$power) {
            redirect_header("page.php?WebID={$this->WebID}", 3, _MD_TCW_NOW_READ_POWER);
        }

        if (_IS_EZCLASS) {
            $PageCount = $data['PageCount'] = $this->add_counter($PageID);
        } else {
            $this->add_counter($PageID);
        }

        if (empty($PageContent) and empty($PageTitle)) {
            redirect_header('index.php', 3, _MD_TCW_DATA_NOT_EXIST);
        }

        $prev_next = $this->get_prev_next($PageID, $CateID);
        $xoopsTpl->assign('prev_next', $prev_next);
        // die(var_export($prev_next));
        $files = TadWebTools::files($this->WebID, 'page')->item('PageID', $PageID)->render(description: true, fit: 'cover', itemStyle: 'margin:6px;');

        $uid_name = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 0);
        }

        $assistant   = is_assistant($this->WebID, 'page', $CateID, 'PageID', $PageID);
        $isAssistant = !empty($assistant) ? true : false;
        $uid_name    = $isAssistant ? "{$uid_name} <a href='#' title='由" . htmlspecialchars((string) $assistant['MemName'], ENT_QUOTES, 'UTF-8') . "代理發布'><i class='fa fa-male'></i></a>" : $uid_name;
        $xoopsTpl->assign('isAssistant', $isAssistant);
        $xoopsTpl->assign('isCanEdit', isCanEdit($this->WebID, 'page', $CateID, 'PageID', $PageID));

        //取消換頁符號
        $PageContent = implode('', tad_web_split_pages($PageContent));

        $xoopsTpl->assign('PageTitle', $PageTitle);
        $xoopsTpl->assign('PageDate', $PageDate);
        $xoopsTpl->assign('PageSort', $PageSort);
        $xoopsTpl->assign('PageContent', $PageContent);
        $xoopsTpl->assign('uid_name', $uid_name);
        $xoopsTpl->assign('PageCount', $PageCount);
        $xoopsTpl->assign('files', $files);
        $xoopsTpl->assign('PageID', $PageID);
        $xoopsTpl->assign('PageInfo', sprintf(_MD_TCW_INFO, $uid_name, $PageDate, $PageCount));
        $xoopsTpl->assign('PageCSS', $PageCSS);

        $xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) ($PageTitle), ENT_QUOTES, 'UTF-8'));
        $xoopsTpl->assign('fb_description', htmlspecialchars((string) (xoops_substr(strip_tags($PageContent), 0, 300)), ENT_QUOTES, 'UTF-8', false));

        //取得單一分類資料
        $cate = $this->WebCate->get_tad_web_cate($CateID);
        if ($CateID and '1' != ($cate['CateEnable'] ?? '')) {
            return;
        }
        $xoopsTpl->assign('cate', $cate);

        $SweetAlert = tad_web_sweet_alert();
        $SweetAlert->render('delete_page_func', "page.php?op=delete&WebID={$this->WebID}&" . tad_web_token_query() . "&PageID=", 'PageID');

        $JqueryPrintPreview = new JqueryPrintPreview('a.print-preview');
        $JqueryPrintPreview->render();

        $xoopsTpl->assign('module_css', '<link rel="stylesheet" href="' . XOOPS_URL . '/modules/tad_web/plugins/page/print.css" type="text/css" media="print">');

        $xoopsTpl->assign('tags', $this->tags->list_tags('PageID', $PageID, 'page'));
    }

    //tad_web_page編輯表單
    public function edit_form($PageID = '')
    {
        global $xoTheme, $xoopsUser, $xoopsTpl, $plugin_menu_var;

        $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');
        if (isset($_SESSION['isAssistant']['page'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['page']);
        } else {
            chk_self_web($this->WebID);
        }

        get_quota($this->WebID);

        //抓取預設值
        if (!empty($PageID)) {
            //表單列出的附件可以直接刪除，要先確認有編輯這筆資料的權限
            chk_edit_data('tad_web_page', 'PageID', $PageID, $this->WebID, 'page');
            $DBV = $this->get_one_data($PageID);
        } else {
            $DBV = [];
        }

        //預設值設定

        //設定「PageID」欄位預設值
        $PageID = (!isset($DBV['PageID'])) ? $PageID : $DBV['PageID'];
        $xoopsTpl->assign('PageID', $PageID);

        //設定「PageTitle」欄位預設值
        $PageTitle = (!isset($DBV['PageTitle'])) ? '' : $DBV['PageTitle'];
        $xoopsTpl->assign('PageTitle', $PageTitle);

        //設定「PageContent」欄位預設值
        $PageContent = (!isset($DBV['PageContent'])) ? '' : $DBV['PageContent'];
        $xoopsTpl->assign('PageContent', $PageContent);

        // //設定「PageDate」欄位預設值
        // $PageDate = (!isset($DBV['PageDate'])) ? date("Y-m-d") : $DBV['PageDate'];
        // $xoopsTpl->assign('PageDate', $PageDate);

        // //設定「PageSort」欄位預設值
        // $PageSort = (!isset($DBV['PageSort'])) ? "" : $DBV['PageSort'];
        // $xoopsTpl->assign('PageSort', $PageSort);

        //設定「uid」欄位預設值
        $user_uid = ($xoopsUser) ? $xoopsUser->uid() : '';
        $uid      = (!isset($DBV['uid'])) ? $user_uid : $DBV['uid'];
        $xoopsTpl->assign('uid', $uid);

        //設定「WebID」欄位預設值
        $WebID = (!isset($DBV['WebID'])) ? $this->WebID : $DBV['WebID'];
        $xoopsTpl->assign('WebID', $WebID);

        //設定「PageCount」欄位預設值
        $PageCount = (!isset($DBV['PageCount'])) ? '' : $DBV['PageCount'];
        $xoopsTpl->assign('PageCount', $PageCount);

        //設定「PageCSS」欄位預設值
        $PageCSS = empty($DBV['PageCSS']) ? 'line-height: 2; font-size:120%; background: #FFFFFF;' : $DBV['PageCSS'];
        $xoopsTpl->assign('PageCSS', $PageCSS);

        //設定「CateID」欄位預設值
        $DefCateID = isset($_SESSION['isAssistant']['page']) ? $_SESSION['isAssistant']['page'] : '';
        $CateID    = (!isset($DBV['CateID'])) ? $DefCateID : $DBV['CateID'];
        if (!empty($plugin_menu_var)) {
            $this->WebCate->set_button_value($plugin_menu_var['page']['short'] . _MD_TCW_CATE_TOOLS);
            $this->WebCate->set_default_option_text(sprintf(_MD_TCW_SELECT_PLUGIN_CATE, $plugin_menu_var['page']['short']));
            $cate_menu = isset($_SESSION['isAssistant']['page']) ? $this->WebCate->hidden_cate_menu($CateID) : $this->WebCate->cate_menu($CateID);
            $xoopsTpl->assign('cate_menu_form', $cate_menu);
        }

        $op = (empty($PageID)) ? 'insert' : 'update';

        $FormValidator = new FormValidator('#myForm', true);
        $FormValidator->render();

        $xoopsTpl->assign('next_op', $op);

        $xoopsTpl->assign('upform', TadWebTools::files($this->WebID)->item('PageID', $PageID)->form());

        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$this->WebID}/page");
        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$this->WebID}/page/image");
        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$this->WebID}/page/file");
        $CkEditor = new CkEditor("tad_web", 'PageContent', $PageContent, "{$this->WebID}/page");
        $CkEditor->setHeight(500);
        $PageContent_editor = $CkEditor->render();
        $xoopsTpl->assign('PageContent_editor', $PageContent_editor);

        $tags_form = $this->tags->tags_menu('PageID', $PageID);
        $xoopsTpl->assign('tags_form', $tags_form);
    }

    //新增資料到tad_web_page中
    public function insert()
    {
        global $xoopsDB, $xoopsUser, $WebOwnerUid;
        if (isset($_SESSION['isAssistant']['page'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['page']);
        } else {
            chk_self_web($this->WebID);
        }

        if (isset($_SESSION['isAssistant']['page'])) {
            $uid = $WebOwnerUid;
        } else {
            $uid = ($xoopsUser) ? $xoopsUser->uid() : '';
        }

        $PageTitle   = (string) ($_POST['PageTitle'] ?? '');
        $PageContent = ContentFilter::fix($_POST['PageContent'] ?? '');
        $CateID      = $this->WebCate->valid_cate_id((int) ($_POST['CateID'] ?? 0), 'page');
        $WebID       = (int) $this->WebID;
        $PageSort    = $this->max_sort($WebID, $CateID);
        $PageDate    = date('Y-m-d H:i:s');
        $PageCSS     = ContentFilter::fix_css($_POST['PageCSS'] ?? '');
        $newCateName = (string) ($_POST['newCateName'] ?? '');
        $tag_name    = (string) ($_POST['tag_name'] ?? '');
        if ($newCateName != '') {
            $CateID = $this->WebCate->save_tad_web_cate($CateID, $newCateName);
        }

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_web_page') . '`
        (`CateID`, `PageTitle`, `PageContent`, `PageDate`, `PageSort`, `uid`, `WebID`, `PageCount`, `PageCSS`)
        VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)';
        Utility::query($sql, 'isssiiis', [$CateID, $PageTitle, $PageContent, $PageDate, $PageSort, $uid, $WebID, $PageCSS]) or Utility::web_error($sql, __FILE__, __LINE__);

        //取得最後新增資料的流水編號
        $PageID = $xoopsDB->getInsertId();
        save_assistant_post($WebID, 'page', $CateID, 'PageID', $PageID);

        TadWebTools::save_files(TadWebTools::files($this->WebID)->item('PageID', $PageID), maxWidth: 800);
        check_quota($this->WebID);
        //儲存標籤
        $this->tags->save_tags('PageID', $PageID, $tag_name, $_POST['tags'] ?? []);

        return $PageID;
    }

    //更新tad_web_page某一筆資料
    public function update($PageID = '')
    {
        global $xoopsDB;
        if (isset($_SESSION['isAssistant']['page'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['page']);
        } else {
            chk_self_web($this->WebID);
        }
        chk_edit_data('tad_web_page', 'PageID', $PageID, $this->WebID, 'page');

        $PageTitle   = (string) ($_POST['PageTitle'] ?? '');
        $PageContent = ContentFilter::fix($_POST['PageContent'] ?? '');
        $CateID      = $this->WebCate->valid_cate_id((int) ($_POST['CateID'] ?? 0), 'page');
        $PageDate    = date('Y-m-d H:i:s');
        $PageCSS     = ContentFilter::fix_css($_POST['PageCSS'] ?? '');
        $newCateName = (string) ($_POST['newCateName'] ?? '');
        $tag_name    = (string) ($_POST['tag_name'] ?? '');
        if ($newCateName != '') {
            $CateID = $this->WebCate->save_tad_web_cate($CateID, $newCateName);
        }

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_page') . '` SET
        `CateID` = ? ,
        `PageTitle` = ? ,
        `PageContent` = ? ,
        `PageDate` = ? ,
        `PageCSS` = ?
        WHERE `PageID` = ? AND `WebID` = ?';
        Utility::query($sql, 'issssii', [$CateID, $PageTitle, $PageContent, $PageDate, $PageCSS, $PageID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        TadWebTools::save_files(TadWebTools::files($this->WebID)->item('PageID', $PageID), maxWidth: 800);
        check_quota($this->WebID);
        //儲存標籤
        $this->tags->save_tags('PageID', $PageID, $tag_name, $_POST['tags'] ?? []);

        return $PageID;
    }

    //刪除tad_web_page某筆資料資料
    public function delete($PageID = '')
    {
        global $xoopsDB;
        if (isset($_SESSION['isAssistant']['page'])) {
            chk_self_web($this->WebID, $_SESSION['isAssistant']['page']);
        } else {
            chk_self_web($this->WebID);
        }
        chk_edit_data('tad_web_page', 'PageID', $PageID, $this->WebID, 'page');

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `PageID` = ? AND `WebID` = ?';
        Utility::query($sql, 'ii', [$PageID, $this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        TadWebTools::files($this->WebID)->item('PageID', $PageID)->deleteAll(true);
        delete_assistant_post($this->WebID, 'page', 'PageID', $PageID);
        check_quota($this->WebID);
        //刪除標籤
        $this->tags->delete_tags('PageID', $PageID);
    }

    //刪除所有資料
    public function delete_all()
    {
        global $xoopsDB;
        $allCateID = [];
        $sql       = 'SELECT `PageID`,`CateID` FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `WebID`=?';
        $result    = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($PageID, $CateID) = $xoopsDB->fetchRow($result)) {
            $this->delete($PageID);
            $allCateID[$CateID] = $CateID;
        }
        foreach ($allCateID as $CateID) {
            $this->WebCate->delete_tad_web_cate($CateID);
        }
        check_quota($this->WebID);
    }

    //取得資料總數
    public function get_total($CateID = '')
    {
        global $xoopsDB;
        $andCate = empty($CateID) ? '' : "AND `CateID`='$CateID'";
        $sql     = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `WebID`=? ' . $andCate;
        $result  = Utility::query($sql, 'i', [$this->WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

        list($count) = $xoopsDB->fetchRow($result);

        return $count;
    }

    //新增tad_web_page計數器
    public function add_counter($PageID = '')
    {
        global $xoopsDB;

        if (_IS_EZCLASS) {
            $PageCount = redis_do($this->WebID, 'get', 'page', "PageCount:$PageID");
            if (empty($PageCount)) {
                $sql             = 'SELECT `PageCount` FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `PageID`=?';
                $result          = Utility::query($sql, 'i', [$PageID]) or Utility::web_error($sql, __FILE__, __LINE__);
                list($PageCount) = $xoopsDB->fetchRow($result);
                redis_do($this->WebID, 'set', 'page', "PageCount:$PageID", $PageCount);
            }
            return redis_do($this->WebID, 'incr', 'page', "PageCount:$PageID");
        } else {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_web_page') . '` SET `PageCount`=`PageCount`+1 WHERE `PageID`=?';
            Utility::query($sql, 'i', [$PageID]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    //以流水號取得某筆tad_web_page資料
    public function get_one_data($PageID = '')
    {
        global $xoopsDB;
        if (empty($PageID)) {
            return;
        }
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `PageID`=?';
        $result = Utility::query($sql, 'i', [$PageID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $data = $xoopsDB->fetchArray($result);

        if (_IS_EZCLASS) {
            $data['PageCount'] = redis_do($this->WebID, 'get', 'page', "PageCount:$PageID");
        }

        return $data;
    }

    //自動取得tad_web_page的最新排序
    public function max_sort($WebID, $CateID)
    {
        global $xoopsDB;
        $sql        = 'SELECT MAX(`PageSort`) FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `WebID`=? AND `CateID`=?';
        $result     = Utility::query($sql, 'ii', [$WebID, $CateID]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($sort) = $xoopsDB->fetchRow($result);

        return ++$sort;
    }

    //取得上下頁
    public function get_prev_next($DefPageID, $DefCateID)
    {
        global $xoopsDB;
        $DefPageSort = '';
        $all         = $main         = [];
        $sql         = 'SELECT `PageID`, `PageTitle`, `PageSort` FROM `' . $xoopsDB->prefix('tad_web_page') . '` WHERE `CateID`=? ORDER BY `PageSort`';
        $result      = Utility::query($sql, 'i', [$DefCateID]) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($PageID, $PageTitle, $PageSort) = $xoopsDB->fetchRow($result)) {
            $all[$PageSort]['PageID']    = $PageID;
            $all[$PageSort]['PageTitle'] = $PageTitle;
            if ($PageID == $DefPageID) {
                $DefPageSort = $PageSort;
            }
        }
        // die(var_export($all));
        $prev = $DefPageSort - 1;
        $next = $DefPageSort + 1;

        $main['prev'] = isset($all[$prev]) ? $all[$prev] : [];
        $main['next'] = isset($all[$next]) ? $all[$next] : [];

        return $main;
    }
}
