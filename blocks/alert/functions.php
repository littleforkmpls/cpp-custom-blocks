<?php

defined('ABSPATH') || exit;

/**
 * HTML allowed in the alert message.
 */
const CPP_SITE_ALERT_HTML = [
    'a'      => ['href' => true, 'target' => true, 'rel' => true],
    'strong' => [],
    'em'     => [],
    'br'     => [],
];

/**
 * Site Options → Site Alert.
 */
add_action('admin_init', function () {
    cpp_site_options_add_tab('alert', 'Site Alert', 10);

    $page = cpp_site_options_page('alert');

    register_setting($page, 'cpp_site_alert', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_site_alert_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_site_alert', '', function () {
        echo '<p>An announcement shown at the start of every page.</p>';
    }, $page);

    $fields = [
        'enabled'  => ['Status', 'checkbox', 'Enable the site alert.'],
        'message'  => ['Message', 'textarea', 'Enter a short line of text with links allowed'],
        'end_date' => ['End date', 'date', 'Optional. The alert will be automatically disabled after this day.'],
    ];

    foreach ($fields as $key => [$label, $type, $description]) {
        add_settings_field(
            "cpp_site_alert_{$key}",
            $label,
            'cpp_site_options_field',
            $page,
            'cpp_site_alert',
            [
                'option'      => 'cpp_site_alert',
                'key'         => $key,
                'type'        => $type,
                'description' => $description,
                'label_for'   => "cpp_site_alert_{$key}",
            ]
        );
    }
});

function cpp_site_alert_sanitize($input): array
{
    $input = is_array($input) ? $input : [];
    $date  = sanitize_text_field($input['end_date'] ?? '');

    return [
        'enabled'  => !empty($input['enabled']),
        'message'  => trim(wp_kses((string) ($input['message'] ?? ''), CPP_SITE_ALERT_HTML)),
        'end_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : '',
    ];
}

/**
 * The alert settings if it should show right now, otherwise null.
 */
function cpp_site_alert_active(): ?array
{
    $alert = get_option('cpp_site_alert', []);

    if (!is_array($alert) || empty($alert['enabled']) || empty($alert['message'])) {
        return null;
    }

    // Site timezone; the alert shows through the end of its end date.
    if (!empty($alert['end_date']) && current_time('Y-m-d') > $alert['end_date']) {
        return null;
    }

    return $alert;
}
