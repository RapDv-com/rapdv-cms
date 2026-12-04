<?php
/**
 * @var \RapDv\View\View $this
 * @var string $email
 */
?>
<div class="login-card">
  <h1 class="login-title">Check your email</h1>
  <p class="login-subtitle">We sent a verification code to:<br> <strong><?= $this->e($email) ?></strong>.
    <br><br>
    Enter it below to log in.
  </p>
  <?php $this->beginContent() ?>
    <?= $this->partial("rapdv/ui/Input", ["type" => "text", "name" => "code", "required" => true]) ?>
  <?= $this->endContent("rapdv/ui/SubmitForm", ["submitBtnClass" => "btn-primary w-100", "submitBtnIcon" => "bi-arrow-right", "submitText" => "Log In"]) ?>
  <p class="verify-email-hint">Didn't receive it? Check your spam folder.</p>
</div>
