<?php

declare(strict_types=1);

namespace App\Pages;

use App\App;
use App\Entities\Comment;
use App\Entities\Post;
use RapDv\Database\Database;
use RapDv\Database\UserRole;
use RapDv\Html\Html;
use RapDv\ReqType;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\Types\Time;
use RapDv\Ui\Paginator;

use function RapDv\Ui\{ButtonAjax, Input, Link, Pagination, SubmitForm};

class PostsPage {
  private const EDITOR_ROLES = [UserRole::Admin, App::WRITER];
  private const NO_TITLE = "---";

  public static function renderList(Request $req): string {
    $count = Post::query()->count();
    $from = Paginator::getFromPosition($req, $count);
    $posts = Post::query()
      ->withCount("comments")
      ->orderBy("publishedDate", Database::DESC)
      ->skip($from)
      ->take(Paginator::ITEMS_PER_PAGE)
      ->get();

    if ($posts->isEmpty()) {
      return "<div>There are no posts yet.</div>";
    }

    ob_start() ?>
    <div class="post-list mb-4">
      <?php foreach ($posts as $post): ?>
      <a href="/article/<?= Html::e(rawurlencode((string) $post->key)) ?>" class="post-list-item">
        <div class="post-list-item-header">
          <h5 class="post-list-item-title"><?= $post->title ?></h5>
          <span class="post-list-item-date"><?= Html::e(Time::since($post->publishedDate)) ?></span>
        </div>
        <p class="post-list-item-description"><?= $post->description ?></p>
        <span class="post-list-item-comments"><?= Html::e(self::describeComments((int) $post->comments_count)) ?></span>
      </a>
      <?php endforeach ?>
    </div>
    <?= Pagination(req: $req, itemsCount: $count) ?>
    <?php return ob_get_clean();
  }

  public static function renderPost(Request $req, Response $res): ?string {
    $post = Post::findByKey($req->params["key"] ?? null);
    if ($post === null) {
      $req->flash(FlashType::Warning, "Article doesn't exist.");
      $res->redirect("/");
      return null;
    }

    $comments = $post->comments()->with("author")->orderBy("publishedDate", Database::DESC)->get();
    $canEdit = in_array($req->user?->role, self::EDITOR_ROLES, true);
    $postKey = rawurlencode((string) $post->key);

    ob_start() ?>
    <article class="article-view">
      <header class="article-header">
        <h1 class="article-title"><?= $post->title ?></h1>
        <div class="article-meta">
          <span class="article-date"><?= Html::e(Time::formatDate($post->publishedDate)) ?></span>
          <?php if ($canEdit): ?>
          <?= Link(href: "/publish/" . $postKey, label: "Edit", class: "article-edit-link") ?>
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
              <p class="comment-text"><?= Html::e($comment->content) ?></p>
              <div class="comment-footer">
                <span class="comment-author"><?= Html::e($comment->author?->firstName ?? "Anonymous") ?> <?= Html::e($comment->author?->lastName) ?></span>
                <span class="comment-date"><?= Html::e(Time::formatDate($comment->publishedDate, "d M Y H:i")) ?></span>
              </div>
            </div>
            <?php if (self::canDeleteComment($req, $comment)): ?>
            <?= ButtonAjax(
              html: "<i class=\"bi bi-trash3\"></i>",
              class: "btn btn-light btn-sm comment-delete",
              action: "/article/comment/" . $postKey,
              method: ReqType::Delete,
              params: ["commentId" => $comment->id]
            ) ?>
            <?php endif ?>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>
        <?php if ($req->user !== null): ?>
        <hr class="article-divider">
        <?= SubmitForm(title: "Post a comment", name: "comment", action: "/article/comment/" . $postKey, submitText: "Post", children: [
          Input(name: "postId", type: "hidden", value: $post->id, required: true),
          Input(name: "comment", required: true)
        ]) ?>
        <?php endif ?>
      </div>
    </article>
    <?php return ob_get_clean();
  }

  public static function getPageTitle(Request $req): string {
    return Post::findByKey($req->params["key"] ?? null)?->title ?? self::NO_TITLE;
  }

  public static function getPageDescription(Request $req): string {
    return Post::findByKey($req->params["key"] ?? null)?->description ?? "";
  }

  private static function describeComments(int $commentsCount): string {
    return match (true) {
      $commentsCount === 1 => "1 comment",
      $commentsCount > 1 => $commentsCount . " comments",
      default => "No comments"
    };
  }

  private static function canDeleteComment(Request $req, Comment $comment): bool {
    return $req->user !== null && ($req->user->isAdmin() || $comment->authorId === $req->user->id);
  }
}
