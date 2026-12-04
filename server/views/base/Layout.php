<?php
/**
 * Layout of all pages
 *
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var string $appName
 * @var string $title
 * @var string $description
 * @var string $canonicalUrl
 * @var bool $disableIndexing
 * @var string $content
 * @var string $clientFilesId
 * @var string|null $photoSrc
 */

use RapDv\Database\UserRole;
use RapDv\Role;
use RapDv\Server\ClientFiles;

$iconSizes = [152, 144, 120, 114, 76, 72];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $this->e($title) ?></title>
  <meta name="description" content="<?= $this->e($description) ?>">
  <?php if ($disableIndexing): ?>
  <meta name="robots" content="noindex,nofollow">
  <?php endif ?>

  <meta name="author" content="Konrad Gadzinowski">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black">
  <meta name="viewport" content="user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, width=device-width, minimal-ui">
  <link rel="canonical" href="<?= $this->e($canonicalUrl) ?>">

  <link rel="manifest" href="/assets/manifest.json">
  <link rel="icon" sizes="192x192" href="/assets/icons/192.png">
  <link rel="icon" sizes="128x128" href="/assets/icons/128.png">
  <?php foreach ($iconSizes as $size): ?>
  <link rel="apple-touch-icon-precomposed" sizes="<?= $size ?>x<?= $size ?>" href="/assets/icons/<?= $size ?>.png">
  <?php endforeach ?>
  <link rel="apple-touch-icon-precomposed" href="/assets/icons/57.png">
  <link rel="icon" href="/client/assets/favicon.svg">

  <?= $this->partial("rapdv/layout/ClientLibraries", ["clientFilesId" => $clientFilesId]) ?>
  <link rel="stylesheet" href="<?= $this->e(ClientFiles::url("client/App.css", $clientFilesId)) ?>">
  <script type="module" src="<?= $this->e(ClientFiles::url("client/App.js", $clientFilesId)) ?>"></script>
</head>
<body id="body">
  <header>
    <?php $this->beginContent() ?>
      <ul class="navbar-nav me-auto"></ul>
      <ul class="navbar-nav ms-auto">
        <?= $this->partial("rapdv/ui/NavLink", ["href" => "/log-in", "label" => "Log In", "icon" => "bi bi-box-arrow-in-left", "req" => $req, "restrictions" => [Role::Guest]]) ?>
        <?= $this->partial("rapdv/ui/NavLink", ["href" => "/publish", "label" => "Publish", "req" => $req, "restrictions" => [UserRole::Admin, "Writer"]]) ?>
        <?= $this->partial("rapdv/ui/NavLink", ["href" => "/users", "label" => "Users", "req" => $req, "restrictions" => [UserRole::Admin]]) ?>
        <?= $this->partial("rapdv/ui/NavDropdown", [
          "title" => $req->user?->email ?? "",
          "icon" => $photoSrc,
          "req" => $req,
          "restrictions" => [Role::LoggedIn],
          "items" => [
            ["href" => "/profile", "label" => "Profile"],
            ["href" => "/log-out", "label" => "Log out"]
          ]
        ]) ?>
        <?= $this->partial("rapdv/ui/NavLink", ["href" => "/feed", "html" => "<span class=\"d-lg-none\">RSS Feed</span>", "icon" => "bi bi-rss", "target" => "_blank", "req" => $req]) ?>
      </ul>
    <?= $this->endContent("rapdv/ui/Nav", ["appName" => $appName, "class" => "navbar-dark bg-dark"]) ?>
  </header>
  <main>
    <?= $this->partial("rapdv/ui/FlashMessages", ["req" => $req]) ?>
    <?= $content ?>
  </main>
  <?php $this->beginContent() ?>
    Company Inc © <?= date("Y") ?>
    <a href="/terms">Terms and Conditions</a>
    <a href="/privacy">Privacy Policy</a>
  <?= $this->endContent("rapdv/ui/Footer") ?>
</body>
</html>
