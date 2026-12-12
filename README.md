# Chat del CRM Omnicanal (plugin de WordPress)

Muestra en el sitio público el chat (`widget.js`) del CRM Omnicanal. Reutilizable para cualquier cliente: no trae
datos de ningún sitio en el código.

## Uso
1. Copiar la carpeta a `wp-content/plugins/crm-omnicanal-chat/` y activar el plugin.
2. **Ajustes → Chat del CRM**: clave pública del widget (CRM: *Conexiones → Chat en tu web*), URL del CRM
   (https), textos, color y enlace de privacidad. Prender «Mostrar el chat» y guardar.
3. En el CRM, agregar el dominio del sitio a los dominios permitidos del widget.

- Viene **apagado**; sin clave o sin URL del CRM no se prende.
- Imprime `<script defer src="{CRM}/widget.js" data-…>` en `wp_footer`, solo en el sitio público.
- Al guardar vacía la caché de página (WP Super Cache, W3 Total Cache, WP Rocket, LiteSpeed).
- Filtro `crmoc_show` para ocultarlo en algunas páginas:
  `add_filter('crmoc_show', fn ($show) => $show && !is_checkout());`
- Si el sitio usa Content-Security-Policy, permitir la URL del CRM en `script-src`, `img-src` y `connect-src`
  (https y wss).
- Desactivar el plugin quita el chat; borrarlo desde *Plugins* borra también sus ajustes (opción `crm_omnicanal_chat`).

## Logo
Pon `assets/logo.svg` (o `assets/logo.png`) y sale junto al título en *Ajustes → Chat del CRM*. Sin archivo, la
página sale sin logo. En la lista de Plugins WordPress solo muestra íconos de plugins publicados en wordpress.org.

## Empaquetar (zip para repartir)
    git archive --format=zip --prefix=crm-omnicanal-chat/ -o crm-omnicanal-chat-1.0.0.zip HEAD

`.gitattributes` deja fuera `tests/`, este README, `.gitignore`, `.gitattributes` y `assets/LEEME.md`. Lo que se
reparte lleva `readme.txt` (al estilo WordPress) y `LICENSE`. `Update URI: false` en la cabecera evita que WordPress
lo confunda con un plugin de wordpress.org del mismo nombre.

## Pruebas
En un WordPress de pruebas (home_url en localhost):

    wp eval-file wp-content/plugins/crm-omnicanal-chat/tests/run.php

Requiere PHP 8.2 o superior y WordPress 6.5 o superior.
