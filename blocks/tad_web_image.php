<?php
use XoopsModules\Tadtools\ResponsiveSlides;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Power;
use XoopsModules\Tad_web\Tools as TadWebTools;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_web\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_web/preloads/autoloader.php';
}

//區塊主函式 (相簿(tad_web_image))
function tad_web_image()
{
    global $xoopsDB;
    $and_webid = '';
    if (!empty($_GET['WebID'])) {
        $WebID = (int) $_GET['WebID'];
        $and_webid = "AND a.`WebID`='{$WebID}'  ";
    }

    // 先算出筆數再隨機取一個位移，避免全站資料 ORDER BY RAND() 造成全表排序
    $from = ' FROM `' . $xoopsDB->prefix('tad_web_action') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` WHERE b.`WebEnable`=? ' . $and_webid;
    $sql = 'SELECT COUNT(*)' . $from;
    $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);
    list($count) = $xoopsDB->fetchRow($result);
    if (empty($count)) {
        return;
    }

    // 從隨機位置往後找目前身分看得到的相簿，都沒有時再從頭找
    $found = false;
    foreach ([random_int(0, (int) $count - 1), 0] as $offset) {
        $sql = 'SELECT a.`ActionName`, a.`ActionID`, b.`WebTitle`, a.`WebID`, a.`CateID`' . $from . " ORDER BY a.`ActionID` LIMIT {$offset},50";
        $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($ActionName, $ActionID, $WebTitle, $WebID, $CateID) = $xoopsDB->fetchRow($result)) {
            $power = new Power($WebID);
            $isOwner = !empty($GLOBALS['isMyWeb']) && (int) $WebID === (int) ($GLOBALS['WebID'] ?? 0);
            if ($power->check_power('read', 'ActionID', $ActionID, '', $isOwner) && $power->check_power('read', 'CateID', $CateID, 'action', $isOwner)) {
                $found = true;
                break 2;
            }
        }
    }
    if (!$found) {
        return;
    }
    $slide_images = [];

    $block['WebTitle'] = $WebTitle;
    $block['WebID'] = $WebID;
    $block['ActionID'] = $ActionID;
    $block['ActionName'] = $ActionName;

    $ResponsiveSlides = new ResponsiveSlides(120, false);
    $i = 1;
    foreach (TadWebTools::images($WebID, 'ActionID', $ActionID) as $pic) {
        $description = $pic->description === $pic->originalName ? '' : $pic->description;
        // ResponsiveSlides 不跳脫輸出，說明與網址先跳脫
        $ResponsiveSlides->add_content($i, htmlspecialchars($description, ENT_QUOTES, 'UTF-8'), '', htmlspecialchars($pic->url(), ENT_QUOTES, 'UTF-8'), '', XOOPS_URL . "/modules/tad_web/action.php?WebID={$WebID}&amp;ActionID={$ActionID}");
        $i++;
    }

    $slide_images = $ResponsiveSlides->render();

    $block['slide_images'] = $slide_images;

    return $block;
}
