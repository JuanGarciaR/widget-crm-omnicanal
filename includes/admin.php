<?php
/** Ajustes → Chat del CRM. */

if (!defined('ABSPATH')) {
    exit;
}

const CRMOC_PAGE = 'crm-omnicanal-chat';

add_action('admin_menu', static function (): void {
    add_options_page('Chat del CRM Imperial', 'Chat del CRM', 'manage_options', CRMOC_PAGE, 'crmoc_settings_page');
});

add_filter('plugin_action_links_' . plugin_basename(CRMOC_FILE), static function (array $links): array {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=' . CRMOC_PAGE)) . '">Ajustes</a>');
    return $links;
});

function crmoc_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $s     = crmoc_settings();
    $n     = CRMOC_OPTION;
    $field = static function (string $key, string $label, string $type = 'text', string $help = '') use ($s, $n): void {
        printf(
            '<tr><th scope="row"><label for="crmoc-%1$s">%2$s</label></th><td><input type="%3$s" id="crmoc-%1$s" name="%4$s[%1$s]" value="%5$s" class="regular-text">%6$s</td></tr>',
            esc_attr($key),
            esc_html($label),
            esc_attr($type),
            esc_attr($n),
            esc_attr((string) $s[$key]),
            $help !== '' ? '<p class="description">' . esc_html($help) . '</p>' : ''
        );
    };
    ?>
    <div class="wrap">
        <h1>
            <?php if (($logo = crmoc_logo_url()) !== '') : ?>
                <img src="<?php echo esc_url($logo); ?>" alt="" style="height:40px;width:auto;vertical-align:middle;margin-right:10px">
            <?php endif; ?>
            Chat del CRM Imperial
        </h1>
        <p>Muestra el chat del asistente del CRM Omnicanal en todas las páginas del sitio público. El dominio de este sitio debe estar en la lista de dominios permitidos del widget en el CRM.</p>
        <?php settings_errors(CRMOC_OPTION); ?>
        <form method="post" action="options.php">
            <?php settings_fields('crmoc'); ?>
            <table class="form-table" role="presentation">
                <tr><th scope="row">Mostrar el chat</th><td><label><input type="checkbox" name="<?php echo esc_attr($n); ?>[enabled]" value="1" <?php checked($s['enabled']); ?>> Prendido en el sitio público</label></td></tr>
                <?php
                $field('api_key', 'Clave del widget', 'text', 'En el CRM: Conexiones → Chat en tu web. Es la clave pública del widget (queda visible en el HTML del sitio).');
                $field('api_base', 'URL del CRM', 'url', 'Por ejemplo https://crm.tudominio.cl (sin barra final).');
                foreach (crmoc_text_fields() as $key => [, $label]) {
                    $field($key, $label);
                }
                $field('brand', 'Color', 'text', 'Hexadecimal, por ejemplo #1F6FEB.');
                $field('privacy_url', 'Enlace a la política de privacidad', 'url', 'Opcional. Se muestra en el encabezado del chat.');
                ?>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
