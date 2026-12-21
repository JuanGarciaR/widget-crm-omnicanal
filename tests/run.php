<?php
/**
 * Pruebas del plugin. Uso, en un WordPress de pruebas:
 *   wp eval-file wp-content/plugins/crm-omnicanal-chat/tests/run.php
 *
 * Guarda la opción crm_omnicanal_chat antes de empezar y la deja como estaba al terminar.
 */

if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}
if (!in_array(wp_parse_url(home_url(), PHP_URL_HOST), ['localhost', '127.0.0.1'], true) && !str_ends_with((string) wp_parse_url(home_url(), PHP_URL_HOST), '.test')) {
    WP_CLI::error('Estas pruebas solo corren en un sitio de pruebas (localhost o .test).');
}
if (!function_exists('crmoc_script_tag')) {
    WP_CLI::error('El plugin crm-omnicanal-chat no está activo.');
}

$GLOBALS['crmoc_t'] = ['ok' => 0, 'fail' => 0, 'before' => get_option(CRMOC_OPTION, null)];
function crmoc_t(bool $c, string $label): void
{
    $GLOBALS['crmoc_t'][$c ? 'ok' : 'fail']++;
    WP_CLI::log(($c ? '  OK    ' : '  FALLA ') . $label);
}
register_shutdown_function(static function (): void {
    // Se restaura tal cual: sin sanitizar ni vaciar la caché.
    remove_all_actions('update_option_' . CRMOC_OPTION);
    remove_all_actions('add_option_' . CRMOC_OPTION);
    remove_all_filters('sanitize_option_' . CRMOC_OPTION);
    $before = $GLOBALS['crmoc_t']['before'];
    $before === null ? delete_option(CRMOC_OPTION) : update_option(CRMOC_OPTION, $before);
});

/** Guarda ajustes directamente (sin sanitizar), como quedarían tras el formulario. */
function crmoc_t_set(array $a): void
{
    remove_all_filters('sanitize_option_' . CRMOC_OPTION);
    update_option(CRMOC_OPTION, array_merge(crmoc_defaults(), $a));
}

const CRMOC_T_CRM = 'https://crm.ejemplo.test';

WP_CLI::log('-- Chat del CRM Omnicanal');

$d = crmoc_defaults();
crmoc_t($d['enabled'] === false && $d['api_key'] === '' && $d['api_base'] === '', 'por defecto está apagado, sin clave y sin URL del CRM');

delete_option(CRMOC_OPTION);
crmoc_t(crmoc_script_tag() === '', 'sin ajustes guardados no se imprime nada');

crmoc_t_set(['enabled' => false, 'api_key' => 'clave_123', 'api_base' => CRMOC_T_CRM]);
crmoc_t(crmoc_script_tag() === '', 'apagado no se imprime aunque tenga clave y URL');

crmoc_t_set(['enabled' => true, 'api_key' => '', 'api_base' => CRMOC_T_CRM]);
crmoc_t(crmoc_script_tag() === '', 'prendido sin clave no se imprime');

crmoc_t_set(['enabled' => true, 'api_key' => 'clave_123', 'api_base' => '']);
crmoc_t(crmoc_script_tag() === '', 'prendido sin URL del CRM no se imprime');

crmoc_t_set(['enabled' => true, 'api_key' => 'clave_123', 'api_base' => CRMOC_T_CRM, 'greeting' => 'Hola "amiga" <b>', 'title' => 'Bot']);
$h = crmoc_script_tag();
crmoc_t(str_contains($h, 'src="' . CRMOC_T_CRM . '/widget.js"') && str_contains($h, 'data-api-key="clave_123"')
    && str_contains($h, 'data-api-base="' . CRMOC_T_CRM . '"') && str_contains($h, '<script defer'), 'prendido imprime widget.js con la clave y la URL del CRM');
crmoc_t(str_contains($h, 'data-title="Bot"') && str_contains($h, 'data-brand="#DBE09E"') && str_contains($h, 'data-typing-text="Escribiendo…"')
    && str_contains($h, 'data-closed-text=') && str_contains($h, 'data-privacy-url=""'), 'imprime los textos, el color y el enlace de privacidad');
crmoc_t(!str_contains($h, '<b>') && str_contains($h, '&quot;amiga&quot;'), 'los textos van escapados');

crmoc_t_set(['enabled' => true, 'api_key' => 'clave_123', 'api_base' => 'http://otro-sitio.cl']);
crmoc_t(crmoc_script_tag() === '', 'con una URL http que no es localhost no se imprime');

add_filter('crmoc_show', '__return_false');
crmoc_t_set(['enabled' => true, 'api_key' => 'clave_123', 'api_base' => CRMOC_T_CRM]);
crmoc_t(crmoc_script_tag() === '', 'el filtro crmoc_show puede ocultarlo');
remove_filter('crmoc_show', '__return_false');

// Sanitizador (lo que guarda el formulario de Ajustes → Chat del CRM).
$s = crmoc_sanitize([
    'enabled' => '1', 'api_key' => 'ab c<script>_-9', 'api_base' => CRMOC_T_CRM . '/', 'brand' => 'rojo',
    'greeting' => '  <i>Hola</i>  ', 'title' => '', 'privacy_url' => 'javascript:alert(1)',
]);
crmoc_t($s['enabled'] === true && $s['api_key'] === 'abcscript_-9' && $s['api_base'] === CRMOC_T_CRM,
    'el sanitizador limpia la clave y quita la barra final de la URL');
crmoc_t($s['brand'] === '#DBE09E' && $s['greeting'] === 'Hola' && $s['title'] === 'Chat' && $s['privacy_url'] === '',
    'color inválido, HTML, texto vacío y enlace javascript: vuelven a valores seguros');
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => '', 'api_base' => CRMOC_T_CRM]);
crmoc_t($s['enabled'] === false, 'prendido sin clave se guarda apagado');
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => 'x', 'api_base' => '']);
crmoc_t($s['enabled'] === false, 'prendido sin URL del CRM se guarda apagado');
crmoc_t_set(['api_base' => 'https://crm-anterior.ejemplo.test']);
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => 'x', 'api_base' => 'ftp://crm.ejemplo.test']);
crmoc_t($s['api_base'] === 'https://crm-anterior.ejemplo.test' && $s['enabled'] === true, 'una URL inválida conserva la anterior si era válida');
crmoc_t_set(['api_base' => 'http://otro-sitio.cl']);
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => 'x', 'api_base' => 'ftp://crm.ejemplo.test']);
crmoc_t($s['api_base'] === '' && $s['enabled'] === false, 'si la anterior tampoco era válida, queda sin URL y apagado');
crmoc_t(crmoc_sanitize(['api_base' => 'http://localhost:8000'])['api_base'] === 'http://localhost:8000', 'acepta http://localhost para pruebas');

// Cambiar la URL del CRM exige unfiltered_html (en Multisite, solo superadministradores).
$crmoc_admin = is_multisite()
    ? (get_user_by('login', get_super_admins()[0] ?? '')->ID ?? 0)
    : (get_users(['role' => 'administrator', 'number' => 1, 'fields' => 'ID'])[0] ?? 0);
$crmoc_sin_html = static fn (array $caps, string $cap): array => $cap === 'unfiltered_html' ? ['do_not_allow'] : $caps;
$crmoc_otra = 'https://otro-crm.ejemplo.test';
wp_set_current_user((int) $crmoc_admin);
crmoc_t_set(['enabled' => true, 'api_key' => 'x', 'api_base' => CRMOC_T_CRM]);
crmoc_t(current_user_can('unfiltered_html') && crmoc_sanitize(['api_base' => $crmoc_otra])['api_base'] === $crmoc_otra, 'con unfiltered_html se puede cambiar la URL del CRM');
add_filter('map_meta_cap', $crmoc_sin_html, 10, 2);
crmoc_t(current_user_can('manage_options') && !current_user_can('unfiltered_html'), 'el usuario de prueba es administrador sin unfiltered_html');
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => 'nueva', 'api_base' => $crmoc_otra, 'title' => 'Bot']);
crmoc_t($s['api_base'] === CRMOC_T_CRM && in_array('api_base_cap', array_column(get_settings_errors(CRMOC_OPTION), 'code'), true), 'sin unfiltered_html se conserva la URL anterior y se avisa');
crmoc_t($s['enabled'] === true && $s['api_key'] === 'nueva' && $s['title'] === 'Bot', 'sin unfiltered_html se guardan los demás ajustes');
crmoc_t(crmoc_sanitize(['api_base' => ''])['api_base'] === CRMOC_T_CRM, 'sin unfiltered_html tampoco se puede borrar la URL');
crmoc_t_set([]);
$s = crmoc_sanitize(['enabled' => '1', 'api_key' => 'x', 'api_base' => $crmoc_otra]);
crmoc_t($s['api_base'] === '' && $s['enabled'] === false, 'sin unfiltered_html no se puede poner la primera URL');
remove_filter('map_meta_cap', $crmoc_sin_html, 10);
wp_set_current_user(0);

crmoc_t(has_action('wp_footer') !== false, 'el plugin se engancha a wp_footer');

// Logo de la página de ajustes: assets/logo.svg o assets/logo.png, si existe.
$crmoc_logo_dir = dirname(CRMOC_FILE) . '/assets';
$crmoc_tiene_logo = is_file($crmoc_logo_dir . '/logo.svg') || is_file($crmoc_logo_dir . '/logo.png');
if ($crmoc_tiene_logo) {
    crmoc_t(preg_match('#/assets/logo\.(svg|png)$#', crmoc_logo_url()) === 1, 'con logo en assets/ la página de ajustes lo usa');
} else {
    crmoc_t(crmoc_logo_url() === '', 'sin logo en assets/ la página de ajustes sale sin logo');
}

WP_CLI::log('');
WP_CLI::log(sprintf('== Resultado: %d OK, %d fallas', $GLOBALS['crmoc_t']['ok'], $GLOBALS['crmoc_t']['fail']));
