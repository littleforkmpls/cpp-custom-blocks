<?php

defined('ABSPATH') || exit;

/**
 * Site Options → Advanced: code printed on every front-end page
 * (tag managers, verification tags, pixels).
 */
add_action('admin_init', function () {
    cpp_site_options_add_tab('advanced', 'Advanced', 90);

    $page = cpp_site_options_page('advanced');

    register_setting($page, 'cpp_advanced', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_advanced_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_advanced', '', function () {
        echo '<p>Third-party code printed on every page, such as Google Tag Manager. Only paste code from a trusted source.</p>';
    }, $page);

    $fields = [
        'head'       => ['Head', 'Inserted at the begining of the <head> tag.'],
        'body_open'  => ['Body start', 'Insert just after the opening <body> tag.'],
        'body_close' => ['Body end', 'Insert just before the closing </body> tag.'],
    ];

    foreach ($fields as $key => [$label, $description]) {
        add_settings_field(
            "cpp_advanced_{$key}",
            $label,
            'cpp_site_options_field',
            $page,
            'cpp_advanced',
            [
                'option'      => 'cpp_advanced',
                'key'         => $key,
                'type'        => 'code',
                'description' => $description,
                'label_for'   => "cpp_advanced_{$key}",
            ]
        );
    }
});

function cpp_advanced_sanitize($input): array
{
    $input = is_array($input) ? $input : [];
    $clean = [];

    foreach (['head', 'body_open', 'body_close'] as $key) {
        $value = (string) ($input[$key] ?? '');

        // Raw scripts are only kept for users allowed to post unfiltered HTML.
        $clean[$key] = current_user_can('unfiltered_html') ? $value : wp_kses_post($value);
    }

    return $clean;
}

function cpp_advanced_print(string $key): void
{
    $code = (string) cpp_site_option('cpp_advanced', $key);

    if (trim($code) !== '') {
        echo "\n" . $code . "\n"; // Intentionally unescaped: trusted admin code.
    }
}

add_action('wp_head', function () {
    cpp_advanced_print('head');
}, 1);

add_action('wp_body_open', function () {
    cpp_advanced_print('body_open');
}, 1);

add_action('wp_footer', function () {
    cpp_advanced_print('body_close');
}, 99);
