<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require_once __DIR__ . '/header.php';

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

$start = Request::getString('start', date("Y-m-01"));
$d = date('t');
$end = Request::getString('end', date("Y-m-01"), date("Y-m-$d"));
$WebID = Request::getInt('WebID');

$TadWebModuleConfig = !isset($xoopsModuleConfig) ? Utility::getXoopsModuleConfig('tad_web') : $xoopsModuleConfig;

$cal_cols = $TadWebModuleConfig['cal_cols'];

if ('homework' === Request::getString('CalKind')) {
    //抓取聯絡簿
    $myEvents = get_homework_event($start, $end, $WebID);
} else {
    $i = 0;
    //抓取母站行事曆
    //不是全國版才抓
    if (in_array('all', $cal_cols) or $WebID) {
        $allEvents = get_all_event($start, $end, $WebID);
        foreach ($allEvents as $evens) {
            $myEvents[$i] = $evens;
            $i++;
        }
    }

    //抓取子站行事曆
    if (in_array('web', $cal_cols) or $WebID) {
        $calEvents = get_web_event($start, $end, $WebID);
        foreach ($calEvents as $evens) {
            $myEvents[$i] = $evens;
            $i++;
        }
    }

    //抓取新聞
    if (in_array('news', $cal_cols) or $WebID) {
        $newsEvents = get_news_event($start, $end, $WebID);
        foreach ($newsEvents as $evens) {
            $myEvents[$i] = $evens;
            $i++;
        }
    }

    //抓取聯絡簿
    if (in_array('homework', $cal_cols) or $WebID) {
        $homeworkEvents = get_homework_event($start, $end, $WebID);
        foreach ($homeworkEvents as $evens) {
            $myEvents[$i] = $evens;
            $i++;
        }
    }
}
//die(var_export($myEvents));

header('Content-Type: application/json; charset=utf-8');
echo json_encode(!empty($myEvents) ? $myEvents : [], JSON_UNESCAPED_UNICODE);
exit;

//檢查行事曆事件的閱讀權限：資料本身與所屬分類都要可讀
function tad_web_event_can_read($power, $ColName, $ID, $CateID, $plugin, $EventWebID)
{
    $isOwner = is_my_web_id($EventWebID);
    if (!$power->check_power('read', $ColName, $ID, $plugin, $isOwner)) {
        return false;
    }
    return empty($CateID) || $power->check_power('read', 'CateID', $CateID, $plugin, $isOwner);
}

//抓取聯絡簿
function get_homework_event($start, $end, $WebID)
{
    global $xoopsDB;

    $andWebID = empty($WebID) ? '' : 'AND a.`WebID`=' . (int) $WebID;
    $now = date('Y-m-d H:i:s');
    $sql = 'SELECT a.`HomeworkID`, a.`HomeworkTitle`, a.`toCal`, a.`WebID`, a.`CateID` FROM `' . $xoopsDB->prefix('tad_web_homework') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` LEFT JOIN `' . $xoopsDB->prefix('tad_web_cate') . '` AS c ON a.`CateID`=c.`CateID` WHERE b.`WebEnable`=\'1\' AND (c.`CateEnable`=\'1\' OR a.`CateID`=0) AND a.`toCal` >= ? AND a.`toCal` <= ? AND a.`HomeworkPostDate` <= ? ' . $andWebID . ' ORDER BY a.`toCal`';
    $result = Utility::query($sql, 'sss', [$start, $end, $now]) or Utility::web_error($sql, __FILE__, __LINE__);

    $myEvents = [];
    $powerCache = [];
    $i = 0;
    while (list($ID, $Title, $toCal, $EventWebID, $CateID) = $xoopsDB->fetchRow($result)) {
        if (!isset($powerCache[$EventWebID])) {
            $powerCache[$EventWebID] = new \XoopsModules\Tad_web\Power($EventWebID);
        }
        if (!tad_web_event_can_read($powerCache[$EventWebID], 'HomeworkID', $ID, $CateID, 'homework', $EventWebID)) {
            continue;
        }
        $toCal = userTimeToServerTime(strtotime($toCal));

        $myEvents[$i]['id'] = $ID;
        $myEvents[$i]['title'] = $Title;
        $myEvents[$i]['url'] = XOOPS_URL . "/modules/tad_web/homework.php?WebID=$EventWebID&HomeworkID={$ID}";
        $myEvents[$i]['start'] = date('Y-m-d', $toCal);
        $myEvents[$i]['allDay'] = true;
        $myEvents[$i]['className'] = 'fc-event';
        $myEvents[$i]['color'] = '#D37545';
        $i++;
    }

    return $myEvents;
}

//抓取新聞
function get_news_event($start, $end, $WebID)
{
    global $xoopsDB;

    $andWebID = empty($WebID) ? '' : 'AND a.`WebID`=' . (int) $WebID;

    $sql = 'SELECT a.`NewsID`, a.`NewsTitle`, a.`toCal`, a.`WebID`, a.`CateID` FROM `' . $xoopsDB->prefix('tad_web_news') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` LEFT JOIN `' . $xoopsDB->prefix('tad_web_cate') . '` AS c ON a.`CateID`=c.`CateID` WHERE b.`WebEnable`=\'1\' AND (c.`CateEnable`=\'1\' OR a.`CateID`=0) AND a.`NewsEnable`=? AND a.`toCal` >= ? AND a.`toCal` <= ? ' . $andWebID . ' ORDER BY a.`toCal`';
    $result = Utility::query($sql, 'sss', ['1', $start, $end]) or Utility::web_error($sql, __FILE__, __LINE__);
    $myEvents = [];
    $powerCache = [];
    $i = 0;
    while (list($ID, $Title, $toCal, $EventWebID, $CateID) = $xoopsDB->fetchRow($result)) {
        if (!isset($powerCache[$EventWebID])) {
            $powerCache[$EventWebID] = new \XoopsModules\Tad_web\Power($EventWebID);
        }
        if (!tad_web_event_can_read($powerCache[$EventWebID], 'NewsID', $ID, $CateID, 'news', $EventWebID)) {
            continue;
        }
        $toCal = userTimeToServerTime(strtotime($toCal));

        $myEvents[$i]['id'] = $ID;
        $myEvents[$i]['title'] = $Title;
        $myEvents[$i]['url'] = XOOPS_URL . "/modules/tad_web/news.php?WebID=$EventWebID&NewsID={$ID}";
        $myEvents[$i]['start'] = date('Y-m-d', $toCal);
        $myEvents[$i]['allDay'] = true;
        $myEvents[$i]['className'] = 'fc-event';
        $myEvents[$i]['color'] = '#639674';
        $i++;
    }

    return $myEvents;
}

//抓取行事曆事件
function get_all_event($start, $end, $WebID)
{
    global $xoopsDB;

    $andWebID = '';
    if (_IS_EZCLASS) {
        $andWebID = 'AND a.`WebID`=' . (int) $WebID;
    } elseif ($WebID) {
        $calendar_setup = get_plugin_setup_values($WebID, 'calendar');
        if ('1' != $calendar_setup['show_global_event']) {
            $andWebID = 'AND a.`WebID`=' . (int) $WebID;
        }
    }

    $sql = 'SELECT a.`CalendarID`, a.`CalendarName`, a.`CalendarDate`, a.`WebID`, a.`CateID` FROM `' . $xoopsDB->prefix('tad_web_calendar') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` LEFT JOIN `' . $xoopsDB->prefix('tad_web_cate') . '` AS c ON a.`CateID`=c.`CateID` WHERE b.`WebEnable`=\'1\' AND (c.`CateEnable`=\'1\' OR a.`CateID`=0) AND a.`CalendarDate` >= ? AND a.`CalendarDate` <= ? AND a.`CalendarType`=? ' . $andWebID . ' ORDER BY a.`CalendarDate`';
    $result = Utility::query($sql, 'sss', [$start, $end, 'all']) or Utility::web_error($sql, __FILE__, __LINE__);
    $myEvents = [];
    $powerCache = [];
    $i = 0;
    while (list($ID, $Title, $toCal, $EventWebID, $CateID) = $xoopsDB->fetchRow($result)) {
        if (!isset($powerCache[$EventWebID])) {
            $powerCache[$EventWebID] = new \XoopsModules\Tad_web\Power($EventWebID);
        }
        if (!tad_web_event_can_read($powerCache[$EventWebID], 'CalendarID', $ID, $CateID, 'calendar', $EventWebID)) {
            continue;
        }
        $toCal = userTimeToServerTime(strtotime($toCal));

        $myEvents[$i]['id'] = $ID;
        $myEvents[$i]['title'] = $Title;
        $myEvents[$i]['url'] = XOOPS_URL . "/modules/tad_web/calendar.php?WebID=$EventWebID&CalendarID={$ID}";
        $myEvents[$i]['start'] = date('Y-m-d', $toCal);
        $myEvents[$i]['allDay'] = true;
        $myEvents[$i]['className'] = 'fc-event';
        $myEvents[$i]['color'] = '#AA1D1D';
        $i++;
    }

    return $myEvents;
}

//抓取子站行事曆事件
function get_web_event($start, $end, $WebID)
{
    global $xoopsDB;

    $andWebID = empty($WebID) ? '' : 'AND a.`WebID`=' . (int) $WebID;

    $sql = 'SELECT a.`CalendarID`, a.`CalendarName`, a.`CalendarDate`, a.`WebID`, a.`CateID` FROM `' . $xoopsDB->prefix('tad_web_calendar') . '` AS a JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` LEFT JOIN `' . $xoopsDB->prefix('tad_web_cate') . '` AS c ON a.`CateID`=c.`CateID` WHERE b.`WebEnable`=\'1\' AND (c.`CateEnable`=\'1\' OR a.`CateID`=0) AND a.`CalendarDate` >= ? AND a.`CalendarDate` <= ? ' . $andWebID . ' AND a.`CalendarType`!=? ORDER BY a.`CalendarDate`';
    $result = Utility::query($sql, 'sss', [$start, $end, 'all']) or Utility::web_error($sql, __FILE__, __LINE__);

    $myEvents = [];
    $powerCache = [];
    $i = 0;
    while (list($ID, $Title, $toCal, $EventWebID, $CateID) = $xoopsDB->fetchRow($result)) {
        if (!isset($powerCache[$EventWebID])) {
            $powerCache[$EventWebID] = new \XoopsModules\Tad_web\Power($EventWebID);
        }
        if (!tad_web_event_can_read($powerCache[$EventWebID], 'CalendarID', $ID, $CateID, 'calendar', $EventWebID)) {
            continue;
        }
        $toCal = userTimeToServerTime(strtotime($toCal));

        $myEvents[$i]['id'] = $ID;
        $myEvents[$i]['title'] = $Title;
        $myEvents[$i]['url'] = XOOPS_URL . "/modules/tad_web/calendar.php?WebID=$EventWebID&CalendarID={$ID}";
        $myEvents[$i]['start'] = date('Y-m-d', $toCal);
        $myEvents[$i]['allDay'] = true;
        $myEvents[$i]['className'] = 'fc-event';
        $myEvents[$i]['color'] = '#1990EA';
        $i++;
    }

    return $myEvents;
}
