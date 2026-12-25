<?php
use XoopsModules\Tadtools\Utility;

function list_news($WebID, $config = [])
{
    if (empty($WebID)) {
        return;
    }
    require_once __DIR__ . '/class.php';

    $tad_web_news = new tad_web_news($WebID);

    $block = $tad_web_news->list_all('', $config['limit'], 'return');

    return $block;
}

//取得 RSS 內容。資料來自外部網站，成功時暫存 1 小時、失敗時暫存 10 分鐘，不要每次開啟網頁都連線
function get_news_rss($WebID, $feedUrl)
{
    if (empty($feedUrl)) {
        return false;
    }
    $cache_file = XOOPS_VAR_PATH . '/tad_web/' . (int) $WebID . '/web_blocks_rss.json';
    $cache      = is_file($cache_file) ? json_decode((string) file_get_contents($cache_file), true) : [];
    $cache      = is_array($cache) ? $cache : [];
    $key        = md5((string) $feedUrl);
    if (isset($cache[$key]) && $cache[$key]['expire'] > time()) {
        return $cache[$key]['data'];
    }

    // feed2json.org API URL
    $apiUrl = 'https://feed2json.org/convert?url=' . urlencode((string) $feedUrl);

    // 使用 file_get_contents() 獲取 feed 內容，最多等 5 秒
    $context  = stream_context_create(['http' => ['timeout' => 5]]);
    $response = @file_get_contents($apiUrl, false, $context);
    $feedData = false === $response ? false : json_decode($response, true);
    if (is_array($feedData) && is_array($feedData['items'] ?? null)) {
        // 只留下區塊會用到的欄位
        $cols = array_flip(['title', 'url', 'summary', 'date_published']);
        foreach ($feedData['items'] as $k => $news) {
            $feedData['items'][$k] = array_intersect_key((array) $news, $cols);
        }
    } else {
        $feedData = false;
    }

    $cache[$key] = ['expire' => time() + ($feedData ? 3600 : 600), 'data' => $feedData];
    Utility::mk_dir(dirname($cache_file));
    file_put_contents($cache_file, json_encode($cache, 256), LOCK_EX);

    return $feedData;
}

function news_rss($WebID, $config = [])
{
    $feedData = get_news_rss($WebID, $config['feed_url'] ?? '');

    if ($feedData !== false) {
        $feedData['news_url'] = str_replace('index.php', 'news.php', (string) ($feedData['home_page_url'] ?? ''));
        $feedData['news_url'] = preg_match('/^https?:\/\/[^\s"\'<>]+$/i', $feedData['news_url']) ? $feedData['news_url'] : '';
        $feedData['title'] = html_entity_decode((string) ($feedData['title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $i = 0;
        foreach ($feedData['items'] as $k => $news) {
            if ($i >= 10) {
                break;
            } else {
                $i++;
            }
            $feedData['items'][$k]['pubDate'] = empty($news['date_published']) ? '' : date('Y-m-d', strtotime($news['date_published']));
            $feedData['items'][$k]['title'] = xoops_substr(html_entity_decode((string) ($news['title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 0, 60);
            $feedData['items'][$k]['url'] = preg_match('/^https?:\/\/[^\s"\'<>]+$/i', (string) ($news['url'] ?? '')) ? $news['url'] : '';
            $feedData['items'][$k]['summary'] = xoops_substr(html_entity_decode(strip_tags((string) ($news['summary'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 0, 180);
        }
    }

    $block['main_data'] = $feedData;
    $block['WebID'] = $WebID;
    $block['config'] = $config;

    return $block;
}
