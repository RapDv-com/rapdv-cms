<?php
/**
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var string $turnstileSiteKey
 */
?>
<div class="login-card">
  <?= $this->partial("rapdv/ui/PageId", ["id" => "login"]) ?>
  <h1 class="login-title">Welcome</h1>
  <p class="login-subtitle">No account needed. Just enter your email to get started.</p>
  <?php $this->beginContent() ?>
    <?= $this->partial("rapdv/ui/Input", ["type" => "email", "name" => "email", "req" => $req, "required" => true]) ?>
    <div id="cloudFlareTurnslide" class="mb-3" style="overflow: hidden" data-sitekey="<?= $this->e($turnstileSiteKey) ?>"></div>
  <?= $this->endContent("rapdv/ui/SubmitForm", ["submitBtnClass" => "btn-primary w-100", "submitBtnIcon" => "bi-arrow-right", "submitText" => "Continue"]) ?>
  <div class="login-divider"><span>or</span></div>
  <?= $this->partial("rapdv/ui/Link", ["href" => "/log-in/google", "icon" => "bi-google", "class" => "btn btn-outline-secondary w-100 noPjax", "label" => "Continue with Google"]) ?>
  <p class="login-terms">
    By logging in, you accept our <a href="/terms" target="_blank">terms and conditions</a> and <a href="/privacy" target="_blank">privacy policy</a>.
  </p>
</div>
