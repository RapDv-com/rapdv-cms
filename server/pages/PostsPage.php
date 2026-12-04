<?php

declare(strict_types=1);

namespace App\Pages;

use App\Entities\Post;
use RapDv\Database\Database;
use RapDv\Database\UserRole;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\Ui\Paginator;
use RapDv\View\View;

class PostsPage {
  private const EDITOR_ROLES = [UserRole::Admin, "Writer"];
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

    return View::render("posts/List", ["req" => $req, "posts" => $posts, "count" => $count]);
  }

  public static function renderPost(Request $req, Response $res): ?string {
    $key = $req->params["key"] ?? null;
    $post = Post::findByKey($key);
    if ($post === null) {
      $req->flash(FlashType::Warning, "Article doesn't exist.");
      $res->redirect("/");
      return null;
    }

    $comments = $post->comments()->with("author")->orderBy("publishedDate", Database::DESC)->get();
    return View::render("posts/Post", [
      "req" => $req,
      "post" => $post,
      "comments" => $comments,
      "canEdit" => in_array($req->user?->role, self::EDITOR_ROLES, true)
    ]);
  }

  public static function getPageTitle(Request $req): string {
    return Post::findByKey($req->params["key"] ?? null)?->title ?? self::NO_TITLE;
  }

  public static function getPageDescription(Request $req): string {
    return Post::findByKey($req->params["key"] ?? null)?->description ?? "";
  }
}
