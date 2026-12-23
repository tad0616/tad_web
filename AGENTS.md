# tad_web（多人網頁系統）開發指引

## 模組概述

- 用途：XOOPS 多人網頁系統（班級網頁或個人子網站平台），依 `WebID` 區分各子網站，透過 `plugins/` 外掛架構提供多項獨立功能。
- 重要入口與目錄：
  - 模組定義與安裝更新：`xoops_version.php`、`sql/mysql.sql`、`include/onInstall.php`、`include/onUpdate.php`、`include/onUninstall.php`、`class/Update.php`
  - 前台入口與共用層：`index.php`、`home.php`、`header.php`、`footer.php`、`function.php`、`interface.php`、`plugin_header.php`，各外掛對應入口（`aboutus.php`、`account.php`、`action.php`、`calendar.php`、`discuss.php`、`files.php`、`homework.php`、`link.php`、`news.php`、`page.php`、`schedule.php`、`video.php`、`works.php`）與設定／AJAX 入口（`config.php`、`block.php`、`cate.php`、`assistant.php`、`setup.php`、`search.php`、`tag.php`、`ajax.php`、`config_ajax.php`、`link_ajax.php`）
  - 外掛目錄：`plugins/`（共 14 個：`aboutus`、`account`、`action`、`calendar`、`discuss`、`files`、`homework`、`link`、`news`、`page`、`schedule`、`system`、`video`、`works`），各外掛包含 `class.php`、`blocks.php`、`config.php`、`config_blocks.php`、`mysql.sql`、`onUpdate.php`、`tpls/`、`langs/` 等
  - 後台管理：`admin/main.php`、`admin/cate.php`、`admin/setup.php`、`admin/disk.php`、`admin/schedule.php`、`admin/notice.php`、`admin/menu.php`
  - 類別與預載：`class/`（命名空間 `XoopsModules\Tad_web`，由 `preloads/autoloader.php` 載入，含 `Tools.php`、`Power.php`、`WebCate.php`、`Tags.php`、`Helper.php`、`Crawler.php`、`Update.php`）、`preloads/core.php`（依 `WebID` 自動切換子網站佈景主題）
  - 區塊、樣板與語系：`blocks/`、`templates/`（含 `blocks/`）、`language/`（`tchinese_utf8`、`english`）

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組定義、資料表與設定 | `xoops_version.php`、`sql/mysql.sql` |
| 前台載入順序與 `WebID` 環境 | `header.php`、`plugin_header.php`、`function.php` |
| 子網站佈景切換與自動載入 | `preloads/core.php`、`preloads/autoloader.php` |
| 新增或修改外掛功能 | `plugins/<plugin>/class.php`、`plugins/<plugin>/config.php`、`plugins/<plugin>/tpls/` |
| 模組升級與資料表異動 | `include/onUpdate.php`、`class/Update.php`、`plugins/<plugin>/onUpdate.php` |
| 歷史異動與版本格式 | `README` |

## 編碼慣例

- 前台頁面在載入 `function.php` 前須先取得 `$WebID`（`header.php` 已處理；`function.php` 相依 `$WebID`）。
- 外掛入口統一經由 `plugin_header.php` 載入 `plugins/{$plugin}/class.php` 並建立 `tad_web_{$plugin}` 物件；未啟用外掛時自動切換為 `tad_web_unable.tpl`。
- 子網站設定與選單快取會寫入 `uploads/tad_web/{$WebID}/`（如 `web_config.php`、`menu_var.php`），外掛與區塊清單快取存於 `XOOPS_VAR_PATH . '/tad_web'`；異動設定或外掛結構時須確認快取更新機制。
- `include/onUpdate.php` 含有 `_IS_EZCLASS`（`https://class.tn.edu.tw`）分支判斷；調整升級流程時須確認一般站與 EZCLASS 的行為差異，外掛資料表異動須同步檢查 `plugins/<plugin>/mysql.sql` 與 `plugins/<plugin>/onUpdate.php`。
- 資料庫查詢沿用 `tadtools` 的 `XoopsModules\Tadtools\Utility::query()` 參數化寫法搭配 `Utility::web_error()`。

## 驗證

- 語法檢查：修改 PHP 後依 `../../CLAUDE.md` 使用本機 PHP 8.3 與 8.5 執行 `php -l <檔案路徑>`，確認輸出 `No syntax errors detected`。
- 頁面驗證：開啟 `http://localhost/modules/tad_web/`（總覽頁）、任一子網站 `http://localhost/modules/tad_web/index.php?WebID=<id>`（確認佈景切換與外掛頁面）及後台 `http://localhost/modules/tad_web/admin/main.php`，確認無 PHP 錯誤或 Smarty 警告。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
