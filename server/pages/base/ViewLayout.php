<?php

declare(strict_types=1);

namespace App\Pages\Base;

use App\App;
use RapDv\Database\UserRole;
use RapDv\Html\Html;
use RapDv\Role;
use RapDv\Server\ClientFiles;
use RapDv\Server\Request;

use function RapDv\Ui\{ClientLibraries, FlashMessages, Footer, Link, Nav, NavDropdown, NavDropdownItem, NavLink};

/**
 * Layout of all pages
 */
class ViewLayout {
  private const APPLE_ICON_SIZES = [152, 144, 120, 114, 76, 72];

  public static function render(
    Request $req,
    string $appName,
    string $title,
    string $description,
    string $canonicalUrl,
    bool $disableIndexing,
    string $content,
    string $clientFilesId
  ): string {
    ob_start() ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <title><?= Html::e($title) ?></title>
      <meta name="description" content="<?= Html::e($description) ?>">
      <?php if ($disableIndexing): ?>
      <meta name="robots" content="noindex,nofollow">
      <?php endif ?>

      <meta name="author" content="Konrad Gadzinowski">
      <meta name="mobile-web-app-capable" content="yes">
      <meta name="apple-mobile-web-app-capable" content="yes">
      <meta name="apple-mobile-web-app-status-bar-style" content="black">
      <meta name="viewport" content="user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, width=device-width, minimal-ui">
      <link rel="canonical" href="<?= Html::e($canonicalUrl) ?>">

      <link rel="manifest" href="/assets/manifest.json">
      <link rel="icon" sizes="192x192" href="/assets/icons/192.png">
      <link rel="icon" sizes="128x128" href="/assets/icons/128.png">
      <?php foreach (self::APPLE_ICON_SIZES as $size): ?>
      <link rel="apple-touch-icon-precomposed" sizes="<?= $size ?>x<?= $size ?>" href="/assets/icons/<?= $size ?>.png">
      <?php endforeach ?>
      <link rel="apple-touch-icon-precomposed" href="/assets/icons/57.png">
      <link rel="icon" href="/client/assets/favicon.svg">

      <?= ClientLibraries($clientFilesId) ?>
      <link rel="stylesheet" href="<?= Html::e(ClientFiles::url("client/App.css", $clientFilesId)) ?>">
      <script type="module" src="<?= Html::e(ClientFiles::url("client/App.js", $clientFilesId)) ?>"></script>
    </head>
    <body id="body">
      <header>
        <?= Nav(appName: $appName, class: "navbar-dark bg-dark", children: [self::renderNavLinks($req)]) ?>
      </header>
      <main>
        <?= FlashMessages($req) ?>
        <?= $content ?>
      </main>
      <?= Footer(children: [
        "Company Inc © " . date("Y"),
        Link(href: "/terms", label: "Terms and Conditions"),
        Link(href: "/privacy", label: "Privacy Policy")
      ]) ?>
    </body>
    </html>
    <?php return ob_get_clean();
  }

  private static function renderNavLinks(Request $req): string {
    ob_start() ?>
    <ul class="navbar-nav me-auto"></ul>
    <ul class="navbar-nav ms-auto">
      <?= NavLink(href: "/log-in", label: "Log In", icon: "bi bi-box-arrow-in-left", req: $req, restrictions: [Role::Guest]) ?>
      <?= NavLink(href: "/publish", label: "Publish", req: $req, restrictions: [UserRole::Admin, App::WRITER]) ?>
      <?= NavLink(href: "/users", label: "Users", req: $req, restrictions: [UserRole::Admin]) ?>
      <?= NavDropdown(title: $req->user?->email ?? "", icon: $req->user?->getPhotoSrc(), req: $req, restrictions: [Role::LoggedIn], children: [
        NavDropdownItem(href: "/profile", label: "Profile"),
        NavDropdownItem(href: "/log-out", label: "Log out")
      ]) ?>
      <?= NavLink(href: "/feed", html: "<span class=\"d-lg-none\">RSS Feed</span>", icon: "bi bi-rss", target: "_blank", req: $req) ?>
    </ul>
    <?php return ob_get_clean();
  }
}
