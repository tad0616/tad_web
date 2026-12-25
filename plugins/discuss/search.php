<?php
//搜尋
function discuss_search($WebID, $queryarray, $limit = 10, $andor = 'AND')
{
    global $xoopsDB;

    $plugin = 'discuss';
    $plugin_tbl = 'tad_web_discuss';
    $id_col = 'DiscussID';
    $title_col = 'DiscussTitle';
    $date_col = 'LastTime';
    $content_col = 'DiscussContent';

    foreach ($queryarray as $k => $v) {
        $arr[$k] = $xoopsDB->escape($v);
    }
    $queryarray = $arr;

    $and_web = $WebID ? " and `WebID`='{$WebID}'" : '';
    // 回覆沒有自己的分類，和主題一樣依主題的分類判斷
    $readable = tad_web_readable_sql($WebID, $id_col);
    if ($readable) {
        $and_web .= ' and IF(`ReDiscussID`, `ReDiscussID`, `DiscussID`) IN (SELECT `DiscussID` FROM ' . $xoopsDB->prefix($plugin_tbl) . " WHERE `WebID`='{$WebID}'{$readable})";
    }
    $sql = "SELECT `{$id_col}`,`{$title_col}`,`{$date_col}`, `WebID` FROM " . $xoopsDB->prefix($plugin_tbl) . ' WHERE 1' . $and_web;

    if (is_array($queryarray) && $count = count($queryarray)) {
        $sql .= " AND ((`{$title_col}` LIKE '%{$queryarray[0]}%'  OR `{$content_col}` LIKE '%{$queryarray[0]}%' )";
        for ($i = 1; $i < $count; $i++) {
            $sql .= " $andor ";
            $sql .= "(`{$title_col}` LIKE '%{$queryarray[$i]}%' OR  `{$content_col}` LIKE '%{$queryarray[$i]}%' )";
        }
        $sql .= ') ';
    }
    $sql .= " ORDER BY  `{$date_col}` DESC";

    $result = $xoopsDB->query($sql, $limit);
    $ret = [];
    $i = 0;
    while (false !== ($myrow = $xoopsDB->fetchArray($result))) {
        $ret[$i]['link'] = "{$plugin}.php?WebID=" . $myrow['WebID'] . "&{$id_col}=" . $myrow[$id_col];
        $ret[$i]['title'] = $myrow[$title_col];
        $ret[$i]['time'] = mb_substr($myrow[$date_col], 0, 10);
        $i++;
    }

    return $ret;
}
