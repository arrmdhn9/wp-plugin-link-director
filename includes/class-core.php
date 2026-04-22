<?php
class WPSR_Core {
    public function __construct() {
        add_filter('the_content', [$this, 'filter_links'], 999);
    }

    public function filter_links($content) {
        if (is_admin()) return $content;

        $host = parse_url(home_url(), PHP_URL_HOST);
        $slug = get_option('wpsr_slug', 'visit');
        $salt = get_option('wpsr_salt', 'SECURE_SALT_99');

        return preg_replace_callback('/<a\s+(?:[^>]*?\s+)?href=(["\'])(.*?)\1/', function($matches) use ($host, $slug, $salt) {
            $url = $matches[2];
            $link_host = parse_url($url, PHP_URL_HOST);

            if ($link_host && $link_host !== $host && strpos($url, 'http') === 0) {
                $hash = base64_encode($salt . strrev($url));
                $new_url = home_url("/$slug/?hash=" . urlencode($hash));
                return str_replace($url, $new_url, $matches[0]);
            }
            return $matches[0];
        }, $content);
    }
}