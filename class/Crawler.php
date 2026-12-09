<?php

namespace XoopsModules\Tad_web;

class Crawler
{

    /**
     * @var array
     */
    private $data;

    // 單次請求逾時秒數與最多跟隨的重導次數
    private const TIMEOUT = 10;
    private const MAX_REDIRECTS = 5;

    /**
     * Fetch a google photo album using the public url
     * will return:
     *  id: id of the album
     *  name: name of the album
     *  images[]:
     *      id: id of the image
     *      url: the base url to download the image
     *      width: the max width of the image
     *      height: the max height of the image
     *
     * @param $url
     * @return array
     */

    /**
     * 檢查是否為 Google 相簿網址格式（https 且主機為 Google 相簿），不做 DNS 查詢
     * 供存檔前驗證使用者輸入的相簿網址
     */
    public static function isGooglePhotosUrl($url): bool
    {
        if (!is_string($url) || '' === $url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $parts = parse_url($url);
        if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return false;
        }
        // 不允許帳密、非預設連接埠
        if (isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return false;
        }
        $host = strtolower($parts['host'] ?? '');

        return in_array($host, ['photos.app.goo.gl', 'photos.google.com'], true);
    }

    // 網址須為 Google 相簿且解析出的 IP 全為公開位址，回傳第一個 IP 供連線時鎖定，不合格回傳空字串
    private function resolveAllowedIp($url): string
    {
        if (!self::isGooglePhotosUrl($url)) {
            return '';
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $ips = @gethostbynamel($host);
        if (!is_array($ips) || empty($ips)) {
            return '';
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return '';
            }
        }
        return $ips[0];
    }

    // 以 cURL 取得網頁內容：只走 https、自行跟隨重導並逐次驗證目標，連線鎖定已驗證的 IP（避免 DNS rebinding）
    private function httpGet(string $url): string
    {
        if (!function_exists('curl_init')) {
            return '';
        }
        for ($i = 0; $i <= self::MAX_REDIRECTS; $i++) {
            $ip = $this->resolveAllowedIp($url);
            if ('' === $ip) {
                return '';
            }
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));

            $location = '';
            $ch       = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
                CURLOPT_RESOLVE        => ["{$host}:443:{$ip}"],
                CURLOPT_CONNECTTIMEOUT => self::TIMEOUT,
                CURLOPT_TIMEOUT        => self::TIMEOUT,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_ENCODING       => '',
                CURLOPT_HEADERFUNCTION => static function ($ch, $header) use (&$location) {
                    if (0 === stripos($header, 'Location:')) {
                        $location = trim(substr($header, 9));
                    }
                    return strlen($header);
                },
            ]);
            $body   = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            // PHP 8.0 起 CurlHandle 會自動釋放，不呼叫 curl_close()（PHP 8.5 棄用）
            unset($ch);

            if (false === $body) {
                return '';
            }
            if (200 === $status) {
                return (string) $body;
            }
            if ($status < 300 || $status >= 400 || '' === $location) {
                return '';
            }
            // 相對路徑的重導補成完整網址，再交由下一輪驗證
            if (0 === strpos($location, '//')) {
                $location = 'https:' . $location;
            } elseif (0 === strpos($location, '/')) {
                $location = "https://{$host}{$location}";
            }
            $url = $location;
        }
        return '';
    }

    public function getAlbum($url)
    {
        // 連線失敗、非 200、重導到不允許的網址一律視為擷取失敗
        $html = $this->httpGet((string) $url);
        if ('' === $html) {
            return false;
        }

        $re = '/<script class="ds:1" nonce="[^"]+">AF_initDataCallback\(\{[^<]+, data:([^<]+)\}\);<\/script>/m';
        preg_match_all($re, $html, $matches, PREG_SET_ORDER, 0);
        if (empty($matches[0][1])) {
            return false;
        }

        $json = str_replace(", sideChannel: {}", '', $matches[0][1]);
        $data = json_decode($json, true);
        if (!is_array($data) || !isset($data[1]) || !is_array($data[1])) {
            return false;
        }

        $images = [];
        foreach ($data[1] as $image) {
            if (!isset($image[0], $image[1][0]) || !is_string($image[1][0])) {
                continue;
            }
            // 圖片網址只接受 https
            if (strtolower((string) parse_url($image[1][0], PHP_URL_SCHEME)) !== 'https') {
                continue;
            }
            $images[] = [
                'id'     => (string) $image[0],
                // default url
                'url'    => $image[1][0],
                // max size
                'width'  => (int) ($image[1][1] ?? 0),
                'height' => (int) ($image[1][2] ?? 0),
            ];
        }
        $this->data = [
            'id'     => $data[3][0] ?? '',
            'name'   => $data[3][1] ?? '',
            'images' => $images,
        ];
        return $this->data;
    }
}
