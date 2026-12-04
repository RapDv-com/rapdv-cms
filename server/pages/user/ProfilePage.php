<?php

declare(strict_types=1);

namespace App\Pages\User;

use RapDv\Database\FileStorageType;
use RapDv\Database\User;
use RapDv\Files\Images;
use RapDv\Form\Form;
use RapDv\Html\Html;
use RapDv\Server\FlashType;
use RapDv\Server\Request;

use function RapDv\Ui\{Input, Select, SubmitForm};

class ProfilePage {
  public const PHOTO_FIELD = "photo";

  public static function render(Request $req): string {
    return self::renderForm(title: "Profile", user: $req->user);
  }

  /**
   * Profile form, used by users for their own profile and by admins to edit users
   *
   * @param string[]|null $roles Shown only to admins
   * @param string[]|null $statuses Shown only to admins
   */
  public static function renderForm(string $title, User $user, ?array $roles = null, ?array $statuses = null, bool $isRoleLocked = false): string {
    ob_start() ?>
    <div class="profile-card">
      <h1 class="profile-title"><?= Html::e($title) ?></h1>
      <?= SubmitForm(submitText: "Save changes", children: [self::renderFields($user, $roles, $statuses, $isRoleLocked)]) ?>
    </div>
    <?php return ob_get_clean();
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

  /**
   * @param string[]|null $roles
   * @param string[]|null $statuses
   */
  private static function renderFields(User $user, ?array $roles, ?array $statuses, bool $isRoleLocked): string {
    ob_start() ?>
    <div class="profile-layout">
      <div class="profile-photo-col">
        <div class="profile-photo-wrap">
          <img src="<?= Html::e($user->getPhotoSrc()) ?>" class="profile-photo" alt="Profile photo">
        </div>
        <p class="profile-photo-hint">Upload a new photo</p>
        <?= Input(name: self::PHOTO_FIELD, type: "file", accept: "image/*") ?>
      </div>
      <div class="profile-fields-col">
        <?= Input(name: "email", type: "email", value: $user->email, readOnly: true) ?>
        <?= Input(name: "firstName", value: $user->firstName, required: true) ?>
        <?= Input(name: "lastName", value: $user->lastName, required: true) ?>
        <?php if ($roles !== null && $statuses !== null): ?>
        <?= Select(name: "role", options: $roles, value: $user->role, required: true, disabled: $isRoleLocked) ?>
        <?= Select(name: "status", options: $statuses, value: $user->status, required: true, disabled: $isRoleLocked) ?>
        <?php endif ?>
      </div>
    </div>
    <?php return ob_get_clean();
  }
}
