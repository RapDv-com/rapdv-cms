<?php

declare(strict_types=1);

namespace App\Pages\Admin;

use RapDv\Database\FileStorageType;
use RapDv\Database\User;
use RapDv\Database\UserRole;
use RapDv\Database\UserStatus;
use RapDv\Files\Images;
use RapDv\Form\Form;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\Ui\Paginator;
use RapDv\View\View;

class UsersPage {
  private const MISSING_USER = "<div>This user doesn't exist.</div>";
  private const PHOTO_FIELD = "photo";

  public static function renderUsersList(Request $req): string {
    $count = User::query()->count();
    $from = Paginator::getFromPosition($req, $count);
    $users = User::query()->skip($from)->take(Paginator::ITEMS_PER_PAGE)->get();

    return View::render("admin/Users", ["req" => $req, "users" => $users, "count" => $count]);
  }

  public static function renderUser(Request $req): string {
    $user = User::findUserByEmail($req->params["email"] ?? null);
    if ($user === null) {
      return self::MISSING_USER;
    }

    return View::render("user/ProfileForm", [
      "title" => "Edit User",
      "user" => $user,
      "photoUrl" => $user->getPhotoSrc(),
      "roles" => UserRole::getAll(),
      "statuses" => UserStatus::getAll(),
      "isRoleLocked" => self::isLastAdmin($user)
    ]);
  }

  public static function updateUser(Request $req): string {
    $user = User::findUserByEmail($req->params["email"] ?? null);
    if ($user === null) {
      return self::MISSING_USER;
    }

    $params = Form::getParams($req, self::renderUser($req));
    if (!$params->success) {
      return self::renderUser($req);
    }

    try {
      $form = $params->form;
      $user->firstName = $form->getValue("firstName");
      $user->lastName = $form->getValue("lastName");

      // The last admin can't lose access
      if (!self::isLastAdmin($user)) {
        $user->role = $form->getValue("role");
        $user->status = $form->getValue("status");
      }

      $photoFile = $form->files[self::PHOTO_FIELD]->value ?? null;
      if ($photoFile !== null) {
        $user->photoId = Images::savePhoto($photoFile, FileStorageType::Database)->id;
      }

      $user->save();
      $req->flash(FlashType::Success, "Success! Your profile is updated.");
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
    }

    return self::renderUser($req);
  }

  private static function isLastAdmin(User $user): bool {
    return $user->isAdmin() && User::findAllValidAdmins()->count() <= 1;
  }
}
