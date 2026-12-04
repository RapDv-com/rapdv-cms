<?php

declare(strict_types=1);

namespace App\Pages\Admin;

use App\Pages\User\ProfilePage;
use RapDv\Database\FileStorageType;
use RapDv\Database\User;
use RapDv\Database\UserRole;
use RapDv\Database\UserStatus;
use RapDv\Files\Images;
use RapDv\Form\Form;
use RapDv\Html\Html;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\Ui\Paginator;

use function RapDv\Ui\{Link, ListTable, Pagination};

class UsersPage {
  private const MISSING_USER = "<div>This user doesn't exist.</div>";

  public static function renderUsersList(Request $req): string {
    $count = User::query()->count();
    $from = Paginator::getFromPosition($req, $count);
    $users = User::query()->skip($from)->take(Paginator::ITEMS_PER_PAGE)->get();

    ob_start() ?>
    <div class="users-page">
      <h1 class="users-page-title">Users</h1>
      <?php if ($users->isEmpty()): ?>
      <p class="users-empty">No users found.</p>
      <?php else: ?>
      <div class="users-table-wrap">
        <?= ListTable(class: "users-table", data: $users->all(), fields: [
          ["key" => "firstName"],
          ["key" => "lastName"],
          ["key" => "email", "custom" => static fn (User $user): string => Html::e($user->email)],
          ["key" => "edit", "title" => "", "custom" => static fn (User $user): string => Link(
            href: "/user/" . rawurlencode((string) $user->email),
            label: "Edit",
            class: "users-edit-link"
          )]
        ]) ?>
      </div>
      <?php endif ?>
      <?= Pagination(req: $req, itemsCount: $count) ?>
    </div>
    <?php return ob_get_clean();
  }

  public static function renderUser(Request $req): string {
    $user = User::findUserByEmail($req->params["email"] ?? null);
    if ($user === null) {
      return self::MISSING_USER;
    }

    return ProfilePage::renderForm(
      title: "Edit User",
      user: $user,
      roles: UserRole::getAll(),
      statuses: UserStatus::getAll(),
      isRoleLocked: self::isLastAdmin($user)
    );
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

      $photoFile = $form->files[ProfilePage::PHOTO_FIELD]->value ?? null;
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
