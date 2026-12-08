<?php
use XoopsModules\Tadtools\ResponsiveSlides;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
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
    $offset = random_int(0, (int) $count - 1);

    $sql = 'SELECT a.`ActionName`, a.`ActionID`, b.`WebTitle`, a.`WebID`' . $from . " ORDER BY a.`ActionID` LIMIT {$offset},1";
    $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

    list($ActionName, $ActionID, $WebTitle, $WebID) = $xoopsDB->fetchRow($result);

    if (empty($ActionID)) {
        return;
    }
    $slide_images = [];

    $block['WebTitle'] = $WebTitle;
    $block['WebID'] = $WebID;
    $block['ActionID'] = $ActionID;
    $block['ActionName'] = $ActionName;

    $tad_web_action_image = new TadUpFiles('tad_web');

    $subdir = isset($WebID) ? "/{$WebID}" : '';
    $tad_web_action_image->set_dir('subdir', "/{$subdir}");
    $tad_web_action_image->set_col('ActionID', $ActionID);
    $photos = $tad_web_action_image->get_file();

    $ResponsiveSlides = new ResponsiveSlides(120, false);
    $i = 1;
    foreach ($photos as $pic) {
        if ($pic['description'] == $pic['original_filename']) {
            $pic['description'] = '';
        }
        // ResponsiveSlides 不跳脫輸出，說明與網址先跳脫
        $ResponsiveSlides->add_content($i, htmlspecialchars((string) $pic['description'], ENT_QUOTES, 'UTF-8'), '', htmlspecialchars((string) $pic['path'], ENT_QUOTES, 'UTF-8'), '', XOOPS_URL . "/modules/tad_web/action.php?WebID={$WebID}&amp;ActionID={$ActionID}");
        $i++;
    }

    $slide_images = $ResponsiveSlides->render();

    $block['slide_images'] = $slide_images;

    return $block;
}
