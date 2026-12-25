<?php
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Tools as TadWebTools;
use XoopsModules\Tad_web\WebCate;

//本站管理員：老師與共同管理員的姓名。訪客也看得到，不可顯示登入帳號與電子郵件
function list_web_adm($WebID, $config = [])
{
    global $xoopsDB;
    if (empty($WebID)) {
        return;
    }

    //老師
    $sql    = 'SELECT a.`WebOwnerUid` AS `uid`, a.`WebOwner`, b.`name`, b.`uname`, b.`email` FROM `' . $xoopsDB->prefix('tad_web') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('users') . '` AS b ON a.`WebOwnerUid`=b.`uid` WHERE a.`WebID`=?';
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    $admins = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $admins[$all['uid']] = $all;
    }

    //共同管理員，不含已停用的帳號。老師也可能被加進來，不重複列出
    $sql    = 'SELECT b.`uid`, b.`name`, b.`uname`, b.`email` FROM `' . $xoopsDB->prefix('tad_web_roles') . '` AS a JOIN `' . $xoopsDB->prefix('users') . '` AS b ON a.`uid`=b.`uid` WHERE a.`WebID`=? AND a.`role`=? AND b.`level`>0 ORDER BY a.`uid`';
    $result = Utility::query($sql, 'is', [$WebID, 'admin']) or Utility::web_error($sql, __FILE__, __LINE__);
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $admins[$all['uid']] ??= $all;
    }

    $names = [];
    foreach ($admins as $admin) {
        //老師優先用網站設定的姓名，和班級首頁相同。姓名空白，或填的就是登入帳號、電子郵件時不使用
        foreach ([$admin['WebOwner'] ?? '', $admin['name']] as $name) {
            $name = trim((string) $name);
            if ('' !== $name && 0 !== strcasecmp($name, (string) $admin['uname']) && 0 !== strcasecmp($name, (string) $admin['email'])) {
                $names[] = $name;
                break;
            }
        }
    }

    return ['main_data' => array_values(array_unique($names))];
}

//以流水號秀出某筆tad_web_mems資料內容
function list_web_student($WebID, $config = [])
{
    global $xoopsDB, $xoopsTpl, $MyWebs, $op, $isMyWeb;
    // require_once XOOPS_ROOT_PATH . '/modules/tad_web/function.php';
    $Web = get_tad_web($WebID, true);
    // die('WebID=' . $WebID);
    $setup = get_plugin_setup_values($WebID, 'aboutus');
    // die('WebID=' . $WebID . var_export($setup));
    require_once XOOPS_ROOT_PATH . '/modules/tad_web/class/WebCate.php';
    $WebCate = new WebCate($WebID, 'aboutus', 'tad_web_link_mems');

    $DefCateID = TadWebTools::get_web_config('default_class', $WebID);
    Utility::test($DefCateID, 'DefCateID', 'dd');
    if (empty($DefCateID)) {
        $DefCateID = $WebCate->tad_web_cate_max_id();
    }

    $cate            = $WebCate->get_tad_web_cate($DefCateID);
    $block['cate']   = $cate;
    $block['CateID'] = $DefCateID;

    $mode = '';

    //班級圖片
    $block['class_pic_thumb'] = TadWebTools::thumbs('ClassPic', [(int) $DefCateID => $WebID])[(int) $DefCateID] ?? '';

    $ys          = get_seme();
    $block['ys'] = $ys;

    $sql    = 'SELECT a.*, b.* FROM `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_web_mems') . '` AS b ON a.MemID = b.MemID WHERE a.WebID =? AND a.MemEnable = ? AND a.CateID = ?';
    $result = Utility::query($sql, 'isi', [$WebID, '1', $DefCateID]) or Utility::web_error($sql, __FILE__, __LINE__);
    $i      = 0;

    $class_total = $class_boy = $class_girl = 0;

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
            // $all_main[$i][$k] = $v;
        }

        if ('1' == $MemSex) {
            $class_boy++;
        } else {
            $class_girl++;
        }

        $class_total++;

        $i++;
    }

    $block['WebOwner']       = $Web['WebOwner'];
    $block['class_total']    = $class_total;
    $block['class_boy']      = $class_boy;
    $block['class_girl']     = $class_girl;
    $block['student_amount'] = sprintf(_MD_TCW_MEM_AMOUNT, $setup['student_title']);
    $block['teacher_name']   = sprintf(_MD_TCW_OWNER_NAME, $setup['teacher_title']);
    $block['main_data']      = true;

    return $block;
}
