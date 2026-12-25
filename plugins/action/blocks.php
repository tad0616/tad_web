<?php
use XoopsModules\Tadtools\FancyBox;
use XoopsModules\Tadtools\ResponsiveSlides;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_web\Power;
use XoopsModules\Tad_web\Tools as TadWebTools;

//活動剪影
function list_action($WebID, $config = [])
{
    global $xoopsDB, $xoopsTpl;
    if (empty($WebID)) {
        return;
    }
    require_once __DIR__ . '/class.php';

    $tad_web_action = new tad_web_action($WebID);

    $block = $tad_web_action->list_all('', $config['limit'], 'return');

    return $block;
}

//活動剪影秀
function action_slide($WebID, $config = [])
{
    global $xoopsDB;
    require_once __DIR__ . '/class.php';
    $power          = new Power($WebID);
    $tad_web_action = new tad_web_action($WebID);

    if (is_array($config)) {
        if ($config['action_id'] == 'latest') {
            $order = "ORDER BY `ActionDate` DESC";
        } elseif (is_numeric($config['action_id'])) {
            $order = "AND `ActionID`='{$config['action_id']}'";
        } else {
            $order = "ORDER BY RAND()";
        }
    } else {
        $order = "ORDER BY RAND()";
    }

    $sql    = 'SELECT `ActionName`, `ActionID`, `gphoto_link`, `CateID` FROM `' . $xoopsDB->prefix('tad_web_action') . '` WHERE `WebID`= ? ' . $order;
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($ActionName, $ActionID, $gphoto_link, $CateID) = $xoopsDB->fetchRow($result)) {
        //檢查相簿與所屬分類的權限
        $the_power = $power->check_power('read', 'ActionID', $ActionID) && $power->check_power('read', 'CateID', $CateID, 'action');
        if (!$the_power) {
            continue;
        }
        break;
    }

    if (empty($ActionID)) {
        $block['main_data'] = $block['ActionID'] = $block['ActionName'] = '';

        return $block;
    }
    $slide_images = '';

    $ResponsiveSlides = new ResponsiveSlides(120, false);
    $i                = 1;
    if ($gphoto_link != '') {
        list($url, $key) = explode('?key=', $gphoto_link);
        $photos          = $tad_web_action->tad_gphotos_list($ActionID, $url, $key);
        foreach ($photos as $pic) {
            // ResponsiveSlides 不跳脫輸出，網址先過濾並跳脫
            $image_url = htmlspecialchars(tad_web_safe_url($pic['image_url']), ENT_QUOTES, 'UTF-8');
            if ('' === $image_url) {
                continue;
            }
            $ResponsiveSlides->add_content($i, '', '', $image_url, '', XOOPS_URL . "/modules/tad_web/action.php?WebID={$WebID}&amp;ActionID={$ActionID}");
            $i++;
        }
    } else {
        foreach (TadWebTools::images($WebID, 'ActionID', $ActionID) as $pic) {
            $description = $pic->description === $pic->originalName ? '' : $pic->description;
            // ResponsiveSlides 不跳脫輸出，說明與網址先跳脫
            $ResponsiveSlides->add_content($i, htmlspecialchars($description, ENT_QUOTES, 'UTF-8'), '', htmlspecialchars($pic->url(), ENT_QUOTES, 'UTF-8'), '', XOOPS_URL . "/modules/tad_web/action.php?WebID={$WebID}&amp;ActionID={$ActionID}");
            $i++;
        }

    }

    $slide_images = $ResponsiveSlides->render();

    $block['main_data']  = $slide_images;
    $block['ActionID']   = $ActionID;
    $block['ActionName'] = $ActionName;

    return $block;
}

//活動相片
function action_photos($WebID, $config = [])
{
    global $xoopsDB;
    require_once __DIR__ . '/class.php';
    $power          = new Power($WebID);
    $tad_web_action = new tad_web_action($WebID);
    // Utility::dd($config);

    if ($config['action_id'] == 'latest') {
        $order = "ORDER BY `ActionDate` DESC";
    } elseif (is_numeric($config['action_id'])) {
        $order = "AND `ActionID`='{$config['action_id']}'";
    } else {
        $order = "ORDER BY RAND()";
    }

    $sql    = 'SELECT `ActionName`, `ActionID`, `gphoto_link`, `CateID` FROM `' . $xoopsDB->prefix('tad_web_action') . '` WHERE `WebID` =? ' . $order;
    $result = Utility::query($sql, 'i', [$WebID]) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($ActionName, $ActionID, $gphoto_link, $CateID) = $xoopsDB->fetchRow($result)) {
        //檢查相簿與所屬分類的權限
        $the_power = $power->check_power('read', 'ActionID', $ActionID) && $power->check_power('read', 'CateID', $CateID, 'action');
        if (!$the_power) {
            continue;
        }
        break;
    }

    if (empty($ActionID)) {
        $block['main_data'] = $block['ActionID'] = $block['ActionName'] = '';

        return $block;
    }

    $limit = (int) $config['limit'];

    $i = 1;
    if ($gphoto_link != '') {
        list($url, $key) = explode('?key=', $gphoto_link);
        $photos          = $tad_web_action->tad_gphotos_list($ActionID, $url, $key);
    } else {
        $photos = TadWebTools::images($WebID, 'ActionID', $ActionID);
    }

    $fancybox = new FancyBox('.fancybox_ActionID', 640, 480);
    $fancybox->render(false, null, false);
    if ($config['order'] == 'rand') {
        shuffle($photos);
    }

    $action_photos = '<ul>';
    foreach ($photos as $pic) {
        if ($gphoto_link != '') {
            $image_url  = tad_web_safe_url($pic['image_url']);
            if ('' === $image_url) {
                continue;
            }
            $image_link = '<a href="' . htmlspecialchars((string) $pic['image_link'], ENT_QUOTES, 'UTF-8') . '" target="_blank">' . _MD_TCW_ACTION_VIEW_ORIGINAL_IMAGE . '</a>';
        } else {
            $image_url  = $pic->url();
            $image_link = '';
        }
        $image_url = htmlspecialchars((string) $image_url, ENT_QUOTES, 'UTF-8');
        $action_photos .= '
        <li style="width:120px;height:180px;float:left;list-style:none;margin-right:6px;">
        <a href="' . $image_url . '?type=.jpg" class="thumbnail fancybox_ActionID" rel="ActionID_' . $ActionID . '" style="display:inline-block; width: 120px; height: 120px; overflow: hidden; background-color: #cfcfcf; background-size: cover;border-radius: 5px; background-image: url(&quot;' . $image_url . '&quot;); background-repeat: no-repeat; background-position: center center; margin-bottom: 4px;">&nbsp;</a>
        ' . $image_link . '
        </li>';
        $i++;
        if ($limit > 0 and $i > $limit) {
            break;
        }
    }
    $action_photos .= '</ul>
    <div style="clear:both;"></div>';

    $block['main_data']  = $action_photos;
    $block['ActionID']   = $ActionID;
    $block['ActionName'] = $ActionName;

    return $block;
}
