<?php
use XoopsModules\Tadtools\Utility;
function list_page($WebID, $config = [])
{
    global $xoopsDB, $xoopsTpl, $TadUpFiles;
    if (empty($WebID)) {
        return;
    }
    require_once __DIR__ . '/class.php';

    $tad_web_page = new tad_web_page($WebID);
    $limit = isset($config['limit']) ? $config['limit'] : '';
    $show_count = isset($config['show_count']) ? $config['show_count'] : '';
    $block = $tad_web_page->list_all($config['CateID'], $limit, 'return', '', $show_count);

    return $block;
}

function page_menu($WebID, $config = [])
{
    global $xoopsDB;
    if (empty($WebID)) {
        return;
    }

    $limit = (isset($config['limit']) and !empty($config['limit'])) ? "LIMIT 0, {$config['limit']}" : '';
    $show_count = isset($config['show_count']) ? $config['show_count'] : '';

    $sql = 'SELECT `CateName`, `CateID`
    FROM `' . $xoopsDB->prefix('tad_web_cate') . '`
    WHERE `WebID` =? AND `ColName` = ? AND `CateEnable` = ?' . tad_web_readable_sql($WebID) . '
    ORDER BY `CateSort` ' . $limit;

    $result = Utility::query($sql, 'iss', [$WebID, 'page', '1']) or Utility::web_error($sql, __FILE__, __LINE__);

    $main = [];

    // 先取出分類，再一次查出這些分類下的所有頁面，避免迴圈內逐分類查詢
    $cate_rows = [];
    while (list($CateName, $CateID) = $xoopsDB->fetchRow($result)) {
        $cate_rows[] = [$CateName, (int) $CateID];
    }
    $pages = [];
    if ($cate_rows) {
        $cate_ids = array_column($cate_rows, 1);
        $placeholders = implode(',', array_fill(0, count($cate_ids), '?'));
        $sql2 = 'SELECT `CateID`, `PageID`, `PageTitle`, `PageCount` FROM `' . $xoopsDB->prefix('tad_web_page') . "` WHERE `CateID` IN ({$placeholders}) ORDER BY `PageSort`";
        $result2 = Utility::query($sql2, str_repeat('i', count($cate_ids)), $cate_ids) or Utility::web_error($sql2);
        while (list($PageCateID, $PageID, $PageTitle, $PageCount) = $xoopsDB->fetchRow($result2)) {
            $pages[$PageCateID][] = [
                'PageCount' => $PageCount,
                'WebID' => $WebID,
                'PageID' => $PageID,
                'PageTitle' => $PageTitle,
            ];
        }
    }

    $i = 0;

    foreach ($cate_rows as [$CateName, $CateID]) {
        $content = $pages[$CateID] ?? [];
        $j = count($content);

        $main[$i]['CateID'] = $CateID;
        $main[$i]['CateName'] = $CateName;
        $main[$i]['CateAmount'] = $j;
        $main[$i]['content'] = $content;
        $main[$i]['show_count'] = $show_count;
        $i++;
    }
    $block['main_data'] = true;
    $block['page_list'] = $main;

    return $block;
}
