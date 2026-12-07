<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(dirname(dirname(__DIR__)))) . '/mainfile.php';
require_once dirname(dirname(__DIR__)) . '/function.php';
require_once XOOPS_ROOT_PATH . "/modules/tad_web/plugins/aboutus/langs/{$xoopsConfig['language']}.php";

$op = Request::getString('op');
$WebID = Request::getInt('WebID');
$CateID = Request::getInt('CateID');
$MemID = Request::getInt('MemID');
$MemName = Request::getString('MemName');

if ('get_reationship' === $op) {
    $sql = 'SELECT `Reationship` FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` WHERE `MemID`=? AND `ParentEnable`=?';
    $result = Utility::query($sql, 'is', [$MemID, '1']) or die('');

    $option = '';
    while (list($Reationship) = $xoopsDB->fetchRow($result)) {
        $safeRel = htmlspecialchars((string) $Reationship, ENT_QUOTES, 'UTF-8');
        $option .= "<option value='{$safeRel}'>{$safeRel}</option>";
    }
    die($option);
} elseif ('chk_unable' === $op) {
    // 學生須屬於該網站；不輸出驗證碼，改由 resend_signup_mail 寄到原登記信箱
    $sql = 'SELECT a.`ParentID`, a.`Reationship` FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS b ON a.`MemID`=b.`MemID` WHERE a.`MemID`=? AND a.`ParentEnable`=? AND b.`WebID`=? LIMIT 0,1';
    $result = Utility::query($sql, 'isi', [$MemID, '0', $WebID]) or die('');

    $row = $xoopsDB->fetchRow($result);
    if (!$row) {
        die('');
    }
    list($ParentID, $Reationship) = $row;
    $safeMemName = htmlspecialchars((string) $MemName, ENT_QUOTES, 'UTF-8');
    $safeRel     = htmlspecialchars((string) $Reationship, ENT_QUOTES, 'UTF-8');
    die("<a href='" . XOOPS_URL . "/modules/tad_web/aboutus.php?WebID={$WebID}&op=resend_signup_mail&ParentID=" . (int) $ParentID . "' class='btn btn-success'>" . _MD_TCW_ABOUTUS_RE_SENDMAIL_TO . $safeMemName . _MD_TCW_ABOUTUS_S . "{$safeRel}</a>");
} elseif ('get_parents' === $op) {
    if (empty($CateID)) {
        die(_MD_TCW_ABOUTUS_SELECT_CLASS);
    }

    $sql = 'SELECT a.`MemID`, a.`Reationship`, b.`MemNum`, c.`MemName`, c.`MemNickName` FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS b ON a.`MemID`=b.`MemID` JOIN `' . $xoopsDB->prefix('tad_web_mems') . '` AS c ON a.`MemID`=c.`MemID` WHERE b.`WebID`=? AND b.`CateID`=?';
    $result = Utility::query($sql, 'ii', [$WebID, $CateID]) or die('');

    $i = 0;
    $stud = "<option value=''>" . _MD_TCW_ABOUTUS_SELECT_MEM . '</option>';

    while (list($MemID, $Reationship, $MemNum, $MemName, $MemNickName) = $xoopsDB->fetchRow($result)) {
        $MemName = mb_substr($MemName, 0, 1, _CHARSET) . _MD_TCW_SOMEBODY;
        $showMemName = empty($MemNickName) ? $MemName : $MemName . ' (' . $MemNickName . ')';
        $num = ($MemNum) ? '(' . $MemNum . ') ' : '';
        $option = htmlspecialchars($num . $showMemName . _MD_TCW_ABOUTUS_S . $Reationship, ENT_QUOTES, 'UTF-8');

        $stud .= "<option value='" . (int) $MemID . "'>{$option}</option>";
    }

    die($stud);
}

if (empty($CateID)) {
    die(_MD_TCW_ABOUTUS_SELECT_CLASS);
}

$sql = 'SELECT a.`MemID`, COUNT(*) FROM `' . $xoopsDB->prefix('tad_web_mem_parents') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS b ON a.`MemID`=b.`MemID` WHERE b.`WebID`=? AND b.`CateID`=? GROUP BY a.`MemID`';
$result = Utility::query($sql, 'ii', [$WebID, $CateID]) or die('');

while (list($MemID, $count) = $xoopsDB->fetchRow($result)) {
    $count_arr[$MemID] = $count;
}

$sql = 'SELECT a.*, b.* FROM `' . $xoopsDB->prefix('tad_web_link_mems') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_web_mems') . '` AS b ON a.`MemID` = b.`MemID` WHERE a.`WebID` = ? AND a.`MemEnable` = ? AND a.`CateID` = ?';
$result = Utility::query($sql, 'isi', [$WebID, '1', $CateID]) or die('');
$i = 0;
$stud = "<option value=''>" . _MD_TCW_ABOUTUS_SELECT_MEM . '</option>';
while (false !== ($all = $xoopsDB->fetchArray($result))) {
    //以下會產生這些變數： `MemID`, `MemName`, `MemNickName`, `MemSex`, `MemUnicode`, `MemBirthday`, `MemUrl`, `MemClassOrgan`, `MemExpertises`, `uid`, `MemUname`, `MemPasswd`,`WebID`, `MemNum`, `MemSort`, `MemEnable`, `top`, `left`
    foreach ($all as $k => $v) {
        $$k = $v;
    }

    $MemName = mb_substr($MemName, 0, 1, _CHARSET) . _MD_TCW_SOMEBODY;
    $showMemName = empty($MemNickName) ? $MemName : $MemName . ' (' . $MemNickName . ')';
    $num = ($MemNum) ? _MD_TCW_MEM_NUM . ' ' . $MemNum . ' ' : '';
    $option = sprintf(_MD_TCW_ABOUTUS_IM_PARENT, $num . $showMemName);

    $show_count = isset($count_arr[$MemID]) ? ' (' . (int) $count_arr[$MemID] . ')' : '';
    $safeOption = htmlspecialchars((string) $option, ENT_QUOTES, 'UTF-8');
    $stud .= "<option value='" . (int) $MemID . "'>{$safeOption}{$show_count}</option>";
}
die($stud);
