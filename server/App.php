<?php

declare(strict_types=1);

namespace App;

use App\Api\RssFeed;
use App\Entities\Comment;
use App\Entities\Post;
use App\Pages\Admin\EditPostPage;
use App\Pages\Admin\UsersPage;
use App\Pages\LogInPage;
use App\Pages\PagePrivacy;
use App\Pages\PageTerms;
use App\Pages\PostsPage;
use App\Pages\User\EditCommentPage;
use App\Pages\User\ProfilePage;
use App\Pages\VerifyEmailPage;
use RapDv\AppBasicInfo;
use RapDv\Database\Connectors\ConnectMariaDb;
use RapDv\Database\DatabaseConnection;
use RapDv\Database\UserRole;
use RapDv\ErrorView;
use RapDv\Mailer\Mailer;
use RapDv\RapDvApp;
use RapDv\ReqType;
use RapDv\Role;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\View\View;

/**
 * The whole app at a glance: basic info, database, models, pages, layout, errors, roles and recurring tasks
 */
class App extends RapDvApp {
  private const WRITER = "Writer";

  public function getBasicInfo(): AppBasicInfo {
    return new AppBasicInfo(
      name: "RapDv Blog",
      description: "RapDv Blog - Create apps quickly",
      themeColor: "#000000"
    );
  }

  public function initAuth(): void {
    // Logging in with Google uses GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET from .env
  }

  public function connectDatabase(bool $isProduction): DatabaseConnection {
    return ConnectMariaDb::connect();
  }

  public function getPages(): void {
    $this->addRoute(
      "/",
      ReqType::Get,
      PostsPage::renderList(...),
      "RapDv Blog - Create apps quickly",
      "RapDv is a rapid development framework for quickly creating any web application."
    );
    $this->addRoute("/terms", ReqType::Get, PageTerms::render(...), "Terms and Conditions", "Our terms and conditions");
    $this->addRoute("/privacy", ReqType::Get, PagePrivacy::render(...), "Privacy Policy", "Our privacy policy");

    $this->addRoute("/log-in", ReqType::Get, LogInPage::render(...), "Log in", "Log in to our blog", [Role::Guest]);
    $this->addRoute("/log-in", ReqType::Post, LogInPage::login(...), "Log in", "Log in to our blog", [Role::Guest]);

    $this->addEndpoint("/log-in/google", ReqType::Get, LogInPage::loginWithGoogle(...), [Role::Guest]);
    $this->addEndpoint("/log-in/google/callback", ReqType::Get, LogInPage::loginWithGoogleCallback(...));

    $this->addRoute("/verify-email/:email", ReqType::Get, VerifyEmailPage::render(...), "Verify your email", "Verify your email", [Role::Guest], true);
    $this->addRoute("/verify-email/:email/:code", ReqType::Get, VerifyEmailPage::render(...), "Verify your email", "Verify your email", [Role::Guest], true);
    $this->addRoute("/verify-email/:email", ReqType::Post, VerifyEmailPage::verifyEmail(...), "Verify your email", "Verify your email", [Role::Guest], true);

    $this->addGenericRoute("/log-out", ReqType::Get, LogInPage::logout(...), [Role::LoggedIn]);
    $this->addGenericRoute("/log-out", ReqType::Post, LogInPage::logout(...), [Role::LoggedIn]);

    $this->addRoute("/profile", ReqType::Get, ProfilePage::render(...), "Profile", "Edit your profile", [Role::LoggedIn]);
    $this->addRoute("/profile", ReqType::Post, ProfilePage::edit(...), "Profile", "Edit your profile", [Role::LoggedIn], false, true);

    $this->addRoute("/article/:key", ReqType::Get, PostsPage::renderPost(...), PostsPage::getPageTitle(...), PostsPage::getPageDescription(...));
    $this->addRoute("/article/comment/:key", ReqType::Post, EditCommentPage::publishComment(...), "", "", [Role::LoggedIn]);
    $this->addRoute("/article/comment/:key", ReqType::Delete, EditCommentPage::deleteComment(...), "", "", [Role::LoggedIn]);

    $this->addRoute("/publish", ReqType::Get, EditPostPage::render(...), "Publish article", "Publish article", [UserRole::Admin, self::WRITER]);
    $this->addRoute("/publish", ReqType::Post, EditPostPage::save(...), "Publish article", "Publish article", [UserRole::Admin, self::WRITER]);
    $this->addRoute("/publish/:key", ReqType::Get, EditPostPage::render(...), "Edit article", "Edit article", [UserRole::Admin, self::WRITER]);
    $this->addRoute("/publish/:key", ReqType::Post, EditPostPage::save(...), "Edit article", "Edit article", [UserRole::Admin, self::WRITER]);
    $this->addRoute("/publish/:key", ReqType::Delete, EditPostPage::deletePost(...), "Delete article", "Delete article", [UserRole::Admin, self::WRITER]);

    $this->addRoute("/users", ReqType::Get, UsersPage::renderUsersList(...), "Users List", "Users list", [UserRole::Admin]);
    $this->addRoute("/user/:email", ReqType::Get, UsersPage::renderUser(...), "Edit user", "Edit user", [UserRole::Admin]);
    $this->addRoute("/user/:email", ReqType::Post, UsersPage::updateUser(...), "Edit user", "Edit user", [UserRole::Admin], false, true);

    $this->addEndpoint("/feed", ReqType::Get, RssFeed::get(...));
  }

  public function getLayout(
    Request $req,
    Response $res,
    string $canonicalUrl,
    string $title,
    string $description,
    string $content,
    bool $disableIndexing,
    string $clientFilesId,
    mixed $otherOptions = null
  ): string {
    return View::render("base/Layout", [
      "req" => $req,
      "appName" => $this->getBasicInfo()->name,
      "title" => $title,
      "description" => $description,
      "canonicalUrl" => $canonicalUrl,
      "disableIndexing" => $disableIndexing,
      "content" => $content,
      "clientFilesId" => $clientFilesId,
      "photoSrc" => $req->user?->getPhotoSrc()
    ]);
  }

  public function getErrorView(\Throwable $error): ErrorView {
    return new ErrorView(
      title: "Error | RapDv CMS",
      description: "Something went wrong",
      content: View::render("base/Error", ["error" => $error, "showDetails" => !self::isProduction()])
    );
  }

  public function getRoles(): array {
    return [self::WRITER];
  }

  public function getStorage(): void {
    $this->addModel(Post::class);
    $this->addModel(Comment::class);
  }

  public function startRecurringTasks(Mailer $mailer): void {
    // Place for starting recurring tasks, e.g. Tasks::startJob("SEND_NEWSLETTER", fn () => ..., $intervalMs)
  }
}
