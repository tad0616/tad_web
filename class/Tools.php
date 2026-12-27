<?php

namespace XoopsModules\Tad_web;

use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\TadFiles\UploadException;
use XoopsModules\Tadtools\Utility;

class Tools
{
    // 照片與背景圖可用的格式
    const IMAGE_EXTS = 'jpg;jpeg;png;gif;webp';

    // 上次儲存附件時，不符規定的檔案說明（已跳脫），由各頁在儲存完成後顯示
    public static $file_error = '';

    // 子網站的附件工具。$plugin 為處理下載的外掛，未指定時由目前頁面處理
    public static function files($WebID, $plugin = '')
    {
        self::chk_tadtools();
        $WebID = (int) $WebID;

        return TadFiles::module(
            'tad_web',
            "/{$WebID}",
            guests: self::is_web_member($WebID),
            downloadPage: '' === $plugin ? '' : XOOPS_URL . "/modules/tad_web/{$plugin}.php?WebID={$WebID}"
        );
    }

    // 子網站的背景（bg）、標題圖（head）、logo 等圖片，各有自己的目錄
    public static function img_files($WebID, $kind)
    {
        self::chk_tadtools();

        return TadFiles::module('tad_web', '/' . (int) $WebID . "/{$kind}", '', '', '/thumbs');
    }

    // 確認 TadFiles 是否可用（未透過 preload 載入時補載入 tadtools autoloader）
    private static function has_tadfiles(): bool
    {
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }

        return class_exists(TadFiles::class);
    }

    // TadTools 版本不足時提示升級
    private static function chk_tadtools()
    {
        if (!self::has_tadfiles()) {
            xoops_loadLanguage('main', 'tad_web');
            redirect_header(XOOPS_URL . '/', 5, _MD_TCW_NEED_TADTOOLS);
        }
    }

    // 目前是否以此網站的學生或家長身分登入（不是 XOOPS 會員，儲存與刪除自己的附件時要放行）
    public static function is_web_member($WebID)
    {
        return !empty($_SESSION['LoginWebID']) && (int) $_SESSION['LoginWebID'] === (int) $WebID
            && (!empty($_SESSION['LoginMemID']) || !empty($_SESSION['LoginParentID']));
    }

    // 儲存表單的附件；有檔案不符規定時，其他檔案仍會存入。$options 為 saveForm() 的其他參數，例如 maxWidth: 800
    public static function save_files($item, $field = 'upfile', ...$options)
    {
        try {
            return $item->saveForm($field, ...$options);
        } catch (UploadException $e) {
            self::$file_error = TadFiles::escape($e->getMessage());
            return $e->result;
        } catch (TadFilesException $e) {
            self::$file_error = TadFiles::escape($e->getMessage());
            return null;
        }
    }

    // 區塊用：取得某筆資料的圖片，TadTools 版本不足時不顯示
    public static function images($WebID, $col_name, $col_sn)
    {
        return self::has_tadfiles() ? self::files($WebID)->item($col_name, $col_sn)->files(kind: 'img') : [];
    }

    // 列表用：一次取得各筆資料第一張圖的縮圖網址。$webs 為「資料編號 => 所屬網站」，沒有圖片的資料不會列出
    public static function thumbs($col_name, array $webs)
    {
        $thumbs = [];
        // 區塊也會用到，TadTools 版本不足時不顯示圖片即可
        if (!self::has_tadfiles()) {
            return $thumbs;
        }
        foreach (array_unique($webs) as $WebID) {
            foreach (self::files($WebID)->items($col_name, array_keys($webs, $WebID))->first() as $col_sn => $file) {
                $thumbs[$col_sn] = $file->thumbUrl();
            }
        }

        return $thumbs;
    }

    public static function get_web_config($ConfigName = null, $defWebID = null, $from = 'file')
    {
        global $xoopsDB;
        $ConfigValues = [];
        if (null !== $defWebID) {
            if ('file' !== $from) {
                $sql               = 'SELECT `ConfigValue` FROM `' . $xoopsDB->prefix('tad_web_config') . '` WHERE `ConfigName` =? AND `WebID` =?';
                $result            = Utility::query($sql, 'si', [$ConfigName, $defWebID]) or Utility::web_error($sql, __FILE__, __LINE__);
                list($ConfigValue) = $xoopsDB->fetchRow($result);
                return $ConfigValue;
            }

            $file = XOOPS_ROOT_PATH . "/uploads/tad_web/{$defWebID}/web_config.php";
            if (file_exists($file)) {
                require $file;
            } else {
                $content = "<?php\n";
                $sql     = 'SELECT `ConfigName`,`ConfigValue` FROM `' . $xoopsDB->prefix('tad_web_config') . '` WHERE `WebID`=?';
                $result  = Utility::query($sql, 'i', [$defWebID]) or Utility::web_error($sql, __FILE__, __LINE__);
                while (list($ConfigName, $ConfigValue) = $xoopsDB->fetchRow($result)) {
                    $web_config[$ConfigName] = $ConfigValue;
                    $configName              = var_export((string) $ConfigName, true);
                    $configValue             = var_export((string) $ConfigValue, true);
                    $content .= "\$web_config[$configName] = $configValue;\n";
                }
                Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_web/{$defWebID}/");
                file_put_contents($file, $content);
            }

            if (isset($web_config[$ConfigName])) {
                return $web_config[$ConfigName];
            }
        } else {
            $sql    = 'SELECT `WebID`,`ConfigValue` FROM `' . $xoopsDB->prefix('tad_web_config') . '` WHERE `ConfigName`=?';
            $result = Utility::query($sql, 's', [$ConfigName]) or Utility::web_error($sql, __FILE__, __LINE__);

            while (list($WebID, $ConfigValue) = $xoopsDB->fetchRow($result)) {
                $ConfigValues[$WebID] = $ConfigValue;
            }

            return $ConfigValues;
        }
    }

    public static function MyWebID($WebEnable = '1')
    {
        global $xoopsUser, $xoopsDB;
        $MyWebs = [];
        if ($xoopsUser) {
            if (!isset($_SESSION['MyWebs'][$WebEnable])) {
                $uid          = $xoopsUser->uid();
                $andWebEnable = 'all' === $WebEnable ? '' : "AND `WebEnable`='{$WebEnable}'";
                $sql          = 'SELECT `WebID` FROM `' . $xoopsDB->prefix('tad_web') . '` WHERE `WebOwnerUid` =? ' . $andWebEnable;
                $result       = Utility::query($sql, 'i', [$uid]) or Utility::web_error($sql, __FILE__, __LINE__);

                while (list($WebID) = $xoopsDB->fetchRow($result)) {
                    $MyWebs[$WebID] = (int) $WebID;
                }

                $andWebEnable = 'all' === $WebEnable ? '' : "and b.`WebEnable`='{$WebEnable}'";
                $sql          = 'SELECT a.`WebID` FROM `' . $xoopsDB->prefix('tad_web_roles') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_web') . '` AS b ON a.`WebID`=b.`WebID` WHERE a.`uid`=? ' . $andWebEnable;
                $result       = Utility::query($sql, 'i', [$uid]) or Utility::web_error($sql, __FILE__, __LINE__);
                while (list($WebID) = $xoopsDB->fetchRow($result)) {
                    $MyWebs[$WebID] = (int) $WebID;
                }
                $_SESSION['MyWebs'][$WebEnable] = $MyWebs;
            }
            return $_SESSION['MyWebs'][$WebEnable] ?? null;
        }
        return $MyWebs;
    }

}
