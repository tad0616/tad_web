<?php

namespace XoopsModules\Tad_web;

use XoopsModules\Tadtools\AccessibilityFixer;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * 內文存檔前的處理
 *
 * 老師的內文只修正無障礙問題；小幫手（學生、家長）發布的內文另外移除程式碼，
 * 保留文字排版、圖片與嵌入的影片、地圖。使用 HTMLPurifier（XOOPS 2.7.x 內建，2.5.x 用 Protector 附的版本），
 * 找不到時改用 Xmf\FilterInput，只保留基本排版標籤，iframe 與 style 會移除。
 */
class ContentFilter
{
    //沒有 HTMLPurifier 時保留的標籤與屬性
    private const BASIC_TAGS = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'span', 'div', 'a', 'img', 'ul', 'ol', 'li',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code', 'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
    ];

    private const BASIC_ATTRS = ['href', 'src', 'alt', 'title', 'class', 'target', 'width', 'height', 'colspan', 'rowspan', 'scope'];

    /**
     * 處理編輯器送來的內文
     */
    public static function fix($html): string
    {
        global $isMyWeb;

        $html = (string) AccessibilityFixer::of((string) $html);

        return $isMyWeb ? $html : self::clean($html);
    }

    /**
     * 處理自訂的 CSS：小幫手只能設定文字、背景、間距等排版樣式
     */
    public static function fix_css($css): string
    {
        global $isMyWeb;

        if ($isMyWeb) {
            return (string) $css;
        }
        $html = self::clean('<div style="' . htmlspecialchars((string) $css, ENT_QUOTES, 'UTF-8') . '">css</div>');

        return preg_match('/^<div style="([^"]*)"/', $html, $m) ? html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
    }

    /**
     * 移除會執行的程式碼
     */
    public static function clean(string $html): string
    {
        $html = mb_scrub($html, 'UTF-8');

        //舊版 HTMLPurifier 在新版 PHP 會產生大量棄用訊息，只在過濾期間略過
        set_error_handler(static fn() => true, E_DEPRECATED | E_USER_DEPRECATED);
        try {
            $purifier = self::purifier();
            $html     = null === $purifier ? self::clean_basic($html) : $purifier->purify($html);
        } finally {
            restore_error_handler();
        }

        //分頁記號改回編輯器的寫法，列表才找得到分頁的位置
        $html = preg_replace(
            '~<div style="page-break-after:always;">\s*<span style="display:none;">\x{00a0}</span>\s*</div>~u',
            '<div style="page-break-after: always;"><span style="display: none;">&nbsp;</span></div>',
            $html
        ) ?? $html;

        //過濾後的屬性都用雙引號，裡面的角括號也都跳脫了
        return preg_replace_callback('~<[a-z][^>]*>~i', static fn(array $tag): string => preg_replace_callback('~(?<=\s)([a-z-]+)="([^"]*)"~i', self::defuse(...), $tag[0]), $html) ?? '';
    }

    //燈箱、語法上色等程式會再讀取屬性裡的文字，顯示聯絡簿時核心也會轉換網址；拆開會變成標籤或連結的寫法
    private static function defuse(array $attr): string
    {
        [, $name, $value] = $attr;
        if ('class' === strtolower($name)) {
            $value = implode(' ', preg_grep('/^(?!lang|fancybox|glightbox|lytebox|venobox|tad-files)[a-z][\w-]*$/i', preg_split('/\s+/', $value)));
        }
        $value = preg_replace(
            ['/&lt;(?=[a-z\/!?])/i', '~(?<=[\s({\[])(https?|s?ftp|file|custom):(?=//)~i', '~(?<=[\s({\[])(www)\.~i', '~(?<=\s)([^\s@]++)@~'],
            ['&lt; ', '$1&#58;', '$1&#46;', '$1&#64;'],
            $value
        );

        return "{$name}=\"{$value}\"";
    }

    //找不到 HTMLPurifier 時傳回 null
    private static function purifier(): ?\HTMLPurifier
    {
        static $purifier = null;
        if (null !== $purifier) {
            return $purifier;
        }

        foreach (['vendor/ezyang/htmlpurifier', 'modules/protector'] as $dir) {
            $file = XOOPS_TRUST_PATH . "/{$dir}/library/HTMLPurifier.auto.php";
            if (!class_exists('HTMLPurifier') && is_file($file)) {
                require_once $file;
            }
        }
        if (!class_exists('HTMLPurifier')) {
            return null;
        }

        $config = \HTMLPurifier_Config::createDefault();
        foreach ([
            'Cache.DefinitionImpl'     => null,
            'HTML.DefinitionID'        => 'tad_web_content',
            'HTML.DefinitionRev'       => 1,
            'Attr.AllowedFrameTargets' => ['_blank'],
            'HTML.SafeIframe'          => true,
            'URI.SafeIframeRegexp'     => '%^(https?:)?//%',
            'URI.AllowedSchemes'       => ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true, 'data' => true],
            'CSS.AllowTricky'          => true,
            'CSS.MaxImgLength'         => null,
            'HTML.MaxImgLength'        => null,
        ] as $name => $value) {
            $config->set($name, $value);
        }

        //編輯器會用到、HTMLPurifier 不認得的標籤與屬性
        $html = $config->maybeGetRawHTMLDefinition();
        if ($html) {
            foreach (['section', 'figure', 'figcaption', 'details', 'summary'] as $tag) {
                $html->addElement($tag, 'Block', 'Flow', 'Common');
            }
            $html->addElement('mark', 'Inline', 'Inline', 'Common');
            $media = ['src' => 'URI', 'width' => 'Length', 'height' => 'Length', 'controls' => 'Bool'];
            $html->addElement('audio', 'Block', 'Flow', 'Common', $media);
            $html->addElement('video', 'Block', 'Flow', 'Common', $media + ['poster' => 'URI']);
            $html->addElement('source', 'Block', 'Empty', 'Common', ['src' => 'URI', 'type' => 'Text']);
            $html->addAttribute('iframe', 'allowfullscreen', 'Bool');
            $html->info_global_attr += array_fill_keys(['role', 'aria-label', 'aria-hidden'], new \HTMLPurifier_AttrDef_Text());
        }

        //編輯器的分頁記號會用到；其他定位樣式（position 等）不開放，避免內容蓋住整個頁面
        $config->getCSSDefinition()->info['page-break-after'] = new \HTMLPurifier_AttrDef_Enum(['always']);

        return $purifier = new \HTMLPurifier($config);
    }

    //沒有 HTMLPurifier 時的替代做法：只保留基本排版標籤，屬性值解碼檢查後重新跳脫
    private static function clean_basic(string $html): string
    {
        //連同內容一起移除，避免程式碼變成內文裡的文字
        $html = preg_replace('#<(script|style|iframe|object|applet|noscript|template|textarea|select|svg|math)\b[^>]*>.*?</\1\s*>#is', '', $html) ?? '';

        $filter = new class(self::BASIC_TAGS, self::BASIC_ATTRS) extends \Xmf\FilterInput {
            public function __construct(array $tags, array $attrs)
            {
                parent::__construct($tags, $attrs);
            }

            //不解碼，已跳脫的文字才不會變成標籤
            protected function decode($source)
            {
                return $source;
            }

            //原本的做法會截斷含有「=」的網址，並移除屬性裡的空白
            protected function filterAttr($attrSet)
            {
                $attrs = [];
                foreach ($attrSet as $attr) {
                    [$name, $value] = explode('=', trim((string) $attr), 2) + [1 => ''];
                    $name           = strtolower(trim($name));
                    $value          = preg_replace('/^(["\'])(.*)\1$/s', '$2', trim($value));
                    $value          = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    if (!in_array($name, $this->attrArray, true) || (in_array($name, ['href', 'src'], true) && !$this->is_safe_url($value))) {
                        continue;
                    }
                    $attrs[] = $name . '="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"';
                }

                return $attrs;
            }

            //相對路徑，或 http、https、mailto、tel 與內嵌圖片；瀏覽器會略過空白與控制字元，先移除再判斷
            private function is_safe_url(string $url): bool
            {
                $url = preg_replace('/[\x00-\x20]+/', '', $url);

                return !preg_match('~^[^/?#]*:~', $url) || preg_match('~^(?:(?:https?|mailto|tel):|data:image/(?:png|jpeg|gif|webp);)~i', $url);
            }
        };

        return $filter->process($html);
    }
}
