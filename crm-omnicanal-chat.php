<?php
/**
 * Plugin Name:       Chat del CRM Omnicanal
 * Description:       Muestra en el sitio público el chat (widget.js) del CRM Omnicanal. Se configura en Ajustes → Chat del CRM. Viene apagado.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            Juan García R
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       crm-omnicanal-chat
 * Update URI:        false
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CRMOC_VERSION', '1.0.1');
define('CRMOC_FILE', __FILE__);

require_once __DIR__ . '/includes/widget.php';
if (is_admin()) {
    require_once __DIR__ . '/includes/admin.php';
}
