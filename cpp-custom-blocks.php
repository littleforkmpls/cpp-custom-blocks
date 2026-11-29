<?php

/**
 * Plugin Name: CPP Custom Blocks
 * Description: Custom blocks and site options for Connected Purpose Parenting.
 * Version:     1.1.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author:      Little Fork
 */

defined('ABSPATH') || exit;

define('CPP_BLOCKS_DIR', __DIR__);

// Shared helpers (icons, menus) and the Site Options page with its tabs.
foreach (['includes', 'options'] as $cppBlocksDir) {
    foreach ((array) glob(CPP_BLOCKS_DIR . '/' . $cppBlocksDir . '/*.php') as $cppBlocksFile) {
        require_once $cppBlocksFile;
    }
}

// Per-block helpers: any blocks/{name}/functions.php.
foreach ((array) glob(CPP_BLOCKS_DIR . '/blocks/*/functions.php') as $cppBlocksFile) {
    require_once $cppBlocksFile;
}

// Register every block that has a block.json.
add_action('init', function () {
    foreach ((array) glob(CPP_BLOCKS_DIR . '/blocks/*/block.json') as $blockJson) {
        register_block_type(dirname($blockJson));
    }
});

// Group all CPP blocks in their own inserter category.
add_filter('block_categories_all', function (array $categories): array {
    array_unshift($categories, [
        'slug'  => 'cpp',
        'title' => 'Connected Purpose Parenting',
        'icon'  => null,
    ]);

    return $categories;
});
