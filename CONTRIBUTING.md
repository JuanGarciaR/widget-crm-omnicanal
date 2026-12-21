# Desarrollo del plugin

Para instalarlo y usarlo, consulta el [README](README.md).

## Cómo funciona
- Imprime `<script defer src="{CRM}/widget.js" data-…>` en `wp_footer`, solo en el sitio público.
- Los ajustes viven en una sola opción, `crm_omnicanal_chat`. El código no trae datos de ningún sitio.

## Logo
Pon `assets/logo.svg` (o `assets/logo.png`) y sale junto al título en *Ajustes → Chat del CRM*. Sin archivo, la
página sale sin logo. En la lista de Plugins WordPress solo muestra íconos de plugins publicados en wordpress.org.

## Pruebas
En un WordPress de pruebas (`home_url` en localhost o en un dominio `.test`):

    wp eval-file wp-content/plugins/crm-omnicanal-chat/tests/run.php

## Empaquetar (zip para repartir)
    git archive --format=zip --prefix=crm-omnicanal-chat/ -o crm-omnicanal-chat.zip HEAD

`.gitattributes` deja fuera `tests/`, `README.md`, este archivo, `.gitignore`, `.gitattributes` y `assets/LEEME.md`. Lo
que se reparte lleva `readme.txt` (al estilo WordPress) y `LICENSE`. `Update URI: false` en la cabecera evita que
WordPress lo confunda con un plugin de wordpress.org del mismo nombre.
