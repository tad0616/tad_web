<?php
require_once __DIR__ . '/header.php';

header('Content-Type: application/json; charset=utf-8');

if (!is_object($xoopsUser)) {
    http_response_code(403);
    echo json_encode(['title' => '', 'description' => '']);
    exit;
}

$date['metaTags']['description']['value'] = $date['title'] = '';
$targetUrl = isset($_POST['url']) ? trim((string) $_POST['url']) : '';
if ($targetUrl !== '' && isSafePublicUrl($targetUrl)) {
    $date = getUrlData($targetUrl);
    $web['title'] = is_array($date) ? ($date['title'] ?? '') : '';
    $web['description'] = is_array($date) ? ($date['metaTags']['description']['value'] ?? '') : '';
    echo json_encode($web);
} else {
    echo json_encode(['title' => '', 'description' => '']);
}

function isSafePublicUrl($url)
{
    return false !== resolveSafePublicIp($url);
}

// 驗證網址並回傳一個已確認為公網的 IP；不安全時回傳 false
function resolveSafePublicIp($url)
{
    if (!is_string($url) || $url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
        return false;
    }
    $scheme = strtolower($parts['scheme']);
    if (!in_array($scheme, ['http', 'https'], true)) {
        return false;
    }
    $host = $parts['host'];
    $ips  = [];
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        $ips[] = $host;
    } else {
        $records = @gethostbynamel($host);
        if (is_array($records)) {
            $ips = array_merge($ips, $records);
        }
        if (function_exists('dns_get_record')) {
            $aaaa = @dns_get_record($host, DNS_AAAA);
            if (is_array($aaaa)) {
                foreach ($aaaa as $rec) {
                    if (!empty($rec['ipv6'])) {
                        $ips[] = $rec['ipv6'];
                    }
                }
            }
        }
    }
    if (empty($ips)) {
        return false;
    }
    foreach ($ips as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }
    }
    return $ips[0];
}

function getUrlData($url)
{
    $result = false;
    $contents = getUrlContents($url);
    if (isset($contents) && is_string($contents)) {
        $title = null;
        $metaTags = null;
        preg_match('/<title>([^>]*)<\/title>/si', $contents, $match);
        if (isset($match) && is_array($match) && count($match) > 0) {
            $title = strip_tags($match[1]);
        }
        preg_match_all('/<[\s]*meta[\s]*name="?' . '([^>"]*)"?[\s]*' . 'content="?([^>"]*)"?[\s]*[\/]?[\s]*>/si', $contents, $match);
        if (isset($match) && is_array($match) && 3 == count($match)) {
            $originals = $match[0];
            $names = $match[1];
            $values = $match[2];
            if (count($originals) == count($names) && count($names) == count($values)) {
                $metaTags = [];
                for ($i = 0, $limiti = count($names); $i < $limiti; $i++) {
                    $metaTags[$names[$i]] = [
                        'html' => htmlentities($originals[$i]),
                        'value' => $values[$i],
                    ];
                }
            }
        }
        $result = [
            'title' => $title,
            'metaTags' => $metaTags,
        ];
    }
    //die(var_export($result));
    return $result;
}

function getUrlContents($url, $maximumRedirections = 2, $currentRedirection = 0)
{
    $ip = resolveSafePublicIp($url);
    if (false === $ip) {
        return false;
    }
    // 將連線固定在剛驗證過的 IP，避免 DNS rebinding 於驗證後改指向內網；
    // 以 Host 標頭與 SSL peer_name 保留原主機名稱，憑證仍依原主機名稱驗證
    $parts  = parse_url($url);
    $scheme = strtolower($parts['scheme']);
    $host   = $parts['host'];
    $port   = isset($parts['port']) ? (int) $parts['port'] : ('https' === $scheme ? 443 : 80);
    $pinIp  = (false !== strpos($ip, ':')) ? "[{$ip}]" : $ip;
    $path   = (isset($parts['path']) && '' !== $parts['path']) ? $parts['path'] : '/';
    $query  = isset($parts['query']) ? '?' . $parts['query'] : '';
    $hostHeader = isset($parts['port']) ? "{$host}:{$port}" : $host;
    $pinnedUrl  = "{$scheme}://{$pinIp}:{$port}{$path}{$query}";

    $context = stream_context_create([
        'http' => [
            'method'          => 'GET',
            'timeout'         => 5,
            'follow_location' => 0,
            'max_redirects'   => 0,
            'user_agent'      => 'Mozilla/5.0 (compatible; tad_web)',
            'header'          => "Host: {$hostHeader}\r\n",
        ],
        'ssl'  => [
            'peer_name'   => trim($host, '[]'),
            'verify_peer' => true,
        ],
    ]);
    $contents = @file_get_contents($pinnedUrl, false, $context, 0, 524288);
    // Check if we need to go somewhere else
    if (isset($contents) && is_string($contents)) {
        preg_match_all('/<[\s]*meta[\s]*http-equiv="?REFRESH"?' . '[\s]*content="?[0-9]*;[\s]*URL[\s]*=[\s]*([^>"]*)"?' . '[\s]*[\/]?[\s]*>/si', $contents, $match);
        if (isset($match) && is_array($match) && 2 == count($match) && 1 == count($match[1])) {
            if ($currentRedirection < $maximumRedirections && isSafePublicUrl($match[1][0])) {
                return getUrlContents($match[1][0], $maximumRedirections, ++$currentRedirection);
            }
            return false;
        }
    }

    return $contents;
}

//檢查必要函數
function chk_function()
{
    $main = '';
    if (!function_exists('curl_init')) {
        $main .= "<div style='color:red;'>" . sprintf(_MI_TADLINK_NO_FUNCTION, 'curl_init') . '</div>';
    } else {
        $main .= "<div style='color:blue;'>" . sprintf(_MI_TADLINK_FUNCTION_OK, 'curl_init') . '</div>';
    }

    if (!function_exists('file_get_contents')) {
        $main .= "<div style='color:red;'>" . sprintf(_MI_TADLINK_NO_FUNCTION, 'file_get_contents') . '</div>';
    } else {
        $main .= "<div style='color:blue;'>" . sprintf(_MI_TADLINK_FUNCTION_OK, 'file_get_contents') . '</div>';
    }

    return $main;
}
