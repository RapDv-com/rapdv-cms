<?php

declare(strict_types=1);

namespace App\Pages\Base;

use RapDv\Html\Html;
use RapDv\Server\HttpError;

/**
 * Shown, when a page fails. Details are shown only in development.
 */
class ViewError {
  public static function render(\Throwable $error, bool $showDetails): string {
    $status = $error instanceof HttpError ? $error->status : null;

    ob_start() ?>
    <div>
      <h1><?= Html::e($error->getMessage()) ?></h1>
      <?php if ($status !== null): ?>
      <h2><?= Html::e($status) ?></h2>
      <?php endif ?>
      <?php if ($showDetails): ?>
      <pre><?= Html::e($error->getTraceAsString()) ?></pre>
      <?php endif ?>
    </div>
    <?php return ob_get_clean();
  }
}
