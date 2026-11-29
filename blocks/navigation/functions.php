<?php

defined('ABSPATH') || exit;

/**
 * Recursive list. The menu-button item is skipped here and rendered as the CTA.
 */
function cpp_nav_render_list(array $byParent, int $parentId = 0, bool $isSub = false): string
{
    if (empty($byParent[$parentId])) {
        return '';
    }

    $html = '<ul class="' . ($isSub ? 'cpp-nav__sub' : 'cpp-nav__list') . '">';

    foreach ($byParent[$parentId] as $item) {
        if (in_array('menu-button', (array) $item->classes, true)) {
            continue;
        }

        $hasChildren = !empty($byParent[$item->ID]);
        $isCurrent   = $item->type === 'post_type' && (int) $item->object_id === get_queried_object_id();
        $title       = wp_strip_all_tags($item->title);

        $html .= '<li class="cpp-nav__item' . ($hasChildren ? ' has-children' : '') . '">';
        $html .= sprintf(
            '<a href="%s"%s%s><span class="cpp-nav__label">%s</span></a>',
            esc_url($item->url),
            $isCurrent ? ' aria-current="page"' : '',
            $item->target ? ' target="' . esc_attr($item->target) . '" rel="noopener"' : '',
            esc_html($title)
        );

        if ($hasChildren) {
            $id = wp_unique_id('cpp-nav-sub-');

            $html .= sprintf(
                '<button type="button" class="cpp-nav__sub-toggle" aria-expanded="false" aria-controls="%1$s">'
                . '<span class="cpp-nav__sr">Show %2$s submenu</span>%3$s</button>',
                esc_attr($id),
                esc_html($title),
                cpp_blocks_icon('chevron') . cpp_blocks_icon('plus')
            );
            $html .= '<div class="cpp-nav__sub-wrap" id="' . esc_attr($id) . '">';
            $html .= cpp_nav_render_list($byParent, (int) $item->ID, true);
            $html .= '</div>';
        }

        $html .= '</li>';
    }

    return $html . '</ul>';
}

/**
 * The top-level item with the CSS class "menu-button".
 */
function cpp_nav_get_cta(array $items)
{
    foreach ($items as $item) {
        $isTopLevel = (int) $item->menu_item_parent === 0;

        if ($isTopLevel && in_array('menu-button', (array) $item->classes, true)) {
            return $item;
        }
    }

    return null;
}

/**
 * Rendered as a real core Button so its global styles load on the front end.
 * Honors the menu item's "Open link in a new tab" setting.
 */
function cpp_nav_cta_html($item): string
{
    if (!$item) {
        return '';
    }

    $newTab = $item->target === '_blank';

    $button = sprintf(
        '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button -->'
        . '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%s"%s>%s</a></div>'
        . '<!-- /wp:button --></div><!-- /wp:buttons -->',
        esc_url($item->url),
        $newTab ? ' target="_blank" rel="noopener"' : '',
        esc_html(wp_strip_all_tags($item->title))
    );

    return '<div class="cpp-nav__cta">' . do_blocks($button) . '</div>';
}
