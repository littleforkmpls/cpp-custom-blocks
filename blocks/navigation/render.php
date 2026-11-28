<?php

defined('ABSPATH') || exit;

$cppItems = cpp_nav_get_items('cpp-primary');

if (!$cppItems) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Main navigation" in Appearance → Menus.</p>';
    }
    return;
}

$cppTree     = cpp_nav_tree($cppItems);
$cppCta      = cpp_nav_cta_html(cpp_nav_get_cta($cppItems));
$cppSocial   = cpp_nav_social_html(cpp_nav_get_items('cpp-social'));
$cppDrawerId = wp_unique_id('cpp-nav-drawer-');
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'cpp-nav', 'data-cpp-nav' => '']); ?>>

    <nav class="cpp-nav__desktop" aria-label="Main">
        <?php echo cpp_nav_render_list($cppTree); ?>
    </nav>

    <?php echo $cppCta; ?>

    <button type="button" class="cpp-nav__open" aria-expanded="false" aria-controls="<?php echo esc_attr($cppDrawerId); ?>">
        <span class="cpp-nav__sr">Menu</span>
        <?php echo cpp_blocks_icon('menu'); ?>
    </button>

    <div class="cpp-nav__backdrop" data-cpp-nav-close></div>

    <div class="cpp-nav__drawer" id="<?php echo esc_attr($cppDrawerId); ?>" role="dialog" aria-modal="true" aria-label="Menu" tabindex="-1">
        <div class="cpp-nav__drawer-head">
            <?php echo get_custom_logo(); ?>
            <button type="button" class="cpp-nav__close" data-cpp-nav-close>
                <span class="cpp-nav__sr">Close menu</span>
                <?php echo cpp_blocks_icon('close'); ?>
            </button>
        </div>

        <nav class="cpp-nav__drawer-body" aria-label="Main">
            <?php echo cpp_nav_render_list($cppTree); ?>
        </nav>

        <?php if ($cppCta || $cppSocial) : ?>
            <div class="cpp-nav__drawer-foot">
                <?php echo $cppCta; ?>
                <?php echo $cppSocial; ?>
            </div>
        <?php endif; ?>
    </div>

</div>
