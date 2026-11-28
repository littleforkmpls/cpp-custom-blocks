<?php

defined('ABSPATH') || exit;

/**
 * Appearance → Site Options.
 *
 * Each feature registers its own tab on admin_init with cpp_site_options_add_tab(),
 * then its settings and sections on cpp_site_options_page($tab).
 * One option per feature, stored as an array.
 */
const CPP_SITE_OPTIONS_PAGE = 'cpp-site-options';

add_action('admin_menu', function () {
    add_theme_page(
        'Site Options',
        'Site Options',
        'manage_options',
        CPP_SITE_OPTIONS_PAGE,
        'cpp_site_options_render'
    );
});

/**
 * Register a tab. Lower order shows first.
 */
function cpp_site_options_add_tab(string $slug, string $label, int $order = 10): void
{
    $GLOBALS['cpp_site_options_tabs'][$slug] = [
        'label' => $label,
        'order' => $order,
    ];
}

function cpp_site_options_tabs(): array
{
    $tabs = $GLOBALS['cpp_site_options_tabs'] ?? [];

    uasort($tabs, function ($a, $b) {
        return $a['order'] <=> $b['order'];
    });

    return $tabs;
}

/**
 * Settings page and group ID for a tab.
 */
function cpp_site_options_page(string $tab): string
{
    return CPP_SITE_OPTIONS_PAGE . '-' . $tab;
}

function cpp_site_options_render(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $tabs = cpp_site_options_tabs();

    if (!$tabs) {
        return;
    }

    $current = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : '';

    if (!isset($tabs[$current])) {
        $current = array_key_first($tabs);
    }

    $baseUrl = admin_url('themes.php?page=' . CPP_SITE_OPTIONS_PAGE);
    $page    = cpp_site_options_page($current);
    ?>
    <div class="wrap">
        <h1>Site Options</h1>

        <nav class="nav-tab-wrapper">
            <?php foreach ($tabs as $slug => $tab) : ?>
                <a
                    href="<?php echo esc_url(add_query_arg('tab', $slug, $baseUrl)); ?>"
                    class="nav-tab<?php echo $slug === $current ? ' nav-tab-active' : ''; ?>"
                    <?php echo $slug === $current ? 'aria-current="page"' : ''; ?>
                ><?php echo esc_html($tab['label']); ?></a>
            <?php endforeach; ?>
        </nav>

        <?php settings_errors(); ?>

        <form action="options.php" method="post">
            <?php
            settings_fields($page);
            do_settings_sections($page);
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * Shared field renderer.
 * Args: option, key, type (text|url|date|checkbox|code), description, label_for.
 */
function cpp_site_options_field(array $args): void
{
    $option = $args['option'];
    $key    = $args['key'];
    $type   = $args['type'] ?? 'text';
    $desc   = $args['description'] ?? '';
    $id     = $args['label_for'];
    $name   = sprintf('%s[%s]', $option, $key);
    $value  = cpp_site_option($option, $key);

    switch ($type) {
        case 'checkbox':
            printf(
                '<label><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>',
                esc_attr($id),
                esc_attr($name),
                checked(!empty($value), true, false),
                esc_html($desc)
            );
            return;

        case 'textarea':
        case 'code':
            printf(
                '<textarea id="%s" name="%s" rows="%d" class="large-text%s">%s</textarea>',
                esc_attr($id),
                esc_attr($name),
                $type === 'code' ? 6 : 3,
                $type === 'code' ? ' code' : '',
                esc_textarea((string) $value)
            );
            break;

        default:
            printf(
                '<input type="%s" id="%s" name="%s" value="%s" class="%s">',
                esc_attr($type),
                esc_attr($id),
                esc_attr($name),
                esc_attr((string) $value),
                $type === 'date' ? '' : 'regular-text'
            );
    }

    if ($desc !== '') {
        printf('<p class="description">%s</p>', esc_html($desc));
    }
}

/**
 * Read one key from a Site Options section.
 */
function cpp_site_option(string $option, string $key, $default = '')
{
    $values = get_option($option, []);

    return is_array($values) && array_key_exists($key, $values) ? $values[$key] : $default;
}

/**
 * Saving any cpp_ option purges WP Engine's page cache,
 * so changes show on the live site right away.
 */
function cpp_site_options_purge_cache(string $option): void
{
    if (strpos($option, 'cpp_') !== 0 || !class_exists('WpeCommon')) {
        return;
    }

    foreach (['purge_memcached', 'purge_varnish_cache'] as $method) {
        if (method_exists('WpeCommon', $method)) {
            WpeCommon::$method();
        }
    }
}

add_action('added_option', 'cpp_site_options_purge_cache');
add_action('updated_option', 'cpp_site_options_purge_cache');
