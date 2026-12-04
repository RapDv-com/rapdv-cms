<?php
/**
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var bool $isNew
 * @var \App\Entities\Post $post
 * @var string $publishedDate
 */

use RapDv\ReqType;
?>
<?= $this->partial("rapdv/ui/PageId", ["id" => "edit-post"]) ?>
<div class="edit-post-page">
  <div class="edit-post-header">
    <h1 class="edit-post-title"><?= $isNew ? "Publish Article" : "Edit Article" ?></h1>
    <?php if (!$isNew): ?>
    <?php $this->beginContent() ?>
      <?= $this->partial("rapdv/ui/Input", ["type" => "hidden", "name" => "id", "value" => $post->id, "required" => true]) ?>
    <?= $this->endContent("rapdv/ui/SubmitForm", ["method" => ReqType::Delete, "name" => "delete", "submitText" => "Delete", "submitBtnClass" => "btn-outline-danger", "attributes" => ["class" => "needs-validation pjax m-0"]]) ?>
    <?php endif ?>
  </div>
  <?php $this->beginContent() ?>
    <?= $this->partial("rapdv/ui/Input", ["type" => "text", "name" => "title", "value" => $post->title, "req" => $req, "required" => true]) ?>
    <?= $this->partial("rapdv/ui/Input", ["type" => "date", "name" => "publishedDate", "value" => $publishedDate, "req" => $req, "required" => true]) ?>
    <?= $this->partial("rapdv/ui/Textarea", ["id" => "description", "name" => "description", "value" => $post->description, "req" => $req, "required" => true]) ?>
    <?= $this->partial("rapdv/ui/Textarea", ["id" => "content", "name" => "content", "value" => $post->content, "req" => $req, "required" => true]) ?>
  <?= $this->endContent("rapdv/ui/SubmitForm", ["name" => "edit", "submitText" => $isNew ? "Publish" : "Save changes", "showActionInFixedPanel" => true, "class" => "w-100"]) ?>
</div>
