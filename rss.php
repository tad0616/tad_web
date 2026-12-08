<?php
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$plugin = 'news';
require_once __DIR__ . '/plugin_header.php';
require_once XOOPS_ROOT_PATH . '/header.php';
/*-----------function區--------------*/

$all_news = $tad_web_news->list_all('', 50, 'return');
// die(var_export($all_news['main_data']));
$item = '';
foreach ($all_news['main_data'] as $key => $news) {
    # code...

    $news['NewsTitle'] = htmlspecialchars($news['NewsTitle']);
    $news['NewsDate'] = date('r', strtotime($news['NewsDate']));
    $news['NewsContent'] = htmlspecialchars($news['NewsContent']);

    $item .= '
      <item>
        <guid>' . XOOPS_URL . "/modules/tad_web/news.php?WebID={$news['WebID']}&amp;NewsID={$news['NewsID']}</guid>
        <title>{$news['NewsTitle']}</title>
        <link>" . XOOPS_URL . "/modules/tad_web/news.php?WebID={$news['WebID']}&amp;NewsID={$news['NewsID']}</link>
        <pubDate>{$news['NewsDate']}</pubDate>
        <description>{$news['NewsContent']}</description>
      </item>
      ";
}
$safeWebTitle = htmlspecialchars((string) $WebTitle, ENT_XML1 | ENT_QUOTES, 'UTF-8');
header('Content-type: application/rss+xml; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

echo '<?xml version="1.0" encoding="UTF-8" ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">

  <channel>
    <atom:link href="' . XOOPS_URL . "/modules/tad_web/rss.php?WebID={$WebID}\" rel=\"self\" type=\"application/rss+xml\" />
    <title>{$safeWebTitle}</title>
    <link>" . XOOPS_URL . "/modules/tad_web/index.php?WebID={$WebID}</link>
    <description>{$safeWebTitle}</description>
    <lastBuildDate>" . date('r') . "</lastBuildDate>
    {$item}
  </channel>
</rss>
";
