<?php
/**
 * @var \RapDv\View\View $this
 * @var \Throwable $error
 * @var bool $showDetails
 */

use RapDv\Server\HttpError;

$status = $error instanceof HttpError ? $error->status : null;
?>
<div>
  <h1><?= $this->e($error->getMessage()) ?></h1>
  <?php if ($status !== null): ?>
  <h2><?= $this->e($status) ?></h2>
  <?php endif ?>
  <?php if ($showDetails): ?>
  <pre><?= $this->e($error->getTraceAsString()) ?></pre>
  <?php endif ?>
</div>
