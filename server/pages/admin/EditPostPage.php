<?php

declare(strict_types=1);

namespace App\Pages\Admin;

use App\Entities\Post;
use Illuminate\Support\Carbon;
use RapDv\Form\Form;
use RapDv\Network\HttpStatus;
use RapDv\Server\FlashType;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\View\View;

class EditPostPage {
  private const DATE_FORMAT = "Y-m-d";
  private const MISSING_POST = "<div>This post doesn't exist.</div>";

  public static function render(Request $req): string {
    $key = $req->params["key"] ?? null;
    $edited = Form::editEntry($key, Post::class, ["key" => $key]);
    if (!$edited->isNew && $edited->entry === null) {
      return self::MISSING_POST;
    }

    return View::render("admin/EditPost", [
      "req" => $req,
      "isNew" => $edited->isNew,
      "post" => $edited->entry,
      "publishedDate" => ($edited->entry->publishedDate ?? Carbon::now())->format(self::DATE_FORMAT)
    ]);
  }

  public static function save(Request $req, Response $res): ?string {
    $params = Form::getParams($req, self::render($req), "edit");
    if (!$params->success) {
      return self::render($req);
    }

    try {
      $key = $req->params["key"] ?? null;
      $edited = Form::editEntry($key, Post::class, ["key" => $key]);
      $post = $edited->entry;
      if ($post === null) {
        return self::MISSING_POST;
      }

      $form = $params->form;
      if ($edited->isNew) {
        $post->key = Post::generateKey(null, (string) $form->getValue("title"));
      }
      $post->title = $form->getValue("title");
      $post->description = $form->getValue("description");
      $post->content = $form->getValue("content");
      $post->publishedDate = Form::getOptionalDateFromForm($form, "publishedDate");
      $post->save();

      $req->flash(FlashType::Success, $edited->isNew ? "Success! Posted article." : "Saved changes.");
      $res->redirect("/article/" . rawurlencode((string) $post->key), HttpStatus::SEE_OTHER);
      return null;
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
    }

    return self::render($req);
  }

  public static function deletePost(Request $req, Response $res): ?string {
    $params = Form::getParams($req, self::render($req), "delete");
    if (!$params->success) {
      return self::render($req);
    }

    try {
      Post::query()->where("id", $params->form->getValue("id"))->delete();
    } catch (\Throwable $error) {
      $req->flash(FlashType::Errors, $error);
      return self::render($req);
    }

    $req->flash(FlashType::Success, "Removed article.");
    $res->redirect("/", HttpStatus::SEE_OTHER);
    return null;
  }
}
