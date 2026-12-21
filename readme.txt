=== Chat del CRM Omnicanal ===
Tags: chat, chatbot, asistente, crm, whatsapp
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.2
Stable tag: 1.0.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Muestra en tu sitio el chat del asistente de tu CRM Omnicanal. Se configura en Ajustes → Chat del CRM y viene apagado.

== Description ==

Este plugin pone en todas las páginas públicas de tu sitio el chat de la web de tu **CRM Omnicanal**: el mismo asistente que responde por WhatsApp, Instagram o Messenger, ahora también en tu página.

* **Viene apagado.** No muestra nada hasta que pones la clave del widget y la URL de tu CRM, y lo prendes.
* **Solo en el sitio público.** No aparece en el escritorio de WordPress ni en el feed.
* **Textos y color a tu gusto:** título, saludo, subtítulo, texto mientras escribe, texto de conversación cerrada, color y enlace a tu política de privacidad.
* **Ligero:** solo agrega una etiqueta `<script defer>` al final de la página. El chat lo sirve tu CRM.
* **Sin datos de nadie en el código:** cada instalación usa su propio CRM y su propia clave.

Necesitas tener un CRM Omnicanal funcionando, con el canal **Chat en tu web** activo.

== Installation ==

1. En WordPress, ve a **Plugins → Añadir nuevo → Subir plugin**, elige el archivo `crm-omnicanal-chat.zip` y pulsa **Instalar ahora**. Luego, **Activar**.
2. En tu CRM, entra a **Conexiones → Chat en tu web** y copia la **clave del widget**.
3. En tu CRM, en esa misma tarjeta, agrega el **dominio de tu sitio** a los dominios permitidos del widget (por ejemplo `https://www.tunegocio.cl`). Si no lo agregas, el chat no carga.
4. En WordPress, ve a **Ajustes → Chat del CRM**:
   * **Clave del widget:** la que copiaste.
   * **URL del CRM:** la dirección de tu CRM, con `https://` y sin barra final (por ejemplo `https://crm.tunegocio.cl`).
   * Ajusta los textos y el color si quieres.
   * Marca **Mostrar el chat** y guarda.
5. Abre tu sitio en una ventana privada: el botón del chat aparece abajo a la derecha.

== Frequently Asked Questions ==

= No aparece el chat =

Revisa, en este orden:

* Que **Mostrar el chat** esté marcado. Si falta la clave o la URL del CRM, el plugin lo deja apagado al guardar y te avisa.
* Que la URL del CRM empiece con `https://`.
* Que el dominio de tu sitio esté en los **dominios permitidos** del widget en el CRM.
* Que no estés viendo una copia vieja en caché: el plugin vacía la caché de WP Super Cache, W3 Total Cache, WP Rocket y LiteSpeed al guardar, pero si usas otra caché o un CDN, vacíala a mano.

= Mi sitio tiene Content-Security-Policy =

Permite la URL de tu CRM en `script-src`, `img-src` y `connect-src` (en `connect-src`, con `https://` y con `wss://`).

= ¿La clave del widget es secreta? =

No. Es la clave **pública** del canal Chat en tu web y queda visible en el HTML de tu sitio, como cualquier widget de chat. Lo que protege tu CRM es la lista de dominios permitidos.

= ¿Puedo ocultarlo en algunas páginas? =

Sí, con el filtro `crmoc_show`. Por ejemplo, para que no salga en el pago de WooCommerce, agrega esto en el `functions.php` de tu tema hijo o en un plugin de fragmentos:

`add_filter( 'crmoc_show', fn ( $show ) => $show && ! is_checkout() );`

= ¿Cómo lo actualizo? =

Este plugin no se publica en wordpress.org, así que WordPress no avisa de versiones nuevas. Cuando recibas un zip nuevo, súbelo en **Plugins → Añadir nuevo → Subir plugin** y elige **Reemplazar el actual**. Tus ajustes se conservan.

= ¿Qué pasa si lo desactivo o lo borro? =

Al desactivarlo, el chat desaparece del sitio y tus ajustes se guardan. Al borrarlo desde **Plugins**, también se borran sus ajustes. En WordPress Multisite se borran los de todos los sitios de la red.

= ¿Por qué en la lista de Plugins sale un ícono genérico? =

WordPress solo muestra íconos en esa lista para los plugins publicados en wordpress.org. El logo se ve dentro de **Ajustes → Chat del CRM**.

== Changelog ==

= 1.0.2 =
* El título de la página de ajustes ahora es «Chat del CRM Imperial».
* WordPress Multisite: al borrar el plugin se borran los ajustes de todos los sitios de la red; antes solo se borraban los del sitio principal.

= 1.0.1 =
* Seguridad: para poner, cambiar o borrar la URL del CRM el usuario necesita el permiso `unfiltered_html`. En WordPress Multisite, el administrador de un sitio que no es superadministrador ya no puede cambiarla: se conserva la anterior y sale un aviso. Los demás ajustes se guardan igual.
* Si tu sitio define `DISALLOW_UNFILTERED_HTML`, la URL del CRM ya no se puede cambiar desde los ajustes; la que tienes guardada sigue funcionando.

= 1.0.0 =
* Primera versión: chat del CRM en el sitio público, ajustes en Ajustes → Chat del CRM con el logo de Imperio Agéntico, filtro `crmoc_show`, vaciado de caché al guardar y borrado de ajustes al desinstalar.
