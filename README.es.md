# Kang CMS

[![English](https://img.shields.io/badge/Language-English-blue.svg)](README.md)
[![Español](https://img.shields.io/badge/Language-Español-green.svg)](README.es.md)
[![العربية](https://img.shields.io/badge/Language-العربية-yellow.svg)](README.ar.md)
[![中文](https://img.shields.io/badge/Language-中文-red.svg)](README.zh.md)
[![Français](https://img.shields.io/badge/Language-Français-purple.svg)](README.fr.md)
[![Deutsch](https://img.shields.io/badge/Language-Deutsch-orange.svg)](README.de.md)
[![हिंदी](https://img.shields.io/badge/Language-हिंदी-lightblue.svg)](README.hi.md)
[![日本語](https://img.shields.io/badge/Language-日本語-pink.svg)](README.ja.md)
[![Português](https://img.shields.io/badge/Language-Português-darkgreen.svg)](README.pt.md)
[![Русский](https://img.shields.io/badge/Language-Русский-cyan.svg)](README.ru.md)

Kang CMS - CMS simple, rápido y flexible.

Con Kang CMS, puedes crear tu propio sitio web o blog en solo segundos. Es completamente gratuito, de código abierto y fácil de usar. Kang CMS almacena el contenido en formato JSON, eliminando la necesidad de instalar o configurar una base de datos. Todo lo que necesitas es un servidor web con soporte PHP.

Como CMS de archivos planos, Kang CMS ofrece una flexibilidad y velocidad inigualables. Además, con soporte para código Markdown y HTML, crear y gestionar contenido nunca ha sido tan fácil.

> Kang CMS se basa en Bludit. Las actualizaciones de Bludit pueden sustituir el nombre y el logotipo de Kang CMS. Haz una copia de seguridad antes de actualizar.

## Recursos · Bludit

- [Plugins](https://plugins.bludit.com)
- [Temas](https://themes.bludit.com)
- [Documentación](https://docs.bludit.com)
- Noticias y anuncios en [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) y [Reddit](https://www.reddit.com/r/bludit/)
- Charla y chat en [Discord](https://discord.gg/CFaXEdZWds)
- Ayuda y soporte en [Foro](https://forum.bludit.org)
- Reportes de errores en [Github Issues](https://github.com/bludit/bludit/issues)

## Requisitos

- Servidor web con soporte PHP.
- PHP versión 8.0 o superior.
- Módulo PHP [mbstring](http://php.net/manual/en/book.mbstring.php) para soporte completo de UTF-8.
- Módulo PHP [gd](http://php.net/manual/en/book.image.php) para procesamiento de imágenes.
- Módulo PHP [dom](http://php.net/manual/en/book.dom.php) para manipulación de DOM.
- Módulo PHP [json](http://php.net/manual/en/book.json.php) para manipulación de JSON.

## Instalación

1. Extrae el archivo zip en un directorio, como `kang-cms`.
2. Sube el directorio `kang-cms` a tu servidor web o hosting.
3. Visita tu dominio (por ejemplo, https://example.com/kang-cms/).
4. Sigue el instalador de Kang CMS para configurar tu sitio.

## Instalación rápida para pruebas

```bash
cd kang-cms
php -S 127.0.0.1:8000
```

[http://127.0.0.1:8000/install.php](http://127.0.0.1:8000/install.php)

## Actualizar Bludit

> Kang CMS se basa en Bludit. Las actualizaciones de Bludit pueden sustituir el nombre y el logotipo de Kang CMS. Haz una copia de seguridad antes de actualizar.

Los siguientes pasos son válidos para actualizar a cualquier versión de Bludit de la misma versión mayor. La versión mayor es el primer dígito en el número de versión, por ejemplo, Bludit v3.x.

1. **Haz una copia de seguridad completa**, sin discusión aquí, copia de seguridad completa de los archivos y directorios. Eso significa copiar TODOS los archivos en una nueva carpeta.
2. **Recuerda qué versión de Bludit estás usando** para una posible reversión.
3. **Descarga la última versión** desde la [página oficial](https://www.bludit.com).
4. **Extrae el archivo zip**.
5. **Reemplaza los archivos existentes** con los nuevos archivos.
6. **Limpia la caché de tu navegador**, y por favor lee la nota a continuación.
7. **Inicia sesión en el área de administración** y verifica tu configuración.
8. Listo.

> **Nota:** Si tu sitio web está detrás de algún tipo de sistema de caché de servidor (por ejemplo, Cloudflare proporciona uno por defecto) necesitas purgar los archivos allí también. También es una buena idea limpiar la caché de tu navegador. Bludit intenta recargar los archivos con los nuevos, pero algunos componentes como TinyMCE pueden no recargarse y provocar problemas en la interfaz de usuario o generar errores de JavaScript.

## Apoya a Bludit

Bludit es de código abierto y gratuito para usar, pero si encuentras el proyecto útil y quieres apoyar su desarrollo, puedes contribuir en [Patreon](https://www.patreon.com/join/bludit). Como muestra de nuestra apreciación, los supporters recibirán Bludit PRO.

Si prefieres, también puedes hacer una donación única para comprarnos un café o una cerveza. Cada contribución nos ayuda a continuar mejorando Bludit y proporcionar la mejor experiencia posible a nuestros usuarios.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licencia

Kang CMS · Bludit · [MIT](LICENSE) · Copyright © 2015–2023 Diego Najar
