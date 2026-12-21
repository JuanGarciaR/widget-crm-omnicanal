# Chat del CRM Omnicanal para WordPress

Agrega a tu sitio WordPress el chat de tu **CRM Omnicanal**, sin tocar código. Tus visitantes escriben desde un botón
flotante, les responde el asistente de tu CRM y la conversación queda en el CRM.

**[Descargar la última versión (zip)](https://github.com/JuanGarciaR/widget-crm-omnicanal/releases/latest/download/crm-omnicanal-chat.zip)**
· [Ver los cambios de cada versión](https://github.com/JuanGarciaR/widget-crm-omnicanal/releases)

## Para qué sirve

- Atender a tus visitantes en la web con el mismo CRM que usas para tus otros canales.
- Poner el chat en todas las páginas públicas sin editar el tema ni pegar código.
- Adaptar los textos y el color a tu marca desde el panel de WordPress.

El plugin solo muestra el chat. Las respuestas, los agentes y las conversaciones se gestionan en el CRM.

## Qué necesitas

- Un CRM Omnicanal funcionando con `https://` y con el canal **Chat en tu web** activo.
- WordPress 6.5 o superior y PHP 8.2 o superior.
- Un usuario administrador de WordPress. En una red Multisite, un superadministrador.

## Instalación

1. Descarga el [zip del plugin](https://github.com/JuanGarciaR/widget-crm-omnicanal/releases/latest/download/crm-omnicanal-chat.zip). No lo descomprimas.
2. En WordPress, ve a **Plugins → Añadir nuevo → Subir plugin**.
3. Elige el zip, pulsa **Instalar ahora** y luego **Activar**.

El chat viene apagado: no se muestra hasta que lo configures.

## Configuración

### 1. En tu CRM

En **Conexiones → Chat en tu web**:

1. Copia la **Clave pública del chat**.
2. En **Dominios permitidos**, escribe el de tu sitio y pulsa **Guardar dominios**. Con `*.tunegocio.cl` cubres
   `tunegocio.cl`, `www.tunegocio.cl` y cualquier otro subdominio. Si tienes varios sitios, pon uno por línea.

> **No dejes vacía la lista de dominios.** Vacía, cualquier web puede usar tu chat, y el consumo del asistente lo pagas
> tú. Si tiene dominios pero falta el tuyo, el chat no funcionará en tu sitio.

### 2. En WordPress

En **Ajustes → Chat del CRM**, completa los campos, marca **Mostrar el chat** y guarda.

| Campo | Qué poner |
|---|---|
| **Mostrar el chat** | Enciende o apaga el chat en el sitio |
| **Clave del widget** | La clave pública que copiaste del CRM. Obligatoria |
| **URL del CRM** | La dirección de tu CRM, por ejemplo `https://crm.tunegocio.cl`. Obligatoria |
| **Título** | Nombre que se ve en el encabezado del chat |
| **Saludo** | Primer mensaje que lee el visitante |
| **Subtítulo** | Texto bajo el título, por ejemplo «Asistente virtual» |
| **Texto mientras escribe** | Aviso mientras se prepara la respuesta |
| **Texto de conversación cerrada** | Mensaje cuando la conversación se cierra |
| **Color** | Color del chat en hexadecimal, por ejemplo `#DBE09E`. Mejor uno claro: el texto que va encima es oscuro |
| **Enlace a la política de privacidad** | Opcional. Se muestra en el encabezado del chat |

### 3. Comprueba que funciona

Abre tu sitio en una ventana privada. El botón del chat aparece abajo a la derecha. Envía un mensaje y revisa que la
conversación llegue al CRM.

## Preguntas frecuentes

### No aparece el chat o no responde

Revisa, en este orden:

1. Que **Mostrar el chat** siga marcado. Si falta la clave o la URL, se apaga al guardar y sale un aviso.
2. Que la URL del CRM empiece con `https://`.
3. Que el dominio de tu sitio esté en los **Dominios permitidos** del CRM.
4. Que no estés viendo una copia en caché. Al guardar se vacía la de WP Super Cache, W3 Total Cache, WP Rocket y
   LiteSpeed; si usas otra caché o un CDN, vacíala a mano.
5. Si tu sitio usa Content-Security-Policy, que permita la URL del CRM en `script-src`, `img-src` y `connect-src`
   (en esta última, con `https://` y `wss://`).

### No puedo cambiar la URL del CRM

Tu usuario necesita el permiso `unfiltered_html`, porque esa URL decide qué código se carga en el sitio. En Multisite
solo lo tienen los superadministradores: uno de ellos debe poner la URL en cada sitio. Si tu sitio define
`DISALLOW_UNFILTERED_HTML`, no se puede cambiar desde los ajustes. El resto de los campos sí se puede editar.

### ¿La clave del widget es secreta?

No. Es pública y queda visible en el HTML de tu sitio. Lo que evita que otra web use tu chat es la lista de dominios
permitidos.

### ¿Puedo ocultarlo en algunas páginas?

Sí, con el filtro `crmoc_show`. Por ejemplo, para que no salga en el pago de WooCommerce, agrega esto al
`functions.php` de tu tema hijo o a un plugin de fragmentos:

```php
add_filter('crmoc_show', fn ($show) => $show && !is_checkout());
```

### ¿Cómo lo actualizo?

WordPress no avisa de las versiones nuevas, porque el plugin no está en wordpress.org. Descarga el zip más reciente,
súbelo en **Plugins → Añadir nuevo → Subir plugin** y elige **Reemplazar el actual**. Tus ajustes se conservan.

### ¿Qué pasa si lo desactivo o lo borro?

Al desactivarlo, el chat desaparece y tus ajustes se guardan. Al borrarlo, también se borran los ajustes; en Multisite,
los de todos los sitios de la red.

## Desarrollo y licencia

Para empaquetar el plugin, ejecutar las pruebas o cambiar el logo, consulta [CONTRIBUTING.md](CONTRIBUTING.md).

Creado por Juan García R. Licencia [GPL-2.0 o posterior](LICENSE).
