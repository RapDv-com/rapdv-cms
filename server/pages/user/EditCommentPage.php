<?php

declare(strict_types=1);

namespace App\Pages\User;

use App\Entities\Comment;
use App\Pages\PostsPage;
use Illuminate\Support\Carbon;
use RapDv\Form\Form;
use RapDv\Network\HttpStatus;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\System\Env;

class EditCommentPage {
  public static function publishComment(Request $req, Response $res): ?string {
    $articleUrl = "/article/" . rawurlencode($req->params["key"] ?? "");
    if (Env::isTrue("DISABLE_POSTING_COMMENTS")) {
      $req->flash(FlashType::Errors, "Posting comments is disabled");
      $res->redirect($articleUrl, HttpStatus::SEE_OTHER);
      return null;
    }

    $params = Form::getParams($req, (string) PostsPage::renderPost($req, new Response()), "comment");
    if ($params->success) {
      try {
        $comment = new Comment();
        $comment->content = $params->form->getValue("comment");
        $comment->postId = $params->form->getValue("postId");
        $comment->authorId = $req->user->id;
        $comment->publishedDate = Carbon::now();
        $comment->save();

        $req->flash(FlashType::Success, "Posted comment.");
      } catch (\Throwable $error) {
        $req->flash(FlashType::Errors, $error);
      }
    }

    $res->redirect($articleUrl, HttpStatus::SEE_OTHER);
    return null;
  }

  public static function deleteComment(Request $req, Response $res): ?string {
    $comment = Comment::findById($req->body["commentId"] ?? null);
    $isAuthor = $comment !== null && $comment->authorId === $req->user?->id;

    if ($comment === null) {
      $req->flash(FlashType::Errors, "Can't find comment.");
    } elseif (!$req->user?->isAdmin() && !$isAuthor) {
      $req->flash(FlashType::Errors, "You can't remove it.");
    } else {
      $comment->delete();
      $req->flash(FlashType::Success, "Removed comment.");
    }

    $res->redirect("/article/" . rawurlencode($req->params["key"] ?? ""), HttpStatus::SEE_OTHER);
    return null;
  }
}
