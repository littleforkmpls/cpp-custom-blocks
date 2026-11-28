<?php

defined('ABSPATH') || exit;

/**
 * Shared inline SVG icons. Decorative: hidden from screen readers.
 */
function cpp_blocks_icon(string $name): string
{
    $icons = [
        'menu'      => '<svg %1$s width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
        'close'     => '<svg %1$s width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6l12 12M18 6L6 18"/></svg>',
        'chevron'   => '<svg %1$s class="cpp-nav__icon-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4.5l3 3 3-3"/></svg>',
        'plus'      => '<svg %1$s class="cpp-nav__icon-plus" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8h12"/><path class="v" d="M8 2v12"/></svg>',
        'instagram' => '<svg %1$s width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
        'facebook'  => '<svg %1$s width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3z"/></svg>',
        'linkedin'  => '<svg %1$s width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="9" width="3" height="11"/><circle cx="5.5" cy="5.5" r="1.75"/><path d="M10 9h2.9v1.6c.5-.9 1.6-1.8 3.3-1.8 3.3 0 3.8 2.1 3.8 4.9V20h-3v-5.5c0-1.4 0-3-1.9-3s-2.1 1.4-2.1 2.9V20h-3z"/></svg>',
    ];

    if (!isset($icons[$name])) {
        return '';
    }

    return sprintf($icons[$name], 'aria-hidden="true" focusable="false"');
}
