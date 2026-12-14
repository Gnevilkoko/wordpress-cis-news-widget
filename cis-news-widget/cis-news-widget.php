<?php
/**
 * Plugin Name: CIS News Widget
 * Description: Latest news for Russia, Kazakhstan, Uzbekistan, Belarus and 11 more countries or 29 Russian regions. Shortcode [cis_news country="kz" limit="8"] or [cis_news region="moskva"].
 * Version: 1.0.0
 * Author: Gazetka
 * Author URI: https://news.scan-dish.tech/
 * License: MIT
 */
if (!defined('ABSPATH')) exit;

function cis_news_shortcode($atts) {
    $a = shortcode_atts(['country' => 'ru', 'region' => '', 'limit' => 8], $atts);
    $feed = $a['region'] !== '' ? sanitize_key($a['region']) : sanitize_key($a['country']);
    $limit = max(1, min(30, intval($a['limit'])));
    $key = 'cis_news_' . $feed . '_' . $limit;
    $html = get_transient($key);
    if ($html === false) {
        $rss = fetch_feed('https://gnevilkoko.github.io/cis-news-today/' . $feed . '.xml');
        if (is_wp_error($rss)) return '';
        $html = '<ul class="cis-news">';
        foreach ($rss->get_items(0, $limit) as $item) {
            $html .= '<li><a href="' . esc_url($item->get_permalink()) . '" target="_blank" rel="noopener">'
                . esc_html($item->get_title()) . '</a></li>';
        }
        $html .= '</ul><p class="cis-news-credit"><small>News: <a href="https://news.scan-dish.tech/" target="_blank">Gazetka</a></small></p>';
        set_transient($key, $html, 30 * MINUTE_IN_SECONDS);
    }
    return $html;
}
add_shortcode('cis_news', 'cis_news_shortcode');
