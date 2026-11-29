<?php

defined('ABSPATH') || exit;

/**
 * Menu locations. Registering these also brings back Appearance → Menus.
 */
add_action('init', function () {
    register_nav_menus([
        'cpp-primary' => 'Main navigation',
        'cpp-social'  => 'Social links',
    ]);
});

/**
 * Menu items for a location, skipping items whose page was deleted.
 */
function cpp_menu_get_items(string $location): array
{
    $locations = get_nav_menu_locations();

    if (empty($locations[$location])) {
        return [];
    }

    $items = wp_get_nav_menu_items($locations[$location]);

    if (!$items) {
        return [];
    }

    return array_values(array_filter($items, function ($item) {
        return empty($item->_invalid);
    }));
}

/**
 * Group items by parent ID.
 */
function cpp_menu_tree(array $items): array
{
    $byParent = [];

    foreach ($items as $item) {
        $byParent[(int) $item->menu_item_parent][] = $item;
    }

    return $byParent;
}

/**
 * Icon name for a social URL, matched on the real domain.
 * mailto: links get the email icon; anything unrecognized gets the globe.
 */
function cpp_social_icon(string $url): string
{
    if (stripos($url, 'mailto:') === 0) {
        return 'email';
    }

    $domains = [
        'instagram.com'      => 'instagram',
        'facebook.com'       => 'facebook',
        'fb.com'             => 'facebook',
        'linkedin.com'       => 'linkedin',
        'lnkd.in'            => 'linkedin',
        'youtube.com'        => 'youtube',
        'youtu.be'           => 'youtube',
        'tiktok.com'         => 'tiktok',
        'pinterest.com'      => 'pinterest',
        'pin.it'             => 'pinterest',
        'x.com'              => 'x',
        'twitter.com'        => 'x',
        'threads.net'        => 'threads',
        'threads.com'        => 'threads',
        'bsky.app'           => 'bluesky',
        'spotify.com'        => 'spotify',
        'podcasts.apple.com' => 'apple-podcasts',
        'goodreads.com'      => 'goodreads',
        'amazon.com'         => 'amazon',
        'amzn.to'            => 'amazon',
        'substack.com'       => 'substack',
    ];

    $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));

    foreach ($domains as $domain => $icon) {
        // Exact domain or any subdomain of it (www., m., name.substack.com, ...).
        if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
            return $icon;
        }
    }

    return 'website';
}

/**
 * Social links list. Neutral class so each context can style it.
 */
function cpp_social_html(array $items): string
{
    if (!$items) {
        return '';
    }

    $html = '';

    foreach ($items as $item) {
        $target = $item->target === '_blank' ? ' target="_blank" rel="noopener"' : '';

        $html .= sprintf(
            '<li><a href="%s" aria-label="%s"%s>%s</a></li>',
            esc_url($item->url, ['http', 'https', 'mailto']),
            esc_attr(wp_strip_all_tags($item->title)),
            $target,
            cpp_blocks_icon(cpp_social_icon($item->url))
        );
    }

    return '<ul class="cpp-social">' . $html . '</ul>';
}
