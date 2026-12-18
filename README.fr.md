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

Kang CMS - le CMS simple, rapide et flexible.

Avec Kang CMS, vous pouvez créer votre propre site web ou blog en quelques secondes. Il est complètement gratuit, open-source et facile à utiliser. Kang CMS stocke le contenu au format JSON, éliminant le besoin d'installer ou de configurer une base de données. Tout ce dont vous avez besoin est un serveur web avec support PHP.

En tant que CMS flat-file, Kang CMS offre une flexibilité et une vitesse inégalées. De plus, avec le support pour le code Markdown et HTML, créer et gérer du contenu n'a jamais été aussi simple.

> Kang CMS est basé sur Bludit. Les mises à jour de Bludit peuvent remplacer le nom et le logo de Kang CMS. Sauvegardez le site avant toute mise à jour.

## Ressources · Bludit

- [Plugins](https://plugins.bludit.com)
- [Thèmes](https://themes.bludit.com)
- [Documentation](https://docs.bludit.com)
- Actualités et annonces sur [Twitter](https://twitter.com/bludit), [Facebook](https://www.facebook.com/bluditcms) et [Reddit](https://www.reddit.com/r/bludit/)
- Discussion et chat sur [Discord](https://discord.gg/CFaXEdZWds)
- Aide et support sur [Forum](https://forum.bludit.org)
- Rapports de bugs sur [Github Issues](https://github.com/bludit/bludit/issues)

## Exigences

- Serveur web avec support PHP.
- PHP version 8.0 ou supérieure.
- Module PHP [mbstring](http://php.net/manual/en/book.mbstring.php) pour un support UTF-8 complet.
- Module PHP [gd](http://php.net/manual/en/book.image.php) pour le traitement d'images.
- Module PHP [dom](http://php.net/manual/en/book.dom.php) pour la manipulation DOM.
- Module PHP [json](http://php.net/manual/en/book.json.php) pour la manipulation JSON.

## Installation

1. Extrayez le fichier zip dans un répertoire, tel que `kang-cms`.
2. Téléchargez le répertoire `kang-cms` sur votre serveur web ou hébergement.
3. Visitez votre domaine (par exemple, https://example.com/kang-cms/).
4. Suivez l'installateur Kang CMS pour configurer votre site.

## Installation rapide pour tests

```bash
cd kang-cms
php -S 127.0.0.1:8000
```

[http://127.0.0.1:8000/install.php](http://127.0.0.1:8000/install.php)

## Mettre à jour Bludit

> Kang CMS est basé sur Bludit. Les mises à jour de Bludit peuvent remplacer le nom et le logo de Kang CMS. Sauvegardez le site avant toute mise à jour.

Avant de mettre à jour Bludit, **faites toujours une sauvegarde de votre site**. Cela inclut :
- L'intégralité du dossier `bl-content/` (contient vos pages, bases de données, médias, paramètres)
- Toute personnalisation apportée aux thèmes ou plugins

### Étapes de mise à jour

1. **Téléchargez la dernière version** : Obtenez la dernière version de Bludit depuis le [site officiel](https://www.bludit.com) ou [GitHub](https://github.com/bludit/bludit/releases)

2. **Créez une sauvegarde** : Copiez les dossiers suivants dans un endroit sûr :
   - `bl-content/` (le plus important - contient toutes vos données)
   - Tout thème ou plugin personnalisé que vous avez modifié

3. **Supprimez les anciens dossiers** : De votre installation Bludit actuelle, supprimez ces dossiers :
   - `bl-kernel/`
   - `bl-languages/`
   - `bl-plugins/`
   - `bl-themes/`

4. **Téléversez les nouveaux fichiers** : Depuis le nouveau package Bludit, téléversez :
   - `bl-kernel/`
   - `bl-languages/`
   - `bl-plugins/`
   - `bl-themes/`
   - `index.php`
   - `install.php`
   - `.htaccess` (si présent)

5. **Conservez votre contenu** : **NE remplacez PAS** le dossier `bl-content/` - il contient toutes vos données

6. **Mettez à jour Bludit** : Ouvrez votre site dans un navigateur. Bludit détectera la nouvelle version et exécutera automatiquement le processus de mise à jour

7. **Vérifiez votre site** : Après la mise à jour :
   - Connectez-vous au panneau d'administration
   - Vérifiez que votre contenu s'affiche correctement
   - Testez les thèmes et plugins
   - Vérifiez vos paramètres

8. **Videz le cache** : Si vous rencontrez des problèmes :
   - Videz le cache de votre navigateur
   - Si vous utilisez un plugin de mise en cache, videz son cache
   - Vérifiez les journaux du serveur pour les erreurs

> **Note** : Bludit stocke toutes vos données sous forme de fichiers JSON dans `bl-content/databases/`. Tant que vous conservez ce dossier intact, vos données sont en sécurité.

## Soutenir Bludit

Bludit est open-source et gratuit à utiliser, mais si vous trouvez le projet utile et souhaitez soutenir son développement, vous pouvez contribuer sur [Patreon](https://www.patreon.com/join/bludit). En signe de notre appréciation, les supporters recevront Bludit PRO.

Si vous préférez, vous pouvez également faire un don unique pour nous offrir un café ou une bière. Chaque contribution nous aide à continuer d'améliorer Bludit et à fournir la meilleure expérience possible à nos utilisateurs.

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## Licence

Kang CMS · Bludit · [MIT](LICENSE) · Copyright © 2015–2023 Diego Najar
