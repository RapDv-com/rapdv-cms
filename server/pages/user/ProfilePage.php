<?php

declare(strict_types=1);

namespace App\Pages\User;

use RapDv\Database\FileStorageType;
use RapDv\Files\Images;
use RapDv\Form\Form;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\View\View;

class ProfilePage {
  private const PHOTO_FIELD = "photo";

  public static function render(Request $req): string {
    return View::render("user/ProfileForm", [
      "title" => "Profile",
      "user" => $req->user,
      "photoUrl" => $req->user?->getPhotoSrc()
    ]);
  }

  public static function edit(Request $req): string {
    $params = Form::getParams($req, self::render($req));
    if (!$params->success) {
      return self::render($req);
    }

    try {
      $user = $req->user;
      $user->firstName = $params->form->getValue("firstName");
      $user->lastName = $params->form->getValue("lastName");

      $photoFile = $params->form->files[self::PHOTO_FIELD]->value ?? null;
      if ($photoFile !== null) {
        $user->photoId = Images::savePhoto($photoFile, FileStorageType::Database)->id;
      }

      $user->save();
      $req->flash(FlashType::Success, "Success! Your profile is updated.");
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
    }

    return self::render($req);
  }
}
