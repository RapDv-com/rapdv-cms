<?php

declare(strict_types=1);

namespace App\Api;

use App\Entities\Post;
use RapDv\Database\Database;
use RapDv\Html\HtmlUtils;
use RapDv\Network\HttpStatus;
use RapDv\RapDvApp;
use RapDv\Server\Request;
use RapDv\Server\Response;
use RapDv\System\Env;

class RssFeed {
  private const MAX_POSTS = 50;

  public static function get(Request $req, Response $res, RapDvApp $app): void {
    $appInfo = $app->getBasicInfo();
    $posts = Post::query()->orderBy("publishedDate", Database::DESC)->take(self::MAX_POSTS)->get();
    $lastPublishedDate = $posts->first()?->publishedDate ?? new \DateTimeImmutable();

    $baseUrl = (string) Env::get("BASE_URL", "");
    $editor = Env::get("SEND_FROM_EMAIL", "") . " (" . Env::get("SEND_FROM_NAME", "") . ")";
    $xml = static fn (?string $text): string => htmlspecialchars((string) $text, ENT_XML1 | ENT_QUOTES, "UTF-8");

    $items = "";
    foreach ($posts as $post) {
      $items .= "
    <item>
      <title>" . $xml(HtmlUtils::removeAllTags($post->title)) . "</title>
      <link>" . $xml($baseUrl . "/article/" . rawurlencode((string) $post->key)) . "</link>
      <guid isPermaLink=\"false\">urn:uuid:" . $xml($post->id) . "</guid>
      <description>" . $xml(HtmlUtils::removeAllTags($post->description)) . "</description>
      <pubDate>" . $xml($post->publishedDate?->format(DATE_RSS)) . "</pubDate>
    </item>";
    }

    $res->type("application/xml; charset=utf-8")->status(HttpStatus::OK)->send("<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\">
  <channel>
    <title>" . $xml($appInfo->name) . "</title>
    <link>" . $xml($baseUrl) . "</link>
    <description>" . $xml($appInfo->description) . "</description>
    <language>en-us</language>
    <atom:link href=\"" . $xml($baseUrl . "/feed") . "\" rel=\"self\" type=\"application/rss+xml\" />
    <pubDate>" . $xml($lastPublishedDate->format(DATE_RSS)) . "</pubDate>
    <lastBuildDate>" . $xml($lastPublishedDate->format(DATE_RSS)) . "</lastBuildDate>
    <generator>RapDv</generator>
    <managingEditor>" . $xml($editor) . "</managingEditor>
    <webMaster>" . $xml($editor) . "</webMaster>" . $items . "
  </channel>
</rss>
");
  }
}
