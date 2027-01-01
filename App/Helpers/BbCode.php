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
        // Prehliadac posiela konce riadkov ako \r\n, staci nam \n
        $html = str_replace("\r\n", "\n", e($text));

        $html = self::replaceTag($html, 'b', '<strong>', '</strong>');
        $html = self::replaceTag($html, 'i', '<em>', '</em>');
        $html = self::replaceTag($html, 'u', '<u>', '</u>');

        // Citat a kod su samostatne bloky, prazdny riadok hned za nimi netreba
        $html = self::replaceTag($html, 'quote', '<blockquote class="post-quote">', '</blockquote>');
        $html = str_replace("</blockquote>\n", '</blockquote>', $html);
        $html = self::replaceTag($html, 'code', '<div class="post-code"><code>', '</code></div>');
        $html = str_replace("</code></div>\n", '</code></div>', $html);

        // Polozka zoznamu je text od [*] po koniec riadka
        $html = preg_replace('/\[\*\]([^\n]*)\n?/', '<li>$1</li>', $html);
        // Medzery a prazdne riadky na zaciatku a za koncom zoznamu netreba
        $html = self::replaceTag($html, 'list', '<ul>', '</ul>');
        $html = preg_replace('/<ul>\s*/', '<ul>', $html);
        $html = str_replace("</ul>\n", '</ul>', $html);

        // Odkaz: najprv adresy, ktore sa zacinaju http:// alebo https://
        $html = preg_replace('/\[url\](https?:\/\/[^\s\[\]<]+)\[\/url\]/', '<a href="$1">$1</a>', $html);
        // Odkaz napisany bez http(s)://, napr. www.vcelar.sk
        $html = preg_replace('/\[url\]([^\s\[\]<]+)\[\/url\]/', '<a href="https://$1">$1</a>', $html);

        // Ostatne konce riadkov sa zmenia na <br>
        return nl2br($html, false);
    }

    /**
     * Replaces one pair of tags, for example [b]text[/b] with <strong>text</strong>.
     *
     * @param string $html
     * @param string $tag Name of the tag without brackets, for example "b".
     * @param string $open HTML instead of the opening tag.
     * @param string $close HTML instead of the closing tag.
     * @return string
     */
    private static function replaceTag(string $html, string $tag, string $open, string $close): string
    {
        // (.*?) je text medzi znackami, vo vysledku ho vlozi $1. Pismeno s dovoli, aby mal text viac riadkov.
        $pattern = '/\[' . $tag . '\](.*?)\[\/' . $tag . '\]/s';
        return preg_replace($pattern, $open . '$1' . $close, $html);
    }
}
