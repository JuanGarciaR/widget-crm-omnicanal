<?php
// Al borrar el plugin desde Plugins se borran sus ajustes. Desactivarlo no borra nada.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
delete_option('crm_omnicanal_chat');
