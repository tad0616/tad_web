# 工作交接

## 目標
- 依 `MODULE-CHECK.md` 逐項修補並實測 `tad_web` 2.4（尚未釋出），每項修完由使用者決定是否 commit。

## 已完成
- 已 commit：MC-022（11a89df）、MC-023（9eacb03）、MC-025（b5b364c）。
- 已修正、實測，**尚未 commit**：MC-007（家長密碼雜湊）、MC-046（家長儲存空白頁）、MC-036（移除 Guzzle 改 cURL，刪除 `vendor/` 114 檔）、MC-040（`release_date` 改 `/`）。README 2.4 記到第 60 條。驗證細節見 `MODULE-CHECK.md` 各筆紀錄。
- 測試後已還原：除錯模式 0、SMTP 主機 `127.0.0.1:1`、WebID=2 家長功能 `mem_parents=0`。

## 下一步（照優先順序）
1. 使用者 commit：工作區混有四個問題。建議兩個 commit：MC-007＋MC-046（`plugins/aboutus/class.php` 兩者同檔）；MC-036＋MC-040。README 第 57、59 條屬前者，第 58、60 條屬後者（同檔）。
2. MC-037（utf8mb4）、MC-045（零日期改 NULL，使用者已選方案 C）：需使用者提供正式站（含 EZCLASS）MySQL 版本、sql_mode、子網站數與最大表筆數，再決定一次轉換／分批／手動轉換程式。兩者都是 33 表 `ALTER` 重建，注意更新逾時與 MySQL 5.6 索引長度上限。
3. MC-044 已 commit（c8f641d）但仍在「目前問題清單」，可移到已結案。
4. 兩個佈景 repo（`for_tad_web_theme`、`_2`）的 `<title>` 跳脫修改仍未提交，待使用者決定。
5. 正式釋出前提醒：正式站需執行「更新模組」（更新樣板、清 `web_blocks*.json`、補索引、轉家長密碼；家長多的站可能需更新兩次以上）。

## 已做的決策
- 明顯錯誤直接修並記入稽核紀錄；範圍外問題另開編號。
- 外掛 `plugins/*/mysql.sql` 一律與 `sql/mysql.sql` 同步（用 scratchpad 腳本擷取同名 CREATE TABLE）；`chk_sql_install()`／`chk_sql_update()` 建表分支永遠執行不到，未修。
- 新索引／資料轉換放在 `fix_sql_tables()` 早退之後、EZCLASS 判斷之外（`add_query_indexes()`、`hash_parent_passwords()`）。
- 冗餘單欄 `WebID` 索引保留（`fix_sql_tables()` 對舊站會補回）。
- MC-007：只雜湊家長密碼，學生密碼維持老師可見；忘記密碼寄 8 碼新密碼，寄信成功才換密碼，不加生日驗證；登入遇明文以 `hash_equals` 比對成功即改存雜湊；轉換有 20 秒時間預算（PHP 8.4 bcrypt 每筆約 180ms）；密碼比對改為區分大小寫。
- MC-067：「由學生上傳，並於截止日後公開」的作品，截止前學生（包括小幫手）只看得到自己交的檔案，家長只看得到自己孩子交的，發布作品時附上的檔案都看得到。由 `function.php` 的 `tad_web_works_files()` 決定，作品頁、編輯表單與下載共用。
- MC-077：清除快取後的第一個請求，XOOPS 不會載入各模組的 `preloads/`（自動載入檔、班級佈景的切換、tadtools 註冊的樣板函式都在裡面）。前台頁面由 `header.php` 轉到同一個網址重新連一次；送出表單與外掛子目錄的進入點不轉址，由 `function.php` 開頭自行載入 tadtools、tad_web 與 tad_login 的類別，之後若用到其他模組的類別，也要在這裡補上。
- MC-075：「本站管理員」區塊只列出老師和共同管理員的姓名，訪客也看得到，不可加入登入帳號與電子郵件。老師優先用網站設定的姓名（`WebOwner`），共同管理員用會員資料的姓名；姓名空白，或填的就是登入帳號、電子郵件時不列出。
- MC-036：不升級 Guzzle 7（`community`、`tad_gphotos` 內含 Guzzle 6，混載會衝突），改 cURL 並鎖定已驗證 IP。

## 試過但行不通的方法
- Git Bash `sed -i` 會改壞 CRLF → 用 PHP 腳本或 Edit；改前先 `file` 看換行（`class/Update.php`、`xoops_version.php` 本來就是 LF）。
- 頁面顯示舊區塊 → 只有訪客的區塊有暫存（最多 10 分鐘），刪 `C:/Users/tad/tn/UniServerZ/xoops_data/tad_web/<WebID>/web_blocks_guest.json`；RSS 區塊另存 `web_blocks_rss.json`；已登入者的區塊每次即時產生；區塊函式不可把目前的網址或標頭放進內容（訪客共用同一份），需要時寫在樣板；外掛設定快取在 `.../<WebID>/<plugin>/setup_values.json`。
- `git stash` 比對前後 → PHP opcache 約 4 秒才生效（`ping -n 5`）。
- PHP CLI 載入 XOOPS：需設 `$_SERVER['SCRIPT_FILENAME']` 為模組內路徑再 `require mainfile.php`，必要時補 `include/common.php`。
- 語系字串給 `sprintf()` 用時 `%` 要寫 `%%`（原忘記密碼信因 `150%;` 在 PHP 8 直接出錯）。
- 本機 sql_mode 為 `NO_ENGINE_SUBSTITUTION`，strict 問題測不到 → 用暫用資料庫 `tw_strict_test` 設 session sql_mode 重現。

## 長期有效的知識
- 模組指引：`AGENTS.md`；網站層規範：`../../CLAUDE.md`；問題清單：`MODULE-CHECK.md`（下一個編號 MC-047）。
- 本機環境見記憶 `local-test-env`；除錯模式 `xx_config` conf_id=13、SMTP 主機 conf_id=65，測完還原。
- 寄信測試：暫改 conf_id=65 為 `127.0.0.1:2525` 並執行簡易 SMTP 收信腳本（原在 scratchpad，重開後遺失，需重寫）。
- 暫用資料庫：`tw_strict_test`（含 50 萬筆 EXPLAIN 測試資料）、`tw_plugin_test`、`tw_install_test`，可保留。
- 測試資料：家長 ParentID=1 密碼 newpass1（含照片 files_sn 105）、ParentID=4（dad，未啟用，dadpass1）、MemID=999 的 40 筆批次家長；活動 ActionID=14（真實相簿 10 張，來源 ActionID=9）；學生 xss_stu（MemID 2、WebID 6）。
