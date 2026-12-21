# Kang

Kang stores site data in JSON files and supports Markdown and HTML. You can run it without a separate database server.

## Installation

### Docker

Clone the repository and start Kang with Docker Compose.

```bash
git clone https://github.com/gamj19/kang-cms.git
cd kang-cms
docker compose up --build -d
```

Open [the Kang installer](http://localhost:8080/install.php) and set an admin password. The default port is `8080`. To use a different port, run `KANG_PORT=8081 docker compose up --build -d` and open the installer on port `8081`.

The `kang-content` Docker volume keeps posts, users, settings, and uploads across container rebuilds. Run `docker compose down` to stop the site and keep its data. Add custom plugins or themes to the project before rebuilding the image.

### PHP web server

1. Clone the repository or download a release archive. Copy the project files to your PHP web server, including the hidden `.htaccess` file.
2. Use PHP 8.0 or newer with the mbstring, json, gd, dom, session, and fileinfo extensions. Make sure PHP can write to `kang-content` and set up URL rewriting.
3. Visit the installation directory, for example `https://example.com/kang-cms/`. Choose a language and set an admin password.
4. Open `/admin/` under your site URL. Use **Settings → General** to change your title, slogan, and social links.

## Updates and compatibility

Use the [Kang releases page](https://github.com/gamj19/kang-cms/releases) for updates. Automatic core updates require a signed Kang release feed.

1. Back up the entire site and take it offline while replacing files.
2. If the existing site uses `bl-content`, move that directory to `kang-content`. Use your existing directory in place of the empty one from the release. It contains your posts, uploads, users, and settings.
3. Install the release files. Move custom plugins and themes into `kang-plugins` and `kang-themes` and update hardcoded paths and asset names. Use the `KANG` guard and `KANG_*` constants in custom PHP extensions.
4. Use the release's `.htaccess` with the correct `RewriteBase` for your site. If you manage your own rewrite rules, protect the private directories under `kang-content` and map old `bl-content/uploads/` URLs to `kang-content/uploads/` to keep existing media links working.
5. Bring the site back online and sign in again.

See the [security policy](SECURITY.md) for private reporting.

## Plugins

Manage bundled plugins under **Plugins** in the admin panel. On a PHP web server with a writable plugins directory, open **Plugins → Add a plugin** to upload and activate a ZIP file. A signed Kang plugin catalog can be configured in `kang-kernel/boot/variables.php`.

## Custom fields

Open **Settings → Custom fields** and define fields as a JSON object. This example adds a **Source** text field to the editor.

```json
{
  "source": {
    "type": "string",
    "label": "Source",
    "placeholder": "Source name"
  }
}
```

Use `"type": "bool"` for a checkbox. Set `"position": "top"` or `"position": "bottom"` to place a field above or below the editor.

## HTTP API

Activate the **API** plugin under **Plugins** and copy the token from its settings. To read published pages, send a `GET` request to `/api/pages` with the `Authorization: Bearer <token>` header. Include your site's install path before `/api/pages` if Kang is installed in a subdirectory.

## Reverse proxies

Kang reads the client IP from `REMOTE_ADDR`. Behind a reverse proxy, configure your web server to set it from a trusted proxy so login throttling and visitor statistics use the correct IP. See [Apache mod_remoteip](https://httpd.apache.org/docs/current/mod/mod_remoteip.html) or the [nginx real IP module](https://nginx.org/en/docs/http/ngx_http_realip_module.html).

## Credits and license

Kang is based on [Bludit](https://github.com/bludit/bludit), originally developed by Diego Najar.

[MIT license](LICENSE) · Copyright © 2015–2023 Diego Najar
