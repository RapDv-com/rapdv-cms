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
use RapDv\Mailer\Mailer;
use RapDv\RapDvApp;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\System\Env;
use RapDv\Text\TextUtils;
use RapDv\View\View;

class LogInPage {
  public static function render(Request $req): string {
    return View::render("login/LogIn", ["req" => $req, "turnstileSiteKey" => Env::get("CLOUDFLARE_TURNSLIDE_KEY_CLIENT", "")]);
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
