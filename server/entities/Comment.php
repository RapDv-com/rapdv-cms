<?php

declare(strict_types=1);

namespace App\Entities;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RapDv\Database\RapDvBaseEntity;
use RapDv\Database\User;

/**
 * @property string $id
 * @property string|null $content
 * @property string|null $postId
 * @property string|null $authorId
 * @property \Illuminate\Support\Carbon|null $publishedDate
 * @property-read Post|null $post
 * @property-read User|null $author
 */
class Comment extends RapDvBaseEntity {
  public const FOREIGN_KEYS = ["postId" => Post::class, "authorId" => User::class];

  protected $table = "comments";
  protected $casts = ["publishedDate" => "datetime"];

  public function post(): BelongsTo {
    return $this->belongsTo(Post::class, "postId");
  }

  public function author(): BelongsTo {
    return $this->belongsTo(User::class, "authorId");
  }
}
