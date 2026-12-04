<?php

declare(strict_types=1);

namespace App\Pages;

use RapDv\Auth\Auth;
use RapDv\Auth\AuthEmailCodes;
use RapDv\Auth\AuthGoogle;
use RapDv\Cloudflare\Turnslide\CloudflareTurnstileServer;
use RapDv\Database\User;
use RapDv\Database\UserRole;
use RapDv\Form\Form;
use RapDv\Html\Html;
use RapDv\Mailer\Mailer;
use RapDv\RapDvApp;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\System\Env;
use RapDv\Text\TextUtils;

use function RapDv\Ui\{Input, Link, PageId, SubmitForm};

class LogInPage {
  public static function render(Request $req): string {
    $turnstileSiteKey = Env::get("CLOUDFLARE_TURNSLIDE_KEY_CLIENT", "");

    ob_start() ?>
    <div class="login-card">
      <?= PageId("login") ?>
      <h1 class="login-title">Welcome</h1>
      <p class="login-subtitle">No account needed. Just enter your email to get started.</p>
      <?= SubmitForm(submitBtnClass: "btn-primary w-100", submitBtnIcon: "bi-arrow-right", submitText: "Continue", children: [
        Input(name: "email", type: "email", req: $req, required: true),
        "<div id=\"cloudFlareTurnslide\" class=\"mb-3\" style=\"overflow: hidden\" data-sitekey=\"" . Html::e($turnstileSiteKey) . "\"></div>"
      ]) ?>
      <div class="login-divider"><span>or</span></div>
      <?= Link(href: "/log-in/google", label: "Continue with Google", icon: "bi-google", class: "btn btn-outline-secondary w-100 noPjax") ?>
      <p class="login-terms">
        By logging in, you accept our <a href="/terms" target="_blank">terms and conditions</a> and <a href="/privacy" target="_blank">privacy policy</a>.
      </p>
    </div>
    <?php return ob_get_clean();
  }

  public static function login(Request $req, Response $res, RapDvApp $app, Mailer $mailer): ?string {
    $params = Form::getParams($req, self::render($req));
    if (!$params->success) {
      return self::render($req);
    }

    $email = (string) $params->form->getValue("email");
    try {
      if (!TextUtils::isEmpty(Env::get("CLOUDFLARE_TURNSLIDE_KEY_SERVER")) && !CloudflareTurnstileServer::isRequestValidated($req)) {
        $req->flash(FlashType::Errors, "Please verify that you are not a robot 🤖");
        return self::render($req);
      }

      AuthEmailCodes::initLogIn($req, $email, $app->getBasicInfo(), $mailer, "", "", UserRole::User);
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
      return self::render($req);
    }

    $res->redirect("/verify-email/" . rawurlencode($email));
    return null;
  }

  public static function logout(Request $req, Response $res): void {
    Auth::logout($req);
    $req->flash(FlashType::Success, "Can't wait to see you again! 👋");
    $res->redirect("/log-in");
  }

  public static function loginWithGoogle(Request $req, Response $res): void {
    if (!AuthGoogle::isConfigured()) {
      $req->flash(FlashType::Errors, "Logging in with Google isn't available.");
      $res->redirect("/log-in");
      return;
    }
    AuthGoogle::authenticate($req, $res);
  }

  public static function loginWithGoogleCallback(Request $req, Response $res, RapDvApp $app): void {
    try {
      $user = AuthGoogle::handleCallback($req, $app);
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
      $res->redirect("/log-in");
      return;
    }

    $req->flash(FlashType::Success, "Welcome! It's great to see you!");
    $res->redirect(self::getUrlOnSuccessfulLogin($user));
  }

  public static function getUrlOnSuccessfulLogin(?User $user): string {
    return $user?->role === UserRole::Admin ? "/users" : "/";
  }
}
