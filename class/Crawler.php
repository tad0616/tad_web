<?php

namespace XoopsModules\Tad_web;

use GuzzleHttp\Client;

class Crawler
{

    /**
     * @var Client
     */
    private Client $client;

    /**
     * @var array
     */
    private $data;

    /**
     * Crawler constructor.
     * @param Client $client
     */

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?? new Client();
    }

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

    private function isAllowedGooglePhotosUrl($url): bool
    {
        if (!self::isGooglePhotosUrl($url)) {
            return false;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $ips = @gethostbynamel($host);
        if (!is_array($ips) || empty($ips)) {
            return false;
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }
        return true;
    }

    public function getAlbum($url)
    {
        if (!$this->isAllowedGooglePhotosUrl($url)) {
            return false;
        }
        // 連線失敗、重導到不允許的網址等例外一律視為擷取失敗
        try {
            $response = $this->client->get($url, [
                'http_errors'     => false,
                'timeout'         => 10,
                'allow_redirects' => [
                    'max'         => 5,
                    'strict'      => true,
                    'protocols'   => ['https'],
                    'on_redirect' => function ($request, $resp, $uri) {
                        if (!$this->isAllowedGooglePhotosUrl((string) $uri)) {
                            throw new \RuntimeException('Disallowed redirect target.');
                        }
                    },
                ],
            ]);
            if ($response->getStatusCode() !== 200) {
                return false;
            }
            $html = (string) $response->getBody()->getContents();
        } catch (\Throwable $e) {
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
