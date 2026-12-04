<?php
/**
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var \App\Entities\Post $post
 * @var \Illuminate\Support\Collection<int, \App\Entities\Comment> $comments
 * @var bool $canEdit
 */

use RapDv\ReqType;
use RapDv\Types\Time;

$postKey = rawurlencode((string) $post->key);
?>
<article class="article-view">
  <header class="article-header">
    <h1 class="article-title"><?= $post->title ?></h1>
    <div class="article-meta">
      <span class="article-date"><?= $this->e(Time::formatDate($post->publishedDate)) ?></span>
      <?php if ($canEdit): ?>
      <?= $this->partial("rapdv/ui/Link", ["href" => "/publish/" . $postKey, "class" => "article-edit-link", "label" => "Edit"]) ?>
      <?php endif ?>
    </div>
  </header>
  <hr class="article-divider">
  <div class="article-content"><?= $post->content ?></div>
  <div class="article-comments">
    <?php if ($comments->isNotEmpty()): ?>
    <hr class="article-divider">
    <h3 class="comments-heading">Comments</h3>
    <div class="comment-list">
      <?php foreach ($comments as $comment): ?>
      <div class="comment-item">
        <div class="comment-body">
          <p class="comment-text"><?= $this->e($comment->content) ?></p>
          <div class="comment-footer">
            <span class="comment-author"><?= $this->e($comment->author?->firstName ?? "Anonymous") ?> <?= $this->e($comment->author?->lastName) ?></span>
            <span class="comment-date"><?= $this->e(Time::formatDate($comment->publishedDate, "d M Y H:i")) ?></span>
          </div>
        </div>
        <?php if ($req->user?->isAdmin() || ($req->user !== null && $comment->authorId === $req->user->id)): ?>
        <?= $this->partial("rapdv/ui/ButtonAjax", [
          "html" => "<i class=\"bi bi-trash3\"></i>",
          "class" => "btn btn-light btn-sm comment-delete",
          "action" => "/article/comment/" . $postKey,
          "method" => ReqType::Delete,
          "params" => ["commentId" => $comment->id]
        ]) ?>
        <?php endif ?>
      </div>
      <?php endforeach ?>
    </div>
    <?php endif ?>
    <?php if ($req->user !== null): ?>
    <hr class="article-divider">
    <?php $this->beginContent() ?>
      <?= $this->partial("rapdv/ui/Input", ["type" => "hidden", "name" => "postId", "value" => $post->id, "required" => true]) ?>
      <?= $this->partial("rapdv/ui/Input", ["type" => "text", "name" => "comment", "required" => true]) ?>
    <?= $this->endContent("rapdv/ui/SubmitForm", ["title" => "Post a comment", "name" => "comment", "action" => "/article/comment/" . $postKey, "submitText" => "Post"]) ?>
    <?php endif ?>
  </div>
</article>
