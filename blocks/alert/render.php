<?php

defined('ABSPATH') || exit;

$cppAlert = cpp_site_alert_active();

if (!$cppAlert) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p class="cpp-alert__placeholder">Site Alert is disabled. Manage it in Appearance → Site Options.</p>';
    }
    return;
}

// Links opening in a new tab get rel="noopener".
$cppAlertMessage = preg_replace(
    '/<a\s(?![^>]*\brel=)([^>]*\btarget="_blank")/i',
    '<a rel="noopener" $1',
    $cppAlert['message']
);
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'cpp-alert']); ?>>
    <p class="cpp-alert__message"><?php echo wp_kses($cppAlertMessage, CPP_SITE_ALERT_HTML); ?></p>
</div>
