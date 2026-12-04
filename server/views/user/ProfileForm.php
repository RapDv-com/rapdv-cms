<?php
/**
 * Profile form, used by users for their own profile and by admins to edit users
 *
 * @var \RapDv\View\View $this
 * @var string $title
 * @var \RapDv\Database\User $user
 * @var string|null $photoUrl
 * @var string[]|null $roles Shown only to admins
 * @var string[]|null $statuses Shown only to admins
 * @var bool|null $isRoleLocked
 */
?>
<div class="profile-card">
  <h1 class="profile-title"><?= $this->e($title) ?></h1>
  <?php $this->beginContent() ?>
    <div class="profile-layout">
      <div class="profile-photo-col">
        <div class="profile-photo-wrap">
          <img src="<?= $this->e($photoUrl) ?>" class="profile-photo" alt="Profile photo">
        </div>
        <p class="profile-photo-hint">Upload a new photo</p>
        <?= $this->partial("rapdv/ui/Input", ["type" => "file", "accept" => "image/*", "name" => "photo"]) ?>
      </div>
      <div class="profile-fields-col">
        <?= $this->partial("rapdv/ui/Input", ["type" => "email", "name" => "email", "value" => $user->email, "readOnly" => true]) ?>
        <?= $this->partial("rapdv/ui/Input", ["type" => "text", "name" => "firstName", "value" => $user->firstName, "required" => true]) ?>
        <?= $this->partial("rapdv/ui/Input", ["type" => "text", "name" => "lastName", "value" => $user->lastName, "required" => true]) ?>
        <?php if (isset($roles, $statuses)): ?>
        <?= $this->partial("rapdv/ui/Select", ["name" => "role", "value" => $user->role, "options" => $roles, "required" => true, "disabled" => $isRoleLocked ?? false]) ?>
        <?= $this->partial("rapdv/ui/Select", ["name" => "status", "value" => $user->status, "options" => $statuses, "required" => true, "disabled" => $isRoleLocked ?? false]) ?>
        <?php endif ?>
      </div>
    </div>
  <?= $this->endContent("rapdv/ui/SubmitForm", ["submitText" => "Save changes"]) ?>
</div>
