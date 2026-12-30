<?php
/*
Plugin Name: Hello Shifter GitHub hosting plugin
Plugin URI: https://github.com/AtsushiA/hello-shifter-github-hosting-plugin
Description: for Shifter GitHub hosting plugin actions DEMO
Author: Atsushi Ando
Version: {release version}
Author URI: https://next-season.net/
*/

defined( 'ABSPATH' ) || exit;

add_filter('the_content', 'moji_changer_content_filter');

/**
 * 本文中の「。」を装飾用の span で囲む。
 *
 * HTML をタグとテキストに分割し、テキスト部分だけを置換する。
 * タグの属性値（alt や title など）や script / style などの中身に
 * span を挿入すると、マークアップが壊れ、属性の外へ文字列が漏れ出すため。
 *
 * @param string $content 投稿本文。
 * @return string
 */
function moji_changer_content_filter($content) {
    if (false === strpos($content, '。')) {
        return $content;
    }

    $raw_text_tags = array('script', 'style', 'textarea', 'title', 'noscript', 'iframe', 'xmp', 'noembed', 'noframes', 'template');
    $inside        = '';
    $parts         = wp_html_split($content);

    foreach ($parts as $i => $part) {
        if ('' === $part) {
            continue;
        }

        if ('<' === $part[0]) {
            if ('' === $inside) {
                if (preg_match('/^<([a-zA-Z][a-zA-Z0-9]*)[\s\/>]/', $part, $m) && in_array(strtolower($m[1]), $raw_text_tags, true)) {
                    $inside = strtolower($m[1]);
                }
            } elseif (preg_match('/^<\/' . $inside . '[\s>]/i', $part)) {
                $inside = '';
            }
            continue;
        }

        if ('' === $inside) {
            $parts[$i] = str_replace('。', '<span style="color:red;font-size:200%;">。</span>', $part);
        }
    }

    return implode('', $parts);
}
