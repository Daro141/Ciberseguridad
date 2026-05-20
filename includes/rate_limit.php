<?php
require_once __DIR__ . '/security.php';

function ip_limit($action, $seconds = 10) {
    rate_limit_or_fail('legacy_' . (string)$action, 1, (int)$seconds);
}
?>
