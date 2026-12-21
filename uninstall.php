<?php
// Al borrar el plugin desde Plugins se borran sus ajustes. Desactivarlo no borra nada.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
if (is_multisite()) {
    // En una red, cada sitio guarda sus propios ajustes. number => 0: todos (por defecto son 100).
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $crmoc_site_id) {
        switch_to_blog((int) $crmoc_site_id);
        delete_option('crm_omnicanal_chat');
        restore_current_blog();
    }
} else {
    delete_option('crm_omnicanal_chat');
}
