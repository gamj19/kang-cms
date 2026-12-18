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

Kang CMS - シンプルで高速で柔軟なCMS。

Kang CMSを使えば、数秒で自分のウェブサイトやブログを作成できます。完全に無料でオープンソースで使いやすいです。Kang CMSはコンテンツをJSON形式で保存するため、データベースのインストールや設定は必要ありません。必要なのはPHPをサポートするウェブサーバーだけです。

フラットファイルCMSとして、Kang CMSは比類のない柔軟性と速度を提供します。さらに、MarkdownとHTMLコードのサポートにより、コンテンツの作成と管理がこれまで以上に簡単になりました。

> Kang CMS は Bludit をベースにしています。Bludit の更新で Kang CMS の名前やロゴが上書きされることがあります。更新前にバックアップを作成してください。

## リソース · Bludit

- [プラグイン](https://plugins.bludit.com)
- [テーマ](https://themes.bludit.com)
- [ドキュメント](https://docs.bludit.com)
- ニュースと発表は[Twitter](https://twitter.com/bludit)、[Facebook](https://www.facebook.com/bluditcms)、[Reddit](https://www.reddit.com/r/bludit/)で
- トークとチャットは[Discord](https://discord.gg/CFaXEdZWds)で
- ヘルプとサポートは[フォーラム](https://forum.bludit.org)で
- バグレポートは[Github Issues](https://github.com/bludit/bludit/issues)で

## 要件

- PHPをサポートするウェブサーバー。
- PHPバージョン8.0以上。
- UTF-8の完全サポートのためのPHP [mbstring](http://php.net/manual/en/book.mbstring.php)モジュール。
- 画像処理のためのPHP [gd](http://php.net/manual/en/book.image.php)モジュール。
- DOM操作のためのPHP [dom](http://php.net/manual/en/book.dom.php)モジュール。
- JSON操作のためのPHP [json](http://php.net/manual/en/book.json.php)モジュール。

## インストール

1. zipファイルをディレクトリに展開、例えば`kang-cms`。
2. `kang-cms`ディレクトリをウェブサーバーまたはホスティングにアップロード。
3. ドメインにアクセス（例: https://example.com/kang-cms/）。
4. Kang CMSインストーラーに従ってサイトを設定。

## テストのためのクイックインストール

```bash
cd kang-cms
php -S 127.0.0.1:8000
```

[http://127.0.0.1:8000/install.php](http://127.0.0.1:8000/install.php)

## Bluditのアップグレード

> Kang CMS は Bludit をベースにしています。Bludit の更新で Kang CMS の名前やロゴが上書きされることがあります。更新前にバックアップを作成してください。

Bluditをアップグレードする前に、**必ずサイトをバックアップしてください**。これには以下が含まれます:
- `bl-content/` フォルダ全体（ページ、データベース、メディア、設定を含みます）
- テーマやプラグインへのカスタマイズ

### アップグレード手順

1. **最新バージョンをダウンロード**: [公式ウェブサイト](https://www.bludit.com)または[GitHub](https://github.com/bludit/bludit/releases)からBluditの最新バージョンを入手

2. **バックアップを作成**: 以下のフォルダを安全な場所にコピー:
   - `bl-content/`（最も重要 - すべてのデータが含まれています）
   - 変更したカスタムテーマやプラグイン

3. **古いフォルダを削除**: 現在のBluditインストールから以下のフォルダを削除:
   - `bl-kernel/`
   - `bl-languages/`
   - `bl-plugins/`
   - `bl-themes/`

4. **新しいファイルをアップロード**: 新しいBluditパッケージから以下をアップロード:
   - `bl-kernel/`
   - `bl-languages/`
   - `bl-plugins/`
   - `bl-themes/`
   - `index.php`
   - `install.php`
   - `.htaccess`（存在する場合）

5. **コンテンツを保持**: `bl-content/` フォルダは**置き換えないでください** - すべてのデータが含まれています

6. **Bluditを更新**: ブラウザでサイトを開きます。Bluditは新しいバージョンを検出し、自動的にアップグレードプロセスを実行します

7. **サイトを検証**: アップグレード後:
   - 管理パネルにログイン
   - コンテンツが正しく表示されることを確認
   - テーマとプラグインをテスト
   - 設定を確認

8. **キャッシュをクリア**: 問題が発生した場合:
   - ブラウザのキャッシュをクリア
   - キャッシングプラグインを使用している場合は、そのキャッシュをクリア
   - エラーがないかサーバーログを確認

> **注意**: Bluditはすべてのデータを`bl-content/databases/`にJSONファイルとして保存します。このフォルダを無傷に保つ限り、データは安全です。

## Bluditをサポート

Bluditはオープンソースで無料ですが、プロジェクトが有用だと感じて開発をサポートしたい場合は、[Patreon](https://www.patreon.com/join/bludit)で貢献できます。私たちの感謝の印として、サポーターはBludit PROを受け取ります。

好みに応じて、コーヒーやビールを買うための1回限りの寄付も可能です。すべての貢献がBluditの改善とユーザーへの最高の体験提供に役立ちます。

- [PayPal](https://www.paypal.me/bludit/10)
- BTC (Bitcoin): [bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph](https://www.blockchain.com/explorer/addresses/btc/bc1qtets5pdj73uyysjpegfh2gar4pfywra4rglcph)
- ETH (Ethereum): [0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7](https://www.blockchain.com/explorer/addresses/eth/0x0d7D58D848aA5f175D75Ce4bC746bAC107f331b7)

## ライセンス

Kang CMS · Bludit · [MIT](LICENSE) · Copyright © 2015–2023 Diego Najar
