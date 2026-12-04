<?php
/**
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var \Illuminate\Support\Collection<int, \RapDv\Database\User> $users
 * @var int $count
 */
?>
<div class="users-page">
  <h1 class="users-page-title">Users</h1>
  <?php if ($users->isEmpty()): ?>
  <p class="users-empty">No users found.</p>
  <?php else: ?>
  <div class="users-table-wrap">
    <?= $this->partial("rapdv/ui/List", [
      "fields" => [
        ["key" => "firstName"],
        ["key" => "lastName"],
        ["key" => "email", "custom" => fn ($user): string => $this->e($user->email)],
        ["key" => "edit", "title" => "", "custom" => fn ($user): string => "<a class=\"users-edit-link\" href=\"/user/" . $this->e(rawurlencode((string) $user->email)) . "\">Edit</a>"]
      ],
      "data" => $users->all(),
      "class" => "users-table"
    ]) ?>
  </div>
  <?php endif ?>
  <?= $this->partial("rapdv/ui/Paginator", ["req" => $req, "itemsCount" => $count]) ?>
</div>
