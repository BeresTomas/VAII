<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Helpers;

/**
 * Class BbCode
 * Converts the text of topics and replies with BBCode tags (for example [b]text[/b]) to HTML.
 *
 * @package App\Helpers
 */
class BbCode
{
    /**
     * Converts the text to HTML. The text is escaped first, so the user cannot write their own HTML,
     * then only the allowed tags are changed to HTML. A tag without its closing tag stays as plain text.
     *
     * @param string $text
     * @return string
     */
    public static function toHtml(string $text): string
    {
        $html = e($text);

        $html = preg_replace('/\[b\](.*?)\[\/b\]/s', '<strong>$1</strong>', $html);
        $html = preg_replace('/\[i\](.*?)\[\/i\]/s', '<em>$1</em>', $html);
        $html = preg_replace('/\[u\](.*?)\[\/u\]/s', '<u>$1</u>', $html);
        $html = preg_replace('/\[quote\](.*?)\[\/quote\]\r?\n?/s', '<blockquote class="post-quote">$1</blockquote>', $html);
        $html = preg_replace('/\[code\](.*?)\[\/code\]\r?\n?/s', '<div class="post-code"><code>$1</code></div>', $html);
        $html = preg_replace('/\[\*\]([^\r\n]*)\r?\n?/', '<li>$1</li>', $html);
        $html = preg_replace('/\[list\]\s*(.*?)\[\/list\]\r?\n?/s', '<ul>$1</ul>', $html);
        $html = preg_replace('/\[url\](https?:\/\/[^\s\[\]<]+)\[\/url\]/', '<a href="$1">$1</a>', $html);
        // Odkaz napisany bez http(s)://, napr. www.vcelar.sk
        $html = preg_replace('/\[url\]([^\s\[\]<]+)\[\/url\]/', '<a href="https://$1">$1</a>', $html);

        return nl2br($html, false);
    }
}
