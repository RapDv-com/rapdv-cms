<?php

declare(strict_types=1);

namespace App\Pages;

use RapDv\Auth\AuthEmailCodes;
use RapDv\Database\User;
use RapDv\Form\Form;
use RapDv\Html\Html;
use RapDv\RapDvApp;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;

use function RapDv\Ui\{Input, SubmitForm};

class VerifyEmailPage {
  public static function render(Request $req, Response $res, RapDvApp $app): ?string {
    $email = $req->params["email"] ?? "";
    $code = trim($req->params["code"] ?? "");
    if ($code !== "") {
      self::verifyEmailCode($req, $res, $email, $code, $app);
      return null;
    }

    return self::renderForm($email);
  }

  public static function verifyEmail(Request $req, Response $res, RapDvApp $app): ?string {
    $params = Form::getParams($req, self::renderForm($req->params["email"] ?? ""));
    if (!$params->success) {
      return self::render($req, $res, $app);
    }

    self::verifyEmailCode($req, $res, $req->params["email"] ?? "", (string) $params->form->getValue("code"), $app);
    return null;
  }

  private static function renderForm(string $email): string {
    ob_start() ?>
    <div class="login-card">
      <h1 class="login-title">Check your email</h1>
      <p class="login-subtitle">We sent a verification code to:<br> <strong><?= Html::e($email) ?></strong>.
        <br><br>
        Enter it below to log in.
      </p>
      <?= SubmitForm(submitBtnClass: "btn-primary w-100", submitBtnIcon: "bi-arrow-right", submitText: "Log In", children: [
        Input(name: "code", required: true)
      ]) ?>
      <p class="verify-email-hint">Didn't receive it? Check your spam folder.</p>
    </div>
    <?php return ob_get_clean();
  }

  private static function verifyEmailCode(Request $req, Response $res, string $email, string $code, RapDvApp $app): void {
    try {
      $redirectTo = LogInPage::getUrlOnSuccessfulLogin(User::findUserByEmail($email));
      AuthEmailCodes::verifyEmail($req, $email, $code, $app->getTranslations($req));
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
      $res->redirect("/verify-email/" . rawurlencode($email));
      return;
    }

    $req->flash(FlashType::Success, "Welcome!");
    $res->redirect($redirectTo);
  }
}
