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

    private function isAllowedGooglePhotosUrl($url): bool
    {
        if (!is_string($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $parts = parse_url($url);
        if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return false;
        }
        $host = strtolower($parts['host'] ?? '');
        if (!in_array($host, ['photos.app.goo.gl', 'photos.google.com'], true)) {
            return false;
        }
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
        $html = $response->getBody()->getContents();

        $re = '/<script class="ds:1" nonce="[^"]+">AF_initDataCallback\(\{[^<]+, data:([^<]+)\}\);<\/script>/m';
        preg_match_all($re, $html, $matches, PREG_SET_ORDER, 0);

        $json   = $matches[0][1];
        $json   = str_replace(", sideChannel: {}", '', $json);
        $data   = json_decode($json, true);
        $images = array_map(function ($image) {
            return [
                'id' => $image[0],
                // default url
                'url' => $image[1][0],
                // max size
                'width' => $image[1][1],
                'height' => $image[1][2],
            ];
        }, $data[1]);
        $this->data = [
            'id' => $data[3][0],
            'name' => $data[3][1],
            'images' => $images,
        ];
        return $this->data;
    }
}
