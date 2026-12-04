<?php
/**
 * @var \RapDv\View\View $this
 * @var \RapDv\Server\Request $req
 * @var \Illuminate\Support\Collection<int, \App\Entities\Post> $posts
 * @var int $count
 */

use RapDv\Types\Time;

$describeComments = static fn (int $commentsCount): string => match (true) {
  $commentsCount === 1 => "1 comment",
  $commentsCount > 1 => $commentsCount . " comments",
  default => "No comments"
};
?>
<?php if ($posts->isEmpty()): ?>
<div>There are no posts yet.</div>
<?php else: ?>
<div class="post-list mb-4">
  <?php foreach ($posts as $post): ?>
  <a href="/article/<?= $this->e(rawurlencode((string) $post->key)) ?>" class="post-list-item">
    <div class="post-list-item-header">
      <h5 class="post-list-item-title"><?= $post->title ?></h5>
      <span class="post-list-item-date"><?= $this->e(Time::since($post->publishedDate)) ?></span>
    </div>
    <p class="post-list-item-description"><?= $post->description ?></p>
    <span class="post-list-item-comments"><?= $this->e($describeComments((int) $post->comments_count)) ?></span>
  </a>
  <?php endforeach ?>
</div>
<?= $this->partial("rapdv/ui/Paginator", ["req" => $req, "itemsCount" => $count]) ?>
<?php endif ?>
