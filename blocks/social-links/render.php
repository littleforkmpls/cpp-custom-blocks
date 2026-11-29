<?php

defined('ABSPATH') || exit;

$cppSocial = cpp_social_html(cpp_menu_get_items('cpp-social'));

if (!$cppSocial) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Social links" in Appearance → Menus.</p>';
    }
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'cpp-social-links']); ?>>
    <?php echo $cppSocial; ?>
</div>
